<?php
defined('ABSPATH') || exit;

class WCP_VC_Integration {

    public function __construct() {
        if (!function_exists('vc_map')) return;

        vc_map([
            'name'        => esc_html__('WooCarousel Pro', 'woo-carousel-pro'),
            'base'        => 'wcp_carousel',
            'category'    => esc_html__('WooCommerce', 'woo-carousel-pro'),
            'description' => esc_html__('Product carousel with 6 card styles + premium features.', 'woo-carousel-pro'),
            'params'      => [

                /* ── Products ──────────────────────────────────────────── */
                [
                    'type'       => 'dropdown',
                    'heading'    => esc_html__('Show Products', 'woo-carousel-pro'),
                    'param_name' => 'type',
                    'value'      => [
                        esc_html__('Recent',       'woo-carousel-pro') => 'recent',
                        esc_html__('Featured',     'woo-carousel-pro') => 'featured',
                        esc_html__('On Sale',      'woo-carousel-pro') => 'sale',
                        esc_html__('Best Selling', 'woo-carousel-pro') => 'best_selling',
                        esc_html__('Top Rated',    'woo-carousel-pro') => 'top_rated',
                    ],
                    'std'   => 'recent',
                    'group' => esc_html__('Products', 'woo-carousel-pro'),
                ],
                [
                    'type'       => 'textfield',
                    'heading'    => esc_html__('Products Count', 'woo-carousel-pro'),
                    'param_name' => 'count',
                    'value'      => '8',
                    'group'      => esc_html__('Products', 'woo-carousel-pro'),
                ],
                [
                    'type'        => 'textfield',
                    'heading'     => esc_html__('Category Slug(s)', 'woo-carousel-pro'),
                    'param_name'  => 'category',
                    'description' => esc_html__('Comma-separated product_cat slugs', 'woo-carousel-pro'),
                    'group'       => esc_html__('Products', 'woo-carousel-pro'),
                ],
                [
                    'type'        => 'textfield',
                    'heading'     => esc_html__('Tag Slug(s)', 'woo-carousel-pro'),
                    'param_name'  => 'tag',
                    'description' => esc_html__('Comma-separated product_tag slugs', 'woo-carousel-pro'),
                    'group'       => esc_html__('Products', 'woo-carousel-pro'),
                ],
                [
                    'type'       => 'dropdown',
                    'heading'    => esc_html__('Order By', 'woo-carousel-pro'),
                    'param_name' => 'orderby',
                    'value'      => [
                        esc_html__('Date',       'woo-carousel-pro') => 'date',
                        esc_html__('Price',      'woo-carousel-pro') => 'price',
                        esc_html__('Popularity', 'woo-carousel-pro') => 'popularity',
                        esc_html__('Rating',     'woo-carousel-pro') => 'rating',
                        esc_html__('Random',     'woo-carousel-pro') => 'rand',
                    ],
                    'std'   => 'date',
                    'group' => esc_html__('Products', 'woo-carousel-pro'),
                ],
                [
                    'type'       => 'dropdown',
                    'heading'    => esc_html__('Order', 'woo-carousel-pro'),
                    'param_name' => 'order',
                    'value'      => ['DESC' => 'DESC', 'ASC' => 'ASC'],
                    'std'        => 'DESC',
                    'group'      => esc_html__('Products', 'woo-carousel-pro'),
                ],

                /* ── Appearance ────────────────────────────────────────── */
                [
                    'type'       => 'dropdown',
                    'heading'    => esc_html__('Card Style', 'woo-carousel-pro'),
                    'param_name' => 'style',
                    'value'      => [
                        esc_html__('Classic',     'woo-carousel-pro') => 'classic',
                        esc_html__('Modern Dark', 'woo-carousel-pro') => 'modern',
                        esc_html__('Minimal',     'woo-carousel-pro') => 'minimal',
                        esc_html__('Gradient',    'woo-carousel-pro') => 'gradient',
                        esc_html__('Polaroid',    'woo-carousel-pro') => 'polaroid',
                        esc_html__('Flip Card',   'woo-carousel-pro') => 'flip',
                    ],
                    'std'   => 'classic',
                    'group' => esc_html__('Appearance', 'woo-carousel-pro'),
                ],
                [
                    'type'       => 'textfield',
                    'heading'    => esc_html__('Items per Row (Desktop)', 'woo-carousel-pro'),
                    'param_name' => 'per_row',
                    'value'      => '4',
                    'group'      => esc_html__('Appearance', 'woo-carousel-pro'),
                ],

                /* ── Premium Features ──────────────────────────────────── */
                [
                    'type'       => 'checkbox',
                    'heading'    => esc_html__('Wishlist Button', 'woo-carousel-pro'),
                    'param_name' => 'wishlist',
                    'value'      => [esc_html__('Yes', 'woo-carousel-pro') => '1'],
                    'group'      => esc_html__('✦ Premium', 'woo-carousel-pro'),
                ],
                [
                    'type'       => 'checkbox',
                    'heading'    => esc_html__('Compare Button', 'woo-carousel-pro'),
                    'param_name' => 'compare',
                    'value'      => [esc_html__('Yes', 'woo-carousel-pro') => '1'],
                    'group'      => esc_html__('✦ Premium', 'woo-carousel-pro'),
                ],
                [
                    'type'       => 'checkbox',
                    'heading'    => esc_html__('Filter Bar', 'woo-carousel-pro'),
                    'param_name' => 'filters',
                    'value'      => [esc_html__('Yes', 'woo-carousel-pro') => '1'],
                    'group'      => esc_html__('✦ Premium', 'woo-carousel-pro'),
                ],
                [
                    'type'       => 'checkbox',
                    'heading'    => esc_html__('Countdown Timer', 'woo-carousel-pro'),
                    'param_name' => 'countdown',
                    'value'      => [esc_html__('Yes', 'woo-carousel-pro') => '1'],
                    'group'      => esc_html__('✦ Premium', 'woo-carousel-pro'),
                ],
                [
                    'type'       => 'checkbox',
                    'heading'    => esc_html__('Quick View', 'woo-carousel-pro'),
                    'param_name' => 'quickview',
                    'value'      => [esc_html__('Yes', 'woo-carousel-pro') => '1'],
                    'std'        => '1',
                    'group'      => esc_html__('✦ Premium', 'woo-carousel-pro'),
                ],
                [
                    'type'       => 'dropdown',
                    'heading'    => esc_html__('Hover Effect', 'woo-carousel-pro'),
                    'param_name' => 'hover',
                    'value'      => [
                        esc_html__('None',    'woo-carousel-pro') => 'none',
                        esc_html__('Lift',    'woo-carousel-pro') => 'lift',
                        esc_html__('Zoom',    'woo-carousel-pro') => 'zoom',
                        esc_html__('Glow',    'woo-carousel-pro') => 'glow',
                        esc_html__('Border',  'woo-carousel-pro') => 'border',
                        esc_html__('Blur',    'woo-carousel-pro') => 'blur',
                        esc_html__('Shine',   'woo-carousel-pro') => 'shine',
                    ],
                    'std'   => 'none',
                    'group' => esc_html__('✦ Premium', 'woo-carousel-pro'),
                ],
                [
                    'type'        => 'textfield',
                    'heading'     => esc_html__('Google Font', 'woo-carousel-pro'),
                    'param_name'  => 'font',
                    'description' => esc_html__('Google Font name (e.g. Inter)', 'woo-carousel-pro'),
                    'group'       => esc_html__('✦ Premium', 'woo-carousel-pro'),
                ],

                /* ── Carousel ──────────────────────────────────────────── */
                [
                    'type'       => 'checkbox',
                    'heading'    => esc_html__('Autoplay', 'woo-carousel-pro'),
                    'param_name' => 'autoplay',
                    'value'      => [esc_html__('Yes', 'woo-carousel-pro') => '1'],
                    'std'        => '1',
                    'group'      => esc_html__('Carousel', 'woo-carousel-pro'),
                ],
                [
                    'type'       => 'textfield',
                    'heading'    => esc_html__('Autoplay Delay (ms)', 'woo-carousel-pro'),
                    'param_name' => 'speed',
                    'value'      => '3000',
                    'group'      => esc_html__('Carousel', 'woo-carousel-pro'),
                ],
                [
                    'type'       => 'checkbox',
                    'heading'    => esc_html__('Loop', 'woo-carousel-pro'),
                    'param_name' => 'loop',
                    'value'      => [esc_html__('Yes', 'woo-carousel-pro') => '1'],
                    'std'        => '1',
                    'group'      => esc_html__('Carousel', 'woo-carousel-pro'),
                ],
                [
                    'type'       => 'checkbox',
                    'heading'    => esc_html__('Navigation Arrows', 'woo-carousel-pro'),
                    'param_name' => 'arrows',
                    'value'      => [esc_html__('Yes', 'woo-carousel-pro') => '1'],
                    'std'        => '1',
                    'group'      => esc_html__('Carousel', 'woo-carousel-pro'),
                ],
                [
                    'type'       => 'checkbox',
                    'heading'    => esc_html__('Pagination Dots', 'woo-carousel-pro'),
                    'param_name' => 'dots',
                    'value'      => [esc_html__('Yes', 'woo-carousel-pro') => '1'],
                    'std'        => '1',
                    'group'      => esc_html__('Carousel', 'woo-carousel-pro'),
                ],
            ],
        ]);
    }
}

new WCP_VC_Integration();
