<?php
defined('ABSPATH') || exit;

class WCP_CPT {

    public function __construct() {
        add_action('init', [$this, 'register']);
        // Carousel CRUD
        add_action('wp_ajax_wcp_save_carousel',   [$this, 'ajax_save_carousel']);
        add_action('wp_ajax_wcp_delete_carousel', [$this, 'ajax_delete_carousel']);
        add_action('wp_ajax_wcp_get_carousels',   [$this, 'ajax_get_carousels']);
        add_action('wp_ajax_wcp_get_carousel',    [$this, 'ajax_get_carousel']);
        // Settings / Colors / Design
        add_action('wp_ajax_wcp_save_settings',   [$this, 'ajax_save_settings']);
        add_action('wp_ajax_wcp_save_colors',     [$this, 'ajax_save_colors']);
        add_action('wp_ajax_wcp_save_design',     [$this, 'ajax_save_design']);
        add_action('wp_ajax_wcp_reset_design',    [$this, 'ajax_reset_design']);
        // Quick View (frontend AJAX)
        add_action('wp_ajax_wcp_quick_view',          [$this, 'ajax_quick_view']);
        add_action('wp_ajax_nopriv_wcp_quick_view',   [$this, 'ajax_quick_view']);
        // Import / Export
        add_action('wp_ajax_wcp_export_carousels',  [$this, 'ajax_export_carousels']);
        add_action('wp_ajax_wcp_import_carousels',  [$this, 'ajax_import_carousels']);
        // Stats
        add_action('wp_ajax_wcp_get_stats',         [$this, 'ajax_get_stats']);
    }

    public function register(): void {
        register_post_type('wcp_carousel', [
            'labels'          => [
                'name'          => esc_html__('WCP Carousels', 'woo-carousel-pro'),
                'singular_name' => esc_html__('WCP Carousel', 'woo-carousel-pro'),
            ],
            'public'          => false,
            'show_ui'         => false,
            'show_in_menu'    => false,
            'supports'        => ['title', 'custom-fields'],
            'capability_type' => 'post',
        ]);
    }

    private function verify(string $action = 'wcp_admin'): void {
        check_ajax_referer($action, 'nonce');
        if (!current_user_can('manage_options')) {
            wp_send_json_error(esc_html__('Unauthorized.', 'woo-carousel-pro'), 403);
        }
    }

    /* ── Carousel CRUD ──────────────────────────────────────────────────── */
    public function ajax_save_carousel(): void {
        $this->verify();

        $title = sanitize_text_field(wp_unslash($_POST['title'] ?? 'Untitled Carousel'));

        $data = [
            'title'           => $title,
            'card_style'      => sanitize_key($_POST['card_style'] ?? 'classic'),
            'query_type'      => sanitize_key($_POST['query_type'] ?? 'recent'),
            'category'        => sanitize_text_field(wp_unslash($_POST['category'] ?? '')),
            'tag'             => sanitize_text_field(wp_unslash($_POST['tag'] ?? '')),
            'count'           => absint($_POST['count'] ?? 8),
            'orderby'         => sanitize_key($_POST['orderby'] ?? 'date'),
            'order'           => sanitize_key($_POST['order'] ?? 'DESC'),
            'autoplay'        => !empty($_POST['autoplay']) ? 1 : 0,
            'speed'           => absint($_POST['speed'] ?? 3000),
            'loop'            => !empty($_POST['loop']) ? 1 : 0,
            'arrows'          => !empty($_POST['arrows']) ? 1 : 0,
            'dots'            => !empty($_POST['dots']) ? 1 : 0,
            'per_row'         => absint($_POST['per_row'] ?? 4),
            'show_wishlist'   => !empty($_POST['show_wishlist']) ? 1 : 0,
            'show_compare'    => !empty($_POST['show_compare']) ? 1 : 0,
            'show_filter_bar' => !empty($_POST['show_filter_bar']) ? 1 : 0,
            'show_countdown'  => !empty($_POST['show_countdown']) ? 1 : 0,
            'show_quick_view' => !empty($_POST['show_quick_view']) ? 1 : 0,
            'hover_effect'    => sanitize_key($_POST['hover_effect'] ?? 'none'),
            'google_font'     => sanitize_text_field(wp_unslash($_POST['google_font'] ?? '')),
            'font_weight'     => absint($_POST['font_weight'] ?? 400),
        ];

        $post_id = absint($_POST['carousel_id'] ?? 0);

        if ($post_id) {
            wp_update_post([
                'ID'         => $post_id,
                'post_title' => $data['title'],
                'post_type'  => 'wcp_carousel',
            ]);
        } else {
            $post_id = wp_insert_post([
                'post_title'  => $data['title'],
                'post_type'   => 'wcp_carousel',
                'post_status' => 'publish',
            ]);
        }

        if (is_wp_error($post_id)) {
            wp_send_json_error($post_id->get_error_message());
        }

        update_post_meta($post_id, '_wcp_config', $data);

        wp_send_json_success([
            'id'        => $post_id,
            'shortcode' => '[wcp_carousel id="' . $post_id . '"]',
            'message'   => esc_html__('Carousel saved!', 'woo-carousel-pro'),
        ]);
    }

    public function ajax_delete_carousel(): void {
        $this->verify();
        $id = absint($_POST['carousel_id'] ?? 0);
        if (!$id) wp_send_json_error(esc_html__('Invalid ID.', 'woo-carousel-pro'));
        wp_delete_post($id, true);
        wp_send_json_success(['message' => esc_html__('Deleted.', 'woo-carousel-pro')]);
    }

    public function ajax_get_carousels(): void {
        $this->verify();
        $posts = get_posts([
            'post_type'   => 'wcp_carousel',
            'numberposts' => -1,
            'post_status' => 'publish',
        ]);
        $list = [];
        foreach ($posts as $p) {
            $cfg    = (array) get_post_meta($p->ID, '_wcp_config', true);
            $list[] = [
                'id'        => $p->ID,
                'title'     => $p->post_title,
                'style'     => $cfg['card_style'] ?? 'classic',
                'count'     => $cfg['count'] ?? 8,
                'shortcode' => '[wcp_carousel id="' . $p->ID . '"]',
                'date'      => get_the_date('M j, Y', $p),
            ];
        }
        wp_send_json_success($list);
    }

    public function ajax_get_carousel(): void {
        $this->verify();
        $id = absint($_POST['carousel_id'] ?? 0);
        $p  = get_post($id);
        if (!$p || $p->post_type !== 'wcp_carousel') {
            wp_send_json_error(esc_html__('Not found.', 'woo-carousel-pro'));
        }
        $cfg          = (array) get_post_meta($id, '_wcp_config', true);
        $cfg['id']    = $id;
        $cfg['title'] = $p->post_title;
        wp_send_json_success($cfg);
    }

    /* ── Settings ────────────────────────────────────────────────────────── */
    public function ajax_save_settings(): void {
        $this->verify();

        $allowed = [
            'items_desktop', 'items_tablet', 'items_mobile',
            'autoplay', 'autoplay_speed', 'transition_speed',
            'loop', 'nav_arrows', 'dots', 'card_style',
            'show_rating', 'show_badge', 'show_wishlist', 'show_compare',
            'show_filter_bar', 'show_countdown', 'show_quick_view',
            'hover_effect', 'google_font', 'font_weight',
            'products_to_show', 'products_count', 'category',
            'orderby', 'order',
        ];

        $settings = [];
        foreach ($allowed as $key) {
            if (isset($_POST[$key])) {
                $settings[$key] = sanitize_text_field(wp_unslash($_POST[$key]));
            }
        }

        update_option('wcp_settings', $settings);
        wp_send_json_success(['message' => esc_html__('Settings saved!', 'woo-carousel-pro')]);
    }

    /* ── Colors ──────────────────────────────────────────────────────────── */
    public function ajax_save_colors(): void {
        $this->verify();

        $allowed = [
            'primary', 'secondary', 'accent',
            'card_bg', 'card_border', 'card_text', 'card_subtext',
            'price_color', 'sale_color',
            'btn_bg', 'btn_text', 'btn_hover_bg',
            'badge_bg', 'badge_text',
            'arrow_bg', 'arrow_color', 'dot_color',
        ];

        $colors = [];
        foreach ($allowed as $key) {
            $raw = isset($_POST[$key]) ? sanitize_hex_color(wp_unslash($_POST[$key])) : null;
            if ($raw) $colors[$key] = $raw;
        }

        update_option('wcp_colors', $colors);
        wp_send_json_success(['message' => esc_html__('Colors saved!', 'woo-carousel-pro')]);
    }

    /* ── Design ──────────────────────────────────────────────────────────── */
    public function ajax_save_design(): void {
        $this->verify();

        $int_fields = [
            'card_radius', 'img_height', 'card_gap',
            'title_size', 'title_weight', 'price_size',
            'btn_radius', 'btn_size', 'anim_duration',
        ];
        $key_fields = [
            'btn_style', 'carousel_effect', 'entrance_anim',
            'card_layout', 'direction',
        ];
        $color_fields = [
            'color_primary', 'color_secondary', 'color_accent',
            'color_card_bg', 'color_card_border', 'color_card_text', 'color_card_subtext',
            'color_price_color', 'color_sale_color',
            'color_btn_bg', 'color_btn_text', 'color_btn_hover_bg',
            'color_badge_bg', 'color_badge_text',
            'color_arrow_bg', 'color_arrow_color', 'color_dot_color',
        ];

        $design = [];

        foreach ($int_fields as $f) {
            if (isset($_POST[$f])) $design[$f] = absint($_POST[$f]);
        }
        foreach ($key_fields as $f) {
            if (isset($_POST[$f])) $design[$f] = sanitize_key(wp_unslash($_POST[$f]));
        }

        $design['custom_css'] = isset($_POST['custom_css'])
            ? wp_strip_all_tags(wp_unslash($_POST['custom_css']))
            : '';

        update_option('wcp_design', $design);

        $colors = [];
        foreach ($color_fields as $f) {
            if (isset($_POST[$f])) {
                $color_key = substr($f, 6);
                $val       = sanitize_hex_color(wp_unslash($_POST[$f]));
                if ($val) $colors[$color_key] = $val;
            }
        }
        if ($colors) {
            $existing = (array) get_option('wcp_colors', []);
            update_option('wcp_colors', array_merge($existing, $colors));
        }

        wp_send_json_success(['message' => esc_html__('Design saved!', 'woo-carousel-pro')]);
    }

    public function ajax_reset_design(): void {
        $this->verify();
        delete_option('wcp_design');
        wp_send_json_success(['message' => esc_html__('Design reset to defaults.', 'woo-carousel-pro')]);
    }

    /* ── Quick View (Frontend AJAX) ──────────────────────────────────────── */
    public function ajax_quick_view(): void {
        check_ajax_referer('wcp_frontend', 'nonce');
        $product_id = absint($_POST['product_id'] ?? 0);
        $product    = wc_get_product($product_id);
        if (!$product) {
            wp_send_json_error('Product not found');
        }

        $gallery_ids = $product->get_gallery_image_ids();
        $images      = [];
        if ($product->get_image_id()) {
            $images[] = wp_get_attachment_image_url($product->get_image_id(), 'woocommerce_single');
        }
        foreach ($gallery_ids as $gid) {
            $images[] = wp_get_attachment_image_url($gid, 'woocommerce_single');
        }

        ob_start(); ?>
        <div class="wcp-qv-product">
            <div class="wcp-qv-images">
                <?php if (!empty($images)): ?>
                    <div class="wcp-qv-slider">
                        <?php foreach ($images as $img): ?>
                            <div class="wcp-qv-slide"><img src="<?php echo esc_url($img); ?>" alt=""></div>
                        <?php endforeach; ?>
                    </div>
                    <?php if (count($images) > 1): ?>
                        <div class="wcp-qv-thumbs">
                            <?php foreach ($images as $i => $img): ?>
                                <button class="wcp-qv-thumb <?php echo $i === 0 ? 'is-active' : ''; ?>" data-index="<?php echo $i; ?>">
                                    <img src="<?php echo esc_url($img); ?>" alt="">
                                </button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <img src="<?php echo esc_url(wc_placeholder_img_src('woocommerce_single')); ?>" alt="">
                <?php endif; ?>
            </div>
            <div class="wcp-qv-details">
                <h2 class="wcp-qv-title"><?php echo esc_html($product->get_name()); ?></h2>
                <div class="wcp-qv-rating"><?php echo wc_get_rating_html($product->get_average_rating()); ?></div>
                <div class="wcp-qv-price"><?php echo wp_kses_post($product->get_price_html()); ?></div>
                <p class="wcp-qv-desc"><?php echo esc_html(wp_trim_words($product->get_short_description() ?: $product->get_description(), 40)); ?></p>
                <?php if ($product->is_type('variable')): ?>
                    <form class="variations_form cart wcp-qv-form" action="<?php echo esc_url($product->add_to_cart_url()); ?>" method="post" enctype="multipart/form-data" data-product_id="<?php echo absint($product->get_id()); ?>" data-product_variations="<?php echo esc_attr(wp_json_encode($product->get_available_variations())); ?>">
                        <?php woocommerce_variable_add_to_cart(); ?>
                    </form>
                <?php else: ?>
                    <a href="<?php echo esc_url($product->add_to_cart_url()); ?>" data-quantity="1" data-product_id="<?php echo absint($product->get_id()); ?>" class="wcp-btn add_to_cart_button single_add_to_cart_button button alt ajax_add_to_cart">
                        <?php echo esc_html($product->single_add_to_cart_text()); ?>
                    </a>
                <?php endif; ?>
                <a href="<?php echo esc_url(get_permalink($product->get_id())); ?>" class="wcp-qv-link"><?php esc_html_e('View Full Details →', 'woo-carousel-pro'); ?></a>
            </div>
        </div>
        <?php
        $html = ob_get_clean();
        wp_send_json_success(['html' => $html, 'name' => $product->get_name()]);
    }

    /* ── Export / Import ─────────────────────────────────────────────────── */
    public function ajax_export_carousels(): void {
        $this->verify();
        $posts = get_posts([
            'post_type'   => 'wcp_carousel',
            'numberposts' => -1,
            'post_status' => 'publish',
        ]);
        $data = [];
        foreach ($posts as $p) {
            $cfg          = (array) get_post_meta($p->ID, '_wcp_config', true);
            $data[]       = [
                'title' => $p->post_title,
                'config' => $cfg,
            ];
        }
        wp_send_json_success([
            'carousels' => $data,
            'exported'  => date('Y-m-d'),
            'version'   => WCP_VERSION,
        ]);
    }

    public function ajax_import_carousels(): void {
        $this->verify();
        if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            wp_send_json_error(esc_html__('File upload error.', 'woo-carousel-pro'));
        }
        $raw = file_get_contents($_FILES['file']['tmp_name']);
        if (!$raw) {
            wp_send_json_error(esc_html__('No file uploaded.', 'woo-carousel-pro'));
        }
        $data = json_decode($raw, true);
        if (!$data || !isset($data['carousels'])) {
            wp_send_json_error(esc_html__('Invalid file format.', 'woo-carousel-pro'));
        }
        $imported = 0;
        foreach ($data['carousels'] as $item) {
            $title = sanitize_text_field($item['title'] ?? 'Imported Carousel');
            $config = $item['config'] ?? [];
            if (empty($config)) continue;
            $post_id = wp_insert_post([
                'post_title'  => $title,
                'post_type'   => 'wcp_carousel',
                'post_status' => 'publish',
            ]);
            if (!is_wp_error($post_id)) {
                update_post_meta($post_id, '_wcp_config', $config);
                $imported++;
            }
        }
        wp_send_json_success([
            'message' => sprintf(esc_html__('Imported %d carousel(s).', 'woo-carousel-pro'), $imported),
        ]);
    }

    /* ── Stats ───────────────────────────────────────────────────────────── */
    public function ajax_get_stats(): void {
        $this->verify();
        $total    = wp_count_posts('wcp_carousel')->publish ?? 0;
        $products = wp_count_posts('product')->publish ?? 0;
        $cats     = wp_count_terms('product_cat');
        wp_send_json_success([
            'total_carousels' => $total,
            'total_products'  => $products,
            'total_categories'=> $cats,
            'card_styles'     => 6,
        ]);
    }
}

new WCP_CPT();
