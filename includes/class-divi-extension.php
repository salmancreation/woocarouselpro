<?php
defined('ABSPATH') || exit;

add_action('et_builder_ready', 'wcp_register_divi_module');

function wcp_register_divi_module(): void {
    if (!class_exists('ET_Builder_Module')) return;

    class WCP_Divi_Module extends ET_Builder_Module {

        public $slug             = 'wcp_carousel_divi';
        public $vb_support       = 'on';

        protected $module_credits = [
            'module_uri' => 'https://woocarouselpro.com',
            'author'     => 'WooCarousel Pro',
            'author_uri' => 'https://woocarouselpro.com',
        ];

        public function init(): void {
            $this->name = esc_html__('WooCarousel Pro', 'woo-carousel-pro');
            $this->main_css_element = '%%order_class%%';
        }

        public function get_fields(): array {
            return [
                'query_type' => [
                    'label'           => esc_html__('Show Products', 'woo-carousel-pro'),
                    'type'            => 'select',
                    'option_category' => 'basic_option',
                    'options'         => [
                        'recent'       => esc_html__('Recent',       'woo-carousel-pro'),
                        'featured'     => esc_html__('Featured',     'woo-carousel-pro'),
                        'sale'         => esc_html__('On Sale',      'woo-carousel-pro'),
                        'best_selling' => esc_html__('Best Selling', 'woo-carousel-pro'),
                        'top_rated'    => esc_html__('Top Rated',    'woo-carousel-pro'),
                    ],
                    'default'         => 'recent',
                    'toggle_slug'     => 'products',
                ],
                'products_count' => [
                    'label'           => esc_html__('Number of Products', 'woo-carousel-pro'),
                    'type'            => 'range',
                    'option_category' => 'basic_option',
                    'range_settings'  => ['min' => 1, 'max' => 50, 'step' => 1],
                    'default'         => '8',
                    'toggle_slug'     => 'products',
                ],
                'category' => [
                    'label'           => esc_html__('Category Slug(s)', 'woo-carousel-pro'),
                    'type'            => 'text',
                    'option_category' => 'basic_option',
                    'description'     => esc_html__('Comma-separated product_cat slugs.', 'woo-carousel-pro'),
                    'toggle_slug'     => 'products',
                ],
                'tag' => [
                    'label'           => esc_html__('Tag Slug(s)', 'woo-carousel-pro'),
                    'type'            => 'text',
                    'option_category' => 'basic_option',
                    'description'     => esc_html__('Comma-separated product_tag slugs.', 'woo-carousel-pro'),
                    'toggle_slug'     => 'products',
                ],
                'card_style' => [
                    'label'           => esc_html__('Card Style', 'woo-carousel-pro'),
                    'type'            => 'select',
                    'option_category' => 'layout',
                    'options'         => [
                        'classic'  => esc_html__('Classic',     'woo-carousel-pro'),
                        'modern'   => esc_html__('Modern Dark', 'woo-carousel-pro'),
                        'minimal'  => esc_html__('Minimal',     'woo-carousel-pro'),
                        'gradient' => esc_html__('Gradient',    'woo-carousel-pro'),
                        'polaroid' => esc_html__('Polaroid',    'woo-carousel-pro'),
                        'flip'     => esc_html__('Flip Card',   'woo-carousel-pro'),
                    ],
                    'default'         => 'classic',
                    'toggle_slug'     => 'layout',
                ],
                'per_row' => [
                    'label'           => esc_html__('Items per Row (Desktop)', 'woo-carousel-pro'),
                    'type'            => 'range',
                    'option_category' => 'layout',
                    'range_settings'  => ['min' => 1, 'max' => 6, 'step' => 1],
                    'default'         => '4',
                    'toggle_slug'     => 'layout',
                ],
                // ── Premium Features ────────────────────────────────────────
                'show_wishlist' => [
                    'label'           => esc_html__('Wishlist Button', 'woo-carousel-pro'),
                    'type'            => 'yes_no_button',
                    'option_category' => 'configuration',
                    'options'         => ['off' => 'No', 'on' => 'Yes'],
                    'default'         => 'off',
                    'toggle_slug'     => 'premium',
                ],
                'show_compare' => [
                    'label'           => esc_html__('Compare Button', 'woo-carousel-pro'),
                    'type'            => 'yes_no_button',
                    'option_category' => 'configuration',
                    'options'         => ['off' => 'No', 'on' => 'Yes'],
                    'default'         => 'off',
                    'toggle_slug'     => 'premium',
                ],
                'show_filter_bar' => [
                    'label'           => esc_html__('Filter Bar', 'woo-carousel-pro'),
                    'type'            => 'yes_no_button',
                    'option_category' => 'configuration',
                    'options'         => ['off' => 'No', 'on' => 'Yes'],
                    'default'         => 'off',
                    'toggle_slug'     => 'premium',
                ],
                'show_countdown' => [
                    'label'           => esc_html__('Countdown Timer', 'woo-carousel-pro'),
                    'type'            => 'yes_no_button',
                    'option_category' => 'configuration',
                    'options'         => ['off' => 'No', 'on' => 'Yes'],
                    'default'         => 'off',
                    'toggle_slug'     => 'premium',
                ],
                'show_quick_view' => [
                    'label'           => esc_html__('Quick View', 'woo-carousel-pro'),
                    'type'            => 'yes_no_button',
                    'option_category' => 'configuration',
                    'options'         => ['off' => 'No', 'on' => 'Yes'],
                    'default'         => 'on',
                    'toggle_slug'     => 'premium',
                ],
                'hover_effect' => [
                    'label'           => esc_html__('Hover Effect', 'woo-carousel-pro'),
                    'type'            => 'select',
                    'option_category' => 'configuration',
                    'options'         => [
                        'none'   => esc_html__('None',    'woo-carousel-pro'),
                        'lift'   => esc_html__('Lift',    'woo-carousel-pro'),
                        'zoom'   => esc_html__('Zoom',    'woo-carousel-pro'),
                        'glow'   => esc_html__('Glow',    'woo-carousel-pro'),
                        'border' => esc_html__('Border',  'woo-carousel-pro'),
                        'blur'   => esc_html__('Blur',    'woo-carousel-pro'),
                        'shine'  => esc_html__('Shine',   'woo-carousel-pro'),
                    ],
                    'default'         => 'none',
                    'toggle_slug'     => 'premium',
                ],
                'google_font' => [
                    'label'           => esc_html__('Google Font', 'woo-carousel-pro'),
                    'type'            => 'text',
                    'option_category' => 'configuration',
                    'description'     => esc_html__('Google Font name (e.g. Inter, Roboto)', 'woo-carousel-pro'),
                    'toggle_slug'     => 'premium',
                ],
                // ── Carousel Behaviour ──────────────────────────────────────
                'autoplay' => [
                    'label'           => esc_html__('Autoplay', 'woo-carousel-pro'),
                    'type'            => 'yes_no_button',
                    'option_category' => 'configuration',
                    'options'         => ['off' => 'No', 'on' => 'Yes'],
                    'default'         => 'on',
                    'toggle_slug'     => 'carousel',
                ],
                'loop' => [
                    'label'           => esc_html__('Loop', 'woo-carousel-pro'),
                    'type'            => 'yes_no_button',
                    'option_category' => 'configuration',
                    'options'         => ['off' => 'No', 'on' => 'Yes'],
                    'default'         => 'on',
                    'toggle_slug'     => 'carousel',
                ],
                'arrows' => [
                    'label'           => esc_html__('Navigation Arrows', 'woo-carousel-pro'),
                    'type'            => 'yes_no_button',
                    'option_category' => 'configuration',
                    'options'         => ['off' => 'No', 'on' => 'Yes'],
                    'default'         => 'on',
                    'toggle_slug'     => 'carousel',
                ],
                'dots' => [
                    'label'           => esc_html__('Pagination Dots', 'woo-carousel-pro'),
                    'type'            => 'yes_no_button',
                    'option_category' => 'configuration',
                    'options'         => ['off' => 'No', 'on' => 'Yes'],
                    'default'         => 'on',
                    'toggle_slug'     => 'carousel',
                ],
            ];
        }

        public function get_advanced_fields_config(): array {
            return [
                'fonts'      => false,
                'text'       => false,
                'background' => false,
                'border'     => false,
            ];
        }

        public function render($attrs, $content = null, $render_slug = ''): string {
            $renderer = new WCP_Renderer();

            return $renderer->render([
                'query_type'      => sanitize_key($this->props['query_type']),
                'products_count'  => absint($this->props['products_count']),
                'category'        => sanitize_text_field($this->props['category']),
                'tag'             => sanitize_text_field($this->props['tag']),
                'card_style'      => sanitize_key($this->props['card_style']),
                'per_row'         => absint($this->props['per_row']),
                'show_wishlist'   => $this->props['show_wishlist'] === 'on' ? 1 : 0,
                'show_compare'    => $this->props['show_compare'] === 'on' ? 1 : 0,
                'show_filter_bar' => $this->props['show_filter_bar'] === 'on' ? 1 : 0,
                'show_countdown'  => $this->props['show_countdown'] === 'on' ? 1 : 0,
                'show_quick_view' => $this->props['show_quick_view'] === 'on' ? 1 : 0,
                'hover_effect'    => sanitize_key($this->props['hover_effect'] ?? 'none'),
                'google_font'     => sanitize_text_field($this->props['google_font'] ?? ''),
                'autoplay'        => $this->props['autoplay'] === 'on' ? 1 : 0,
                'loop'            => $this->props['loop']    === 'on' ? 1 : 0,
                'nav_arrows'      => $this->props['arrows']  === 'on' ? 1 : 0,
                'dots'            => $this->props['dots']    === 'on' ? 1 : 0,
            ]);
        }
    }

    new WCP_Divi_Module();
}
