<?php
defined('ABSPATH') || exit;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class WCP_Elementor_Widget extends Widget_Base {

    public function get_name(): string    { return 'wcp_carousel'; }
    public function get_title(): string   { return esc_html__('WooCarousel Pro', 'woo-carousel-pro'); }
    public function get_icon(): string    { return 'eicon-post-slider'; }
    public function get_categories(): array { return ['woocommerce-elements', 'general']; }
    public function get_keywords(): array { return ['woo', 'carousel', 'products', 'slider']; }

    protected function register_controls(): void {

        /* ── Products Tab ─────────────────────────────────────────────────── */
        $this->start_controls_section('section_products', [
            'label' => esc_html__('Products', 'woo-carousel-pro'),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('query_type', [
            'label'   => esc_html__('Show Products', 'woo-carousel-pro'),
            'type'    => Controls_Manager::SELECT,
            'default' => 'recent',
            'options' => [
                'recent'       => esc_html__('Recent',       'woo-carousel-pro'),
                'featured'     => esc_html__('Featured',     'woo-carousel-pro'),
                'sale'         => esc_html__('On Sale',      'woo-carousel-pro'),
                'best_selling' => esc_html__('Best Selling', 'woo-carousel-pro'),
                'top_rated'    => esc_html__('Top Rated',    'woo-carousel-pro'),
            ],
        ]);

        $this->add_control('products_count', [
            'label'   => esc_html__('Number of Products', 'woo-carousel-pro'),
            'type'    => Controls_Manager::NUMBER,
            'default' => 8,
            'min'     => 1,
            'max'     => 50,
        ]);

        $this->add_control('category', [
            'label'       => esc_html__('Category Slug(s)', 'woo-carousel-pro'),
            'type'        => Controls_Manager::TEXT,
            'placeholder' => 'e.g. clothing, accessories',
            'description' => esc_html__('Comma-separated product_cat slugs', 'woo-carousel-pro'),
        ]);

        $this->add_control('tag', [
            'label'       => esc_html__('Tag Slug(s)', 'woo-carousel-pro'),
            'type'        => Controls_Manager::TEXT,
            'placeholder' => 'e.g. new, sale',
        ]);

        $this->add_control('orderby', [
            'label'   => esc_html__('Order By', 'woo-carousel-pro'),
            'type'    => Controls_Manager::SELECT,
            'default' => 'date',
            'options' => [
                'date'       => esc_html__('Date',       'woo-carousel-pro'),
                'price'      => esc_html__('Price',      'woo-carousel-pro'),
                'popularity' => esc_html__('Popularity', 'woo-carousel-pro'),
                'rating'     => esc_html__('Rating',     'woo-carousel-pro'),
                'rand'       => esc_html__('Random',     'woo-carousel-pro'),
            ],
        ]);

        $this->add_control('order', [
            'label'   => esc_html__('Order', 'woo-carousel-pro'),
            'type'    => Controls_Manager::SELECT,
            'default' => 'DESC',
            'options' => ['DESC' => 'DESC', 'ASC' => 'ASC'],
        ]);

        $this->end_controls_section();

        /* ── Card Style Tab ───────────────────────────────────────────────── */
        $this->start_controls_section('section_card', [
            'label' => esc_html__('Card Style', 'woo-carousel-pro'),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('card_style', [
            'label'   => esc_html__('Card Style', 'woo-carousel-pro'),
            'type'    => Controls_Manager::SELECT,
            'default' => 'classic',
            'options' => [
                'classic'  => esc_html__('Classic',     'woo-carousel-pro'),
                'modern'   => esc_html__('Modern Dark', 'woo-carousel-pro'),
                'minimal'  => esc_html__('Minimal',     'woo-carousel-pro'),
                'gradient' => esc_html__('Gradient',    'woo-carousel-pro'),
                'polaroid' => esc_html__('Polaroid',    'woo-carousel-pro'),
                'flip'     => esc_html__('Flip Card',   'woo-carousel-pro'),
            ],
        ]);

        $this->add_control('show_rating', [
            'label'        => esc_html__('Show Rating', 'woo-carousel-pro'),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => '1',
            'default'      => '1',
        ]);

        $this->add_control('show_badge', [
            'label'        => esc_html__('Show Badge', 'woo-carousel-pro'),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => '1',
            'default'      => '1',
        ]);

        $this->end_controls_section();

        /* ── Premium Features Tab ─────────────────────────────────────────── */
        $this->start_controls_section('section_premium', [
            'label' => esc_html__('✦ Premium', 'woo-carousel-pro'),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('show_wishlist', [
            'label'        => esc_html__('Wishlist Button', 'woo-carousel-pro'),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => '1',
            'default'      => '0',
        ]);

        $this->add_control('show_compare', [
            'label'        => esc_html__('Compare Button', 'woo-carousel-pro'),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => '1',
            'default'      => '0',
        ]);

        $this->add_control('show_filter_bar', [
            'label'        => esc_html__('Filter Bar', 'woo-carousel-pro'),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => '1',
            'default'      => '0',
        ]);

        $this->add_control('show_countdown', [
            'label'        => esc_html__('Countdown Timer', 'woo-carousel-pro'),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => '1',
            'default'      => '0',
        ]);

        $this->add_control('show_quick_view', [
            'label'        => esc_html__('Quick View', 'woo-carousel-pro'),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => '1',
            'default'      => '1',
        ]);

        $this->add_control('hover_effect', [
            'label'   => esc_html__('Hover Effect', 'woo-carousel-pro'),
            'type'    => Controls_Manager::SELECT,
            'default' => 'none',
            'options' => [
                'none'   => esc_html__('None',        'woo-carousel-pro'),
                'lift'   => esc_html__('Lift',         'woo-carousel-pro'),
                'zoom'   => esc_html__('Zoom In',      'woo-carousel-pro'),
                'glow'   => esc_html__('Glow',         'woo-carousel-pro'),
                'border' => esc_html__('Border',       'woo-carousel-pro'),
                'blur'   => esc_html__('Image Blur',   'woo-carousel-pro'),
                'shine'  => esc_html__('Shine',        'woo-carousel-pro'),
            ],
        ]);

        $this->add_control('google_font', [
            'label'       => esc_html__('Google Font', 'woo-carousel-pro'),
            'type'        => Controls_Manager::TEXT,
            'placeholder' => 'e.g. Inter, Roboto',
            'description' => esc_html__('Enter the Google Font name exactly', 'woo-carousel-pro'),
        ]);

        $this->end_controls_section();

        /* ── Carousel Settings Tab ────────────────────────────────────────── */
        $this->start_controls_section('section_carousel', [
            'label' => esc_html__('Carousel Settings', 'woo-carousel-pro'),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('items_desktop', [
            'label'   => esc_html__('Items per Row (Desktop)', 'woo-carousel-pro'),
            'type'    => Controls_Manager::NUMBER,
            'default' => 4,
            'min'     => 1,
            'max'     => 6,
        ]);

        $this->add_control('items_tablet', [
            'label'   => esc_html__('Items per Row (Tablet)', 'woo-carousel-pro'),
            'type'    => Controls_Manager::NUMBER,
            'default' => 2,
            'min'     => 1,
            'max'     => 4,
        ]);

        $this->add_control('items_mobile', [
            'label'   => esc_html__('Items per Row (Mobile)', 'woo-carousel-pro'),
            'type'    => Controls_Manager::NUMBER,
            'default' => 1,
            'min'     => 1,
            'max'     => 2,
        ]);

        $this->add_control('autoplay', [
            'label'        => esc_html__('Autoplay', 'woo-carousel-pro'),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => '1',
            'default'      => '1',
        ]);

        $this->add_control('autoplay_speed', [
            'label'     => esc_html__('Autoplay Delay (ms)', 'woo-carousel-pro'),
            'type'      => Controls_Manager::NUMBER,
            'default'   => 3000,
            'min'       => 500,
            'max'       => 10000,
            'condition' => ['autoplay' => '1'],
        ]);

        $this->add_control('loop', [
            'label'        => esc_html__('Loop', 'woo-carousel-pro'),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => '1',
            'default'      => '1',
        ]);

        $this->add_control('nav_arrows', [
            'label'        => esc_html__('Navigation Arrows', 'woo-carousel-pro'),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => '1',
            'default'      => '1',
        ]);

        $this->add_control('dots', [
            'label'        => esc_html__('Pagination Dots', 'woo-carousel-pro'),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => '1',
            'default'      => '1',
        ]);

        $this->end_controls_section();
    }

    protected function render(): void {
        $s        = $this->get_settings_for_display();
        $renderer = new WCP_Renderer();

        echo $renderer->render([
            'query_type'       => $s['query_type'],
            'products_count'   => absint($s['products_count']),
            'category'         => sanitize_text_field($s['category']),
            'tag'              => sanitize_text_field($s['tag']),
            'orderby'          => $s['orderby'],
            'order'            => $s['order'],
            'card_style'       => $s['card_style'],
            'show_rating'      => $s['show_rating'],
            'show_badge'       => $s['show_badge'],
            'show_wishlist'    => !empty($s['show_wishlist']) ? 1 : 0,
            'show_compare'     => !empty($s['show_compare']) ? 1 : 0,
            'show_filter_bar'  => !empty($s['show_filter_bar']) ? 1 : 0,
            'show_countdown'   => !empty($s['show_countdown']) ? 1 : 0,
            'show_quick_view'  => !empty($s['show_quick_view']) ? 1 : 0,
            'hover_effect'     => sanitize_key($s['hover_effect'] ?? 'none'),
            'google_font'      => sanitize_text_field($s['google_font'] ?? ''),
            'items_desktop'    => absint($s['items_desktop']),
            'items_tablet'     => absint($s['items_tablet']),
            'items_mobile'     => absint($s['items_mobile']),
            'autoplay'         => $s['autoplay'] ? 1 : 0,
            'autoplay_speed'   => absint($s['autoplay_speed']),
            'loop'             => $s['loop'] ? 1 : 0,
            'nav_arrows'       => $s['nav_arrows'] ? 1 : 0,
            'dots'             => $s['dots'] ? 1 : 0,
        ]);
    }
}
