<?php
defined('ABSPATH') || exit;

class WCP_Renderer {

    private array $settings;
    private array $colors;
    private array $design;
    private static int $uid = 0;

    public static function get_schemas(): array {
        return [
            'purple-dream' => [
                'name'   => 'Purple Dream',
                'swatch' => '#7B2FBE',
                'colors' => [
                    'primary'=>'#7B2FBE','secondary'=>'#FF6B6B','accent'=>'#06D6A0',
                    'card_bg'=>'#FFFFFF','card_border'=>'#E8E8E8','card_text'=>'#1A1A2E',
                    'card_subtext'=>'#6B7280','price_color'=>'#7B2FBE','sale_color'=>'#FF6B6B',
                    'btn_bg'=>'#7B2FBE','btn_text'=>'#FFFFFF','btn_hover_bg'=>'#5A1F9A',
                    'badge_bg'=>'#FF6B6B','badge_text'=>'#FFFFFF',
                    'arrow_bg'=>'#7B2FBE','arrow_color'=>'#FFFFFF','dot_color'=>'#7B2FBE',
                ],
            ],
            'ocean-blue' => [
                'name'   => 'Ocean Blue',
                'swatch' => '#0070F3',
                'colors' => [
                    'primary'=>'#0070F3','secondary'=>'#00B4D8','accent'=>'#38BDF8',
                    'card_bg'=>'#FFFFFF','card_border'=>'#E0F0FF','card_text'=>'#0F172A',
                    'card_subtext'=>'#64748B','price_color'=>'#0070F3','sale_color'=>'#0891B2',
                    'btn_bg'=>'#0070F3','btn_text'=>'#FFFFFF','btn_hover_bg'=>'#005CC5',
                    'badge_bg'=>'#00B4D8','badge_text'=>'#FFFFFF',
                    'arrow_bg'=>'#0070F3','arrow_color'=>'#FFFFFF','dot_color'=>'#0070F3',
                ],
            ],
            'sunset' => [
                'name'   => 'Sunset',
                'swatch' => '#FF6B35',
                'colors' => [
                    'primary'=>'#FF6B35','secondary'=>'#F7C59F','accent'=>'#EFEFD0',
                    'card_bg'=>'#FFFFFF','card_border'=>'#FFE5D5','card_text'=>'#1B1B2F',
                    'card_subtext'=>'#8C6150','price_color'=>'#FF6B35','sale_color'=>'#E8553E',
                    'btn_bg'=>'#FF6B35','btn_text'=>'#FFFFFF','btn_hover_bg'=>'#E8553E',
                    'badge_bg'=>'#E8553E','badge_text'=>'#FFFFFF',
                    'arrow_bg'=>'#FF6B35','arrow_color'=>'#FFFFFF','dot_color'=>'#FF6B35',
                ],
            ],
            'forest' => [
                'name'   => 'Forest',
                'swatch' => '#2D6A4F',
                'colors' => [
                    'primary'=>'#2D6A4F','secondary'=>'#52B788','accent'=>'#95D5B2',
                    'card_bg'=>'#F0FAF4','card_border'=>'#C7E8D5','card_text'=>'#081C15',
                    'card_subtext'=>'#40916C','price_color'=>'#2D6A4F','sale_color'=>'#1B4332',
                    'btn_bg'=>'#2D6A4F','btn_text'=>'#FFFFFF','btn_hover_bg'=>'#1B4332',
                    'badge_bg'=>'#52B788','badge_text'=>'#FFFFFF',
                    'arrow_bg'=>'#2D6A4F','arrow_color'=>'#FFFFFF','dot_color'=>'#2D6A4F',
                ],
            ],
            'rose-gold' => [
                'name'   => 'Rose Gold',
                'swatch' => '#C77DFF',
                'colors' => [
                    'primary'=>'#C77DFF','secondary'=>'#FF9EBC','accent'=>'#FFD6FF',
                    'card_bg'=>'#FFF9FF','card_border'=>'#F0D9FF','card_text'=>'#2D1B69',
                    'card_subtext'=>'#9B72CF','price_color'=>'#C77DFF','sale_color'=>'#FF9EBC',
                    'btn_bg'=>'#C77DFF','btn_text'=>'#FFFFFF','btn_hover_bg'=>'#9B5DE5',
                    'badge_bg'=>'#FF9EBC','badge_text'=>'#FFFFFF',
                    'arrow_bg'=>'#C77DFF','arrow_color'=>'#FFFFFF','dot_color'=>'#C77DFF',
                ],
            ],
            'midnight' => [
                'name'   => 'Midnight',
                'swatch' => '#1A1A2E',
                'colors' => [
                    'primary'=>'#E94560','secondary'=>'#0F3460','accent'=>'#533483',
                    'card_bg'=>'#16213E','card_border'=>'#0F3460','card_text'=>'#E8E8E8',
                    'card_subtext'=>'#8C8FA8','price_color'=>'#E94560','sale_color'=>'#FF6B6B',
                    'btn_bg'=>'#E94560','btn_text'=>'#FFFFFF','btn_hover_bg'=>'#C73652',
                    'badge_bg'=>'#E94560','badge_text'=>'#FFFFFF',
                    'arrow_bg'=>'#E94560','arrow_color'=>'#FFFFFF','dot_color'=>'#E94560',
                ],
            ],
            'candy' => [
                'name'   => 'Candy',
                'swatch' => '#FF61D2',
                'colors' => [
                    'primary'=>'#FF61D2','secondary'=>'#FE9090','accent'=>'#FFF176',
                    'card_bg'=>'#FFFFFF','card_border'=>'#FFD6F5','card_text'=>'#3D0035',
                    'card_subtext'=>'#B5649A','price_color'=>'#FF61D2','sale_color'=>'#FE9090',
                    'btn_bg'=>'#FF61D2','btn_text'=>'#FFFFFF','btn_hover_bg'=>'#E040B0',
                    'badge_bg'=>'#FE9090','badge_text'=>'#FFFFFF',
                    'arrow_bg'=>'#FF61D2','arrow_color'=>'#FFFFFF','dot_color'=>'#FF61D2',
                ],
            ],
            'slate' => [
                'name'   => 'Professional',
                'swatch' => '#334155',
                'colors' => [
                    'primary'=>'#334155','secondary'=>'#3B82F6','accent'=>'#06B6D4',
                    'card_bg'=>'#FFFFFF','card_border'=>'#E2E8F0','card_text'=>'#0F172A',
                    'card_subtext'=>'#64748B','price_color'=>'#334155','sale_color'=>'#3B82F6',
                    'btn_bg'=>'#334155','btn_text'=>'#FFFFFF','btn_hover_bg'=>'#1E293B',
                    'badge_bg'=>'#3B82F6','badge_text'=>'#FFFFFF',
                    'arrow_bg'=>'#334155','arrow_color'=>'#FFFFFF','dot_color'=>'#334155',
                ],
            ],
        ];
    }

    public function __construct() {
        $this->settings = (array) get_option('wcp_settings', []);
        $this->colors   = (array) get_option('wcp_colors', []);
        $this->design   = (array) get_option('wcp_design', []);
    }

    public function render(array $atts): string {
        $cfg = $this->resolve_config($atts);

        $products = $this->get_products($cfg);
        if (empty($products)) {
            return '<p class="wcp-no-products">' . esc_html__('No products found.', 'woo-carousel-pro') . '</p>';
        }

        self::$uid++;
        $uid    = 'wcp-carousel-' . self::$uid;
        $style  = sanitize_key($cfg['card_style']);
        $dir    = sanitize_key($cfg['direction'] ?? 'horizontal');
        $layout = sanitize_key($cfg['card_layout'] ?? 'standard');
        $effect = sanitize_key($cfg['carousel_effect'] ?? 'slide');
        $anim   = sanitize_key($cfg['entrance_anim'] ?? 'none');
        $btn    = sanitize_key($cfg['btn_style'] ?? 'solid');
        $hover  = sanitize_key($cfg['hover_effect'] ?? 'none');

        $classes = 'wcp-carousel-wrap';
        $classes .= ' wcp-style-' . $style;
        if ($layout !== 'standard') $classes .= ' wcp-layout-' . $layout;
        if ($anim !== 'none') $classes .= ' wcp-anim-' . $anim;
        if ($btn !== 'solid') $classes .= ' wcp-btn-style-' . $btn;
        if ($effect !== 'slide') $classes .= ' wcp-effect-' . $effect;
        if ($hover !== 'none') $classes .= ' wcp-hover-' . $hover;
        if (!empty($cfg['show_wishlist'])) $classes .= ' wcp-has-wishlist';
        if (!empty($cfg['show_compare'])) $classes .= ' wcp-has-compare';
        if (!empty($cfg['show_filter_bar'])) $classes .= ' wcp-has-filters';
        if (!empty($cfg['show_countdown'])) $classes .= ' wcp-has-countdown';
        if (!empty($cfg['show_quick_view'])) $classes .= ' wcp-has-quickview';

        $google_font = sanitize_text_field($cfg['google_font'] ?? '');
        $font_weight = absint($cfg['font_weight'] ?? 400);

        ob_start();

        $custom_css = trim($this->design['custom_css'] ?? '');
        if ($custom_css) {
            echo '<style id="wcp-custom-' . esc_attr($uid) . '">'
                 . wp_strip_all_tags($custom_css)
                 . '</style>';
        }

        $data_attrs = '';
        $filter_keys = [
            'autoplay', 'autoplay_speed', 'transition_speed', 'loop',
            'nav_arrows', 'dots', 'items_desktop', 'items_tablet',
            'items_mobile', 'direction', 'effect',
        ];
        foreach ($filter_keys as $k) {
            $v = $cfg[$k] ?? '';
            $data_attrs .= ' data-' . str_replace('_', '-', $k) . '="' . esc_attr($v) . '"';
        }
        $data_attrs .= ' data-show-wishlist="' . (!empty($cfg['show_wishlist']) ? '1' : '0') . '"';
        $data_attrs .= ' data-show-compare="' . (!empty($cfg['show_compare']) ? '1' : '0') . '"';
        $data_attrs .= ' data-show-countdown="' . (!empty($cfg['show_countdown']) ? '1' : '0') . '"';
        $data_attrs .= ' data-show-quickview="' . (!empty($cfg['show_quick_view']) ? '1' : '0') . '"';
        $data_attrs .= ' data-products-count="' . absint($cfg['products_count'] ?? 8) . '"';
        $data_attrs .= ' data-category="' . esc_attr($cfg['category'] ?? '') . '"';
        $data_attrs .= ' data-query-type="' . esc_attr($cfg['query_type'] ?? 'recent') . '"';

        printf(
            '<div id="%s" class="%s" style="%s"%s>',
            esc_attr($uid),
            esc_attr($classes),
            esc_attr($this->build_css_vars($cfg)),
            $data_attrs
        );

        // ── Filter bar ──────────────────────────────────────────────
        if (!empty($cfg['show_filter_bar'])) {
            echo $this->render_filter_bar($cfg, $products);
        }

        echo '<div class="swiper wcp-swiper">';
        echo '<div class="swiper-wrapper">';

        foreach ($products as $product) {
            echo '<div class="swiper-slide">';
            echo $this->render_card($product, $style, $cfg);
            echo '</div>';
        }

        echo '</div>';

        if (!empty($cfg['nav_arrows'])) {
            echo '<div class="swiper-button-prev wcp-arrow wcp-arrow-prev" role="button" aria-label="' . esc_attr__('Previous', 'woo-carousel-pro') . '">'
                 . '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>'
                 . '</div>';
            echo '<div class="swiper-button-next wcp-arrow wcp-arrow-next" role="button" aria-label="' . esc_attr__('Next', 'woo-carousel-pro') . '">'
                 . '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>'
                 . '</div>';
        }

        if (!empty($cfg['dots'])) {
            echo '<div class="swiper-pagination wcp-dots" role="navigation" aria-label="' . esc_attr__('Carousel pagination', 'woo-carousel-pro') . '"></div>';
        }

        echo '</div>';
        echo '</div>';

        if (!empty($cfg['google_font'])) {
            $this->enqueue_google_font($cfg['google_font'], $font_weight);
        }

        return ob_get_clean();
    }

    private function render_filter_bar(array $cfg, array $products): string {
        $cats = [];
        foreach ($products as $p) {
            $terms = get_the_terms($p->get_id(), 'product_cat');
            if ($terms && !is_wp_error($terms)) {
                foreach ($terms as $t) {
                    $cats[sanitize_title($t->name)] = $t->name;
                }
            }
        }
        $current_cat = $cfg['category'] ?? '';

        ob_start(); ?>
        <div class="wcp-filter-bar">
            <div class="wcp-filter-cats">
                <button class="wcp-filter-btn is-active" data-cat=""><?php esc_html_e('All', 'woo-carousel-pro'); ?></button>
                <?php foreach ($cats as $slug => $name): ?>
                    <button class="wcp-filter-btn" data-cat="<?php echo esc_attr($slug); ?>"><?php echo esc_html($name); ?></button>
                <?php endforeach; ?>
            </div>
            <div class="wcp-filter-price">
                <select class="wcp-filter-select" data-filter="price">
                    <option value=""><?php esc_html_e('All Prices', 'woo-carousel-pro'); ?></option>
                    <option value="0-25"><?php esc_html_e('Under $25', 'woo-carousel-pro'); ?></option>
                    <option value="25-50"><?php esc_html_e('$25 - $50', 'woo-carousel-pro'); ?></option>
                    <option value="50-100"><?php esc_html_e('$50 - $100', 'woo-carousel-pro'); ?></option>
                    <option value="100-250"><?php esc_html_e('$100 - $250', 'woo-carousel-pro'); ?></option>
                    <option value="250"><?php esc_html_e('Over $250', 'woo-carousel-pro'); ?></option>
                </select>
            </div>
            <div class="wcp-filter-sort">
                <select class="wcp-filter-select" data-filter="sort">
                    <option value="default"><?php esc_html_e('Sort: Default', 'woo-carousel-pro'); ?></option>
                    <option value="price-asc"><?php esc_html_e('Price: Low to High', 'woo-carousel-pro'); ?></option>
                    <option value="price-desc"><?php esc_html_e('Price: High to Low', 'woo-carousel-pro'); ?></option>
                    <option value="rating"><?php esc_html_e('Highest Rated', 'woo-carousel-pro'); ?></option>
                    <option value="name"><?php esc_html_e('Name: A-Z', 'woo-carousel-pro'); ?></option>
                </select>
            </div>
        </div>
        <?php return ob_get_clean();
    }

    private function render_card(\WC_Product $product, string $style, array $cfg): string {
        return match ($style) {
            'modern'   => $this->card_modern($product, $cfg),
            'minimal'  => $this->card_minimal($product, $cfg),
            'gradient' => $this->card_gradient($product, $cfg),
            'polaroid' => $this->card_polaroid($product, $cfg),
            'flip'     => $this->card_flip($product, $cfg),
            default    => $this->card_classic($product, $cfg),
        };
    }

    private function card_classic(\WC_Product $p, array $cfg): string {
        ob_start(); ?>
        <div class="wcp-card wcp-classic" data-product-id="<?php echo absint($p->get_id()); ?>"<?php echo $this->get_card_data_attrs($p); ?>>
            <div class="wcp-card__img-wrap">
                <?php echo $this->get_image($p, 'woocommerce_thumbnail'); ?>
                <?php echo $this->get_badge($p, $cfg); ?>
                <?php echo $this->card_action_buttons($p, $cfg); ?>
                <div class="wcp-card__overlay"><?php echo $this->quick_view_btn($p, $cfg); ?></div>
            </div>
            <div class="wcp-card__body">
                <?php echo $this->get_cats($p); ?>
                <h3 class="wcp-card__title"><a href="<?php echo esc_url(get_permalink($p->get_id())); ?>"><?php echo esc_html($p->get_name()); ?></a></h3>
                <?php echo $this->get_rating($p, $cfg); ?>
                <?php echo $this->render_countdown($p, $cfg); ?>
                <div class="wcp-card__footer">
                    <div class="wcp-card__price"><?php echo wp_kses_post($p->get_price_html()); ?></div>
                    <?php echo $this->add_to_cart_btn($p); ?>
                </div>
            </div>
        </div>
        <?php return ob_get_clean();
    }

    private function card_modern(\WC_Product $p, array $cfg): string {
        ob_start(); ?>
        <div class="wcp-card wcp-modern" data-product-id="<?php echo absint($p->get_id()); ?>"<?php echo $this->get_card_data_attrs($p); ?>>
            <div class="wcp-card__img-wrap">
                <?php echo $this->get_image($p, 'woocommerce_single'); ?>
                <?php echo $this->get_badge($p, $cfg); ?>
                <?php echo $this->card_action_buttons($p, $cfg); ?>
                <div class="wcp-card__dark-overlay">
                    <?php echo $this->get_cats($p); ?>
                    <h3 class="wcp-card__title"><a href="<?php echo esc_url(get_permalink($p->get_id())); ?>"><?php echo esc_html($p->get_name()); ?></a></h3>
                    <?php echo $this->get_rating($p, $cfg); ?>
                    <?php echo $this->render_countdown($p, $cfg); ?>
                    <div class="wcp-card__footer">
                        <div class="wcp-card__price"><?php echo wp_kses_post($p->get_price_html()); ?></div>
                        <?php echo $this->add_to_cart_btn($p); ?>
                    </div>
                </div>
            </div>
        </div>
        <?php return ob_get_clean();
    }

    private function card_minimal(\WC_Product $p, array $cfg): string {
        ob_start(); ?>
        <div class="wcp-card wcp-minimal" data-product-id="<?php echo absint($p->get_id()); ?>"<?php echo $this->get_card_data_attrs($p); ?>>
            <div class="wcp-card__img-wrap">
                <?php echo $this->get_image($p, 'woocommerce_thumbnail'); ?>
                <?php echo $this->card_action_buttons($p, $cfg); ?>
                <div class="wcp-card__minimal-cta"><?php echo $this->add_to_cart_btn($p); ?></div>
            </div>
            <div class="wcp-card__body">
                <?php echo $this->get_cats($p); ?>
                <h3 class="wcp-card__title"><a href="<?php echo esc_url(get_permalink($p->get_id())); ?>"><?php echo esc_html($p->get_name()); ?></a></h3>
                <?php echo $this->render_countdown($p, $cfg); ?>
                <div class="wcp-card__footer">
                    <div class="wcp-card__price"><?php echo wp_kses_post($p->get_price_html()); ?></div>
                    <?php echo $this->get_rating($p, $cfg); ?>
                </div>
            </div>
        </div>
        <?php return ob_get_clean();
    }

    private function card_gradient(\WC_Product $p, array $cfg): string {
        ob_start(); ?>
        <div class="wcp-card wcp-gradient" data-product-id="<?php echo absint($p->get_id()); ?>"<?php echo $this->get_card_data_attrs($p); ?>>
            <div class="wcp-card__img-wrap">
                <?php echo $this->get_image($p, 'woocommerce_single'); ?>
                <?php echo $this->get_badge($p, $cfg); ?>
                <?php echo $this->card_action_buttons($p, $cfg); ?>
                <div class="wcp-grad-overlay"></div>
                <div class="wcp-card__gradient-body">
                    <?php echo $this->get_cats($p); ?>
                    <h3 class="wcp-card__title"><a href="<?php echo esc_url(get_permalink($p->get_id())); ?>"><?php echo esc_html($p->get_name()); ?></a></h3>
                    <?php echo $this->render_countdown($p, $cfg); ?>
                    <div class="wcp-card__footer">
                        <div class="wcp-card__price"><?php echo wp_kses_post($p->get_price_html()); ?></div>
                        <?php echo $this->add_to_cart_btn($p); ?>
                    </div>
                </div>
            </div>
        </div>
        <?php return ob_get_clean();
    }

    private function card_polaroid(\WC_Product $p, array $cfg): string {
        ob_start(); ?>
        <div class="wcp-card wcp-polaroid" data-product-id="<?php echo absint($p->get_id()); ?>"<?php echo $this->get_card_data_attrs($p); ?>>
            <div class="wcp-card__img-wrap">
                <?php echo $this->get_image($p, 'woocommerce_thumbnail'); ?>
                <?php echo $this->card_action_buttons($p, $cfg); ?>
            </div>
            <div class="wcp-card__body">
                <h3 class="wcp-card__title"><a href="<?php echo esc_url(get_permalink($p->get_id())); ?>"><?php echo esc_html($p->get_name()); ?></a></h3>
                <?php echo $this->get_rating($p, $cfg); ?>
                <?php echo $this->render_countdown($p, $cfg); ?>
                <div class="wcp-card__price"><?php echo wp_kses_post($p->get_price_html()); ?></div>
                <?php echo $this->add_to_cart_btn($p); ?>
            </div>
        </div>
        <?php return ob_get_clean();
    }

    private function card_flip(\WC_Product $p, array $cfg): string {
        ob_start(); ?>
        <div class="wcp-card wcp-flip" data-product-id="<?php echo absint($p->get_id()); ?>"<?php echo $this->get_card_data_attrs($p); ?>>
            <div class="wcp-flip__inner">
                <div class="wcp-flip__front">
                    <?php echo $this->get_image($p, 'woocommerce_thumbnail'); ?>
                    <?php echo $this->card_action_buttons($p, $cfg); ?>
                    <div class="wcp-flip__front-body">
                        <h3 class="wcp-card__title"><a href="<?php echo esc_url(get_permalink($p->get_id())); ?>"><?php echo esc_html($p->get_name()); ?></a></h3>
                        <div class="wcp-card__price"><?php echo wp_kses_post($p->get_price_html()); ?></div>
                    </div>
                </div>
                <div class="wcp-flip__back">
                    <?php echo $this->get_image($p, 'woocommerce_single'); ?>
                    <div class="wcp-flip__back-body">
                        <?php echo $this->get_cats($p); ?>
                        <h3 class="wcp-card__title"><a href="<?php echo esc_url(get_permalink($p->get_id())); ?>"><?php echo esc_html($p->get_name()); ?></a></h3>
                        <p class="wcp-flip__desc"><?php echo esc_html(wp_trim_words($p->get_short_description(), 12)); ?></p>
                        <?php echo $this->get_rating($p, $cfg); ?>
                        <?php echo $this->render_countdown($p, $cfg); ?>
                        <div class="wcp-card__price"><?php echo wp_kses_post($p->get_price_html()); ?></div>
                        <?php echo $this->add_to_cart_btn($p); ?>
                    </div>
                </div>
            </div>
        </div>
        <?php return ob_get_clean();
    }

    private function card_action_buttons(\WC_Product $p, array $cfg): string {
        $html = '<div class="wcp-card__action-btns">';
        if (!empty($cfg['show_wishlist'])) {
            $html .= '<button class="wcp-action-btn wcp-wishlist-btn" data-product-id="' . absint($p->get_id()) . '" title="' . esc_attr__('Add to Wishlist', 'woo-carousel-pro') . '">'
                   . '<svg class="wcp-heart" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>'
                   . '</button>';
        }
        if (!empty($cfg['show_compare'])) {
            $html .= '<button class="wcp-action-btn wcp-compare-btn" data-product-id="' . absint($p->get_id()) . '" title="' . esc_attr__('Compare', 'woo-carousel-pro') . '">'
                   . '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 3 21 3 21 8"/><line x1="4" y1="20" x2="21" y2="3"/><polyline points="21 16 21 21 16 21"/><line x1="15" y1="15" x2="21" y2="21"/><line x1="4" y1="4" x2="9" y2="9"/></svg>'
                   . '</button>';
        }
        if (!empty($cfg['show_quick_view'])) {
            $html .= '<button class="wcp-action-btn wcp-quickview-btn" data-product-id="' . absint($p->get_id()) . '" title="' . esc_attr__('Quick View', 'woo-carousel-pro') . '">'
                   . '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>'
                   . '</button>';
        }
        $html .= '</div>';
        return $html;
    }

    /* ── Helpers ──────────────────────────────────────────────────────────── */

    private function get_products(array $cfg): array {
        $args = [
            'post_type'      => 'product',
            'posts_per_page' => absint($cfg['products_count'] ?? 8),
            'post_status'    => 'publish',
            'orderby'        => sanitize_key($cfg['orderby'] ?? 'date'),
            'order'          => sanitize_key($cfg['order'] ?? 'DESC'),
        ];

        $type = sanitize_key($cfg['query_type'] ?? $cfg['products_to_show'] ?? 'recent');

        switch ($type) {
            case 'featured':
                $args['tax_query'] = [['taxonomy' => 'product_visibility', 'field' => 'name', 'terms' => 'featured']];
                break;
            case 'sale':
                $args['post__in'] = array_merge([0], wc_get_product_ids_on_sale());
                break;
            case 'best_selling':
                $args['orderby']  = 'meta_value_num';
                $args['meta_key'] = 'total_sales';
                break;
            case 'top_rated':
                $args['orderby']  = 'meta_value_num';
                $args['meta_key'] = '_wc_average_rating';
                break;
        }

        if (!empty($cfg['category'])) {
            $args['tax_query'][] = ['taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => array_map('sanitize_key', explode(',', $cfg['category']))];
        }

        $query    = new WP_Query($args);
        $products = [];
        foreach ($query->posts as $post) {
            $product = wc_get_product($post->ID);
            if ($product) $products[] = $product;
        }
        wp_reset_postdata();
        return $products;
    }

    private function resolve_config(array $atts): array {
        $base = $this->default_cfg();

        if (!empty($atts['id'])) {
            $saved = get_post_meta(absint($atts['id']), '_wcp_config', true);
            if ($saved) {
                return array_merge($base, $this->settings, $this->design, (array) $saved, $atts);
            }
        }

        return array_merge($base, $this->settings, $this->design, $atts);
    }

    private function default_cfg(): array {
        return [
            'card_style'       => 'classic',
            'items_desktop'    => 4,
            'items_tablet'     => 2,
            'items_mobile'     => 1,
            'autoplay'         => 1,
            'autoplay_speed'   => 3000,
            'transition_speed' => 600,
            'loop'             => 1,
            'nav_arrows'       => 1,
            'dots'             => 1,
            'products_count'   => 8,
            'products_to_show' => 'recent',
            'query_type'       => 'recent',
            'category'         => '',
            'orderby'          => 'date',
            'order'            => 'DESC',
            'show_rating'      => 1,
            'show_badge'       => 1,
            'show_wishlist'    => 0,
            'show_compare'     => 0,
            'show_filter_bar'  => 0,
            'show_countdown'   => 0,
            'show_quick_view'  => 1,
            'hover_effect'     => 'none',
            'direction'        => 'horizontal',
            'card_layout'      => 'standard',
            'carousel_effect'  => 'slide',
            'entrance_anim'    => 'none',
            'btn_style'        => 'solid',
            'custom_css'       => '',
            'google_font'      => '',
            'font_weight'      => 400,
        ];
    }

    private function get_card_data_attrs(\WC_Product $p): string {
        $cats = get_the_terms($p->get_id(), 'product_cat');
        $cat_slugs = [];
        if ($cats && !is_wp_error($cats)) {
            foreach ($cats as $c) {
                $cat_slugs[] = $c->slug;
            }
        }
        $price = (float) $p->get_price();
        return ' data-cats="' . esc_attr(implode(',', $cat_slugs)) . '" data-price="' . esc_attr($price) . '"';
    }

    private function get_image(\WC_Product $p, string $size): string {
        $img_id   = $p->get_image_id();
        $img_html = $img_id
            ? wp_get_attachment_image($img_id, $size, false, ['class' => 'wcp-product-img', 'loading' => 'lazy'])
            : '<img src="' . esc_url(wc_placeholder_img_src($size)) . '" class="wcp-product-img" alt="" loading="lazy">';
        return '<a href="' . esc_url(get_permalink($p->get_id())) . '">' . $img_html . '</a>';
    }

    private function get_badge(\WC_Product $p, array $cfg): string {
        if (empty($cfg['show_badge'])) return '';
        if ($p->is_on_sale()) {
            $reg  = (float) $p->get_regular_price();
            $sale = (float) $p->get_sale_price();
            $pct  = $reg > 0 ? round((($reg - $sale) / $reg) * 100) : 0;
            return '<span class="wcp-badge wcp-badge--sale">-' . esc_html($pct) . '%</span>';
        }
        if ($p->is_featured()) {
            return '<span class="wcp-badge wcp-badge--featured">' . esc_html__('Featured', 'woo-carousel-pro') . '</span>';
        }
        return '';
    }

    private function get_cats(\WC_Product $p): string {
        $cats = get_the_terms($p->get_id(), 'product_cat');
        if (!$cats || is_wp_error($cats)) return '';
        $links = array_slice(
            array_map(
                fn($c) => '<a href="' . esc_url(get_term_link($c)) . '">' . esc_html($c->name) . '</a>',
                $cats
            ),
            0, 2
        );
        return '<div class="wcp-card__cats">' . implode(', ', $links) . '</div>';
    }

    private function get_rating(\WC_Product $p, array $cfg): string {
        if (empty($cfg['show_rating'])) return '';
        $rating = $p->get_average_rating();
        $count  = $p->get_rating_count();
        if (!$count) return '';
        return '<div class="wcp-card__rating">' . wc_get_rating_html($rating) . '<span>(' . absint($count) . ')</span></div>';
    }

    private function render_countdown(\WC_Product $p, array $cfg): string {
        if (empty($cfg['show_countdown'])) return '';
        if (!$p->is_on_sale()) return '';
        $sale_price_dates_from = $p->get_date_on_sale_from();
        $sale_price_dates_to   = $p->get_date_on_sale_to();
        if (!$sale_price_dates_to) return '';

        $now = current_time('timestamp');
        $end = $sale_price_dates_to->getTimestamp();
        if ($end <= $now) return '';

        $diff = $end - $now;
        $days = floor($diff / DAY_IN_SECONDS);
        $hours = floor(($diff % DAY_IN_SECONDS) / HOUR_IN_SECONDS);

        if ($days > 7) {
            $weeks = floor($days / 7);
            $remaining_days = $days % 7;
            $text = sprintf(_n('%s week', '%s weeks', $weeks, 'woo-carousel-pro'), $weeks);
            if ($remaining_days > 0) {
                $text .= ' ' . sprintf(_n('%s day', '%s days', $remaining_days, 'woo-carousel-pro'), $remaining_days);
            }
        } elseif ($days > 0) {
            $text = sprintf(_n('%s day', '%s days', $days, 'woo-carousel-pro'), $days);
            if ($hours > 0) {
                $text .= ' ' . sprintf(_n('%s hr', '%s hrs', $hours, 'woo-carousel-pro'), $hours);
            }
        } else {
            $mins = floor(($diff % HOUR_IN_SECONDS) / MINUTE_IN_SECONDS);
            $text = sprintf(_n('%s hr', '%s hrs', $hours, 'woo-carousel-pro'), $hours);
            if ($mins > 0) {
                $text .= ' ' . sprintf(_n('%s min', '%s mins', $mins, 'woo-carousel-pro'), $mins);
            }
        }

        return '<div class="wcp-countdown" data-end="' . esc_attr($end) . '">'
             . '<svg class="wcp-countdown-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>'
             . '<span class="wcp-countdown-text">' . esc_html($text) . ' ' . esc_html__('left', 'woo-carousel-pro') . '</span>'
             . '</div>';
    }

    private function quick_view_btn(\WC_Product $p, array $cfg): string {
        if (empty($cfg['show_quick_view'])) return '';
        return '<button class="wcp-quick-view" data-product-id="' . absint($p->get_id()) . '">'
             . '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>'
             . esc_html__('Quick View', 'woo-carousel-pro') . '</button>';
    }

    private function add_to_cart_btn(\WC_Product $p): string {
        if (!$p->is_purchasable() || !$p->is_in_stock()) {
            return '<a href="' . esc_url(get_permalink($p->get_id())) . '" class="wcp-btn wcp-btn--view">'
                 . esc_html__('View Product', 'woo-carousel-pro') . '</a>';
        }
        return sprintf(
            '<a href="%s" data-quantity="1" data-product_id="%d" class="wcp-btn add_to_cart_button ajax_add_to_cart">%s</a>',
            esc_url($p->add_to_cart_url()),
            absint($p->get_id()),
            esc_html($p->add_to_cart_text())
        );
    }

    private function build_css_vars(array $cfg): string {
        $color_defaults = [
            'primary'=>'#7B2FBE','secondary'=>'#FF6B6B','accent'=>'#06D6A0',
            'card_bg'=>'#FFFFFF','card_border'=>'#E8E8E8','card_text'=>'#1A1A2E',
            'card_subtext'=>'#6B7280','price_color'=>'#7B2FBE','sale_color'=>'#FF6B6B',
            'btn_bg'=>'#7B2FBE','btn_text'=>'#FFFFFF','btn_hover_bg'=>'#5A1F9A',
            'badge_bg'=>'#FF6B6B','badge_text'=>'#FFFFFF',
            'arrow_bg'=>'#7B2FBE','arrow_color'=>'#FFFFFF','dot_color'=>'#7B2FBE',
        ];
        $colors = array_merge($color_defaults, $this->colors);

        $design_defaults = [
            'card_radius'=>12,'img_height'=>220,'card_gap'=>20,
            'title_size'=>15,'title_weight'=>700,'price_size'=>15,
            'btn_radius'=>8,'btn_size'=>13,
        ];
        $design = array_merge($design_defaults, $this->design);

        $out = '';
        foreach ($colors as $k => $v) {
            if ($v) $out .= '--wcp-' . str_replace('_', '-', $k) . ':' . esc_attr($v) . ';';
        }

        $out .= '--wcp-card-radius:' . absint($design['card_radius']) . 'px;';
        $out .= '--wcp-img-height:' . absint($design['img_height']) . 'px;';
        $out .= '--wcp-card-gap:' . absint($design['card_gap']) . 'px;';
        $out .= '--wcp-title-size:' . absint($design['title_size']) . 'px;';
        $out .= '--wcp-title-weight:' . absint($design['title_weight']) . ';';
        $out .= '--wcp-price-size:' . absint($design['price_size']) . 'px;';
        $out .= '--wcp-btn-radius:' . absint($design['btn_radius']) . 'px;';
        $out .= '--wcp-btn-size:' . absint($design['btn_size']) . 'px;';

        $google_font = $cfg['google_font'] ?? '';
        if ($google_font) {
            $out .= '--wcp-font-family:\'' . esc_attr($google_font) . '\', sans-serif;';
        }

        return $out;
    }

    private function enqueue_google_font(string $font, int $weight): void {
        $family = str_replace(' ', '+', $font) . ':' . $weight . ',400,700';
        $url    = 'https://fonts.googleapis.com/css2?family=' . $family . '&display=swap';
        echo '<link rel="stylesheet" href="' . esc_url($url) . '" media="print" onload="this.media=\'all\'">';
    }
}
