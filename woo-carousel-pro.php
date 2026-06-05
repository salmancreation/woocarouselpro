<?php
/**
 * Plugin Name:       WooCarousel Pro
 * Plugin URI:        https://woocarouselpro.com
 * Description:       Advanced WooCommerce product carousel — 6 card styles, live card designer, Quick View, Wishlist, Compare, AJAX Filters, Countdown Timer, Google Fonts, Elementor, Divi, Visual Composer & shortcode support. Fully responsive with Swiper 11.
 * Version:           2.0.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            WooCarousel Pro
 * Author URI:        https://woocarouselpro.com
 * Text Domain:       woo-carousel-pro
 * Domain Path:       /languages
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * WC requires at least: 6.0
 * WC tested up to:      9.0
 */

defined( 'ABSPATH' ) || exit;

define( 'WCP_VERSION',  '2.0.0' );
define( 'WCP_FILE',     __FILE__ );
define( 'WCP_DIR',      plugin_dir_path( __FILE__ ) );
define( 'WCP_URL',      plugin_dir_url( __FILE__ ) );
define( 'WCP_BASENAME', plugin_basename( __FILE__ ) );

register_activation_hook(   __FILE__, [ 'WCP_Plugin', 'activate' ] );
register_deactivation_hook( __FILE__, [ 'WCP_Plugin', 'deactivate' ] );

final class WCP_Plugin {

    private static ?self $instance = null;

    public static function instance(): self {
        if ( null === self::$instance ) self::$instance = new self();
        return self::$instance;
    }

    private function __construct() {
        add_action( 'init',           [ $this, 'load_textdomain' ] );
        add_action( 'plugins_loaded', [ $this, 'init' ], 5 );
    }

    public function load_textdomain(): void {
        load_plugin_textdomain( 'woo-carousel-pro', false, dirname( WCP_BASENAME ) . '/languages' );
    }

    public function init(): void {
        if ( ! class_exists( 'WooCommerce' ) ) {
            add_action( 'admin_notices', [ $this, 'notice_wc_missing' ] );
            return;
        }

        $this->includes();
        $this->hooks();
    }

    private function includes(): void {
        require_once WCP_DIR . 'includes/class-cpt.php';
        require_once WCP_DIR . 'includes/class-renderer.php';
        require_once WCP_DIR . 'includes/class-shortcode.php';
        require_once WCP_DIR . 'admin/class-admin.php';

        add_action( 'elementor/widgets/register', static function ( $mgr ) {
            require_once WCP_DIR . 'includes/class-elementor-widget.php';
            $mgr->register( new WCP_Elementor_Widget() );
        } );

        add_action( 'vc_before_init', static function () {
            require_once WCP_DIR . 'includes/class-vc-integration.php';
        } );

        add_action( 'divi_extensions_init', static function () {
            require_once WCP_DIR . 'includes/class-divi-extension.php';
        } );
    }

    private function hooks(): void {
        add_action( 'wp_enqueue_scripts', [ $this, 'frontend_assets' ] );
    }

    public function frontend_assets(): void {
        wp_enqueue_style(
            'swiper',
            'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
            [], '11.0.0'
        );
        wp_enqueue_style(
            'wcp-frontend',
            WCP_URL . 'assets/css/frontend.css',
            [ 'swiper' ], WCP_VERSION
        );
        wp_enqueue_script(
            'swiper',
            'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
            [], '11.0.0', true
        );
        wp_enqueue_script(
            'wcp-frontend',
            WCP_URL . 'assets/js/frontend.js',
            [ 'swiper', 'jquery' ], WCP_VERSION, true
        );

        // Enqueue WooCommerce add-to-cart scripts on all pages (for AJAX cart from carousel)
        if ( function_exists( 'wp_enqueue_script' ) ) {
            wp_enqueue_script( 'wc-add-to-cart' );
            wp_enqueue_script( 'wc-add-to-cart-variation' );
        }

        wp_localize_script( 'wcp-frontend', 'wcpData', [
            'ajaxUrl' => admin_url( 'admin-ajax.php' ),
            'nonce'   => wp_create_nonce( 'wcp_frontend' ),
        ] );
    }

    public function notice_wc_missing(): void {
        printf(
            '<div class="notice notice-error is-dismissible"><p>%s</p></div>',
            '<strong>WooCarousel Pro</strong> requires WooCommerce to be installed and activated.'
        );
    }

    public static function activate(): void {
        if ( ! get_option( 'wcp_settings' ) ) {
            update_option( 'wcp_settings', [
                'items_desktop'    => 4,
                'items_tablet'     => 2,
                'items_mobile'     => 1,
                'autoplay'         => 1,
                'autoplay_speed'   => 3000,
                'transition_speed' => 600,
                'loop'             => 1,
                'nav_arrows'       => 1,
                'dots'             => 1,
                'card_style'       => 'classic',
                'show_rating'      => 1,
                'show_badge'       => 1,
                'show_wishlist'    => 0,
                'show_compare'     => 0,
                'show_filter_bar'  => 0,
                'show_countdown'   => 0,
                'show_quick_view'  => 1,
                'hover_effect'     => 'none',
                'google_font'      => '',
                'font_weight'      => 400,
                'products_to_show' => 'recent',
                'products_count'   => 8,
                'orderby'          => 'date',
                'order'            => 'DESC',
            ] );
        }
        if ( ! get_option( 'wcp_colors' ) ) {
            update_option( 'wcp_colors', [
                'primary'      => '#7B2FBE', 'secondary'  => '#FF6B6B', 'accent'       => '#06D6A0',
                'card_bg'      => '#FFFFFF', 'card_border' => '#E8E8E8', 'card_text'   => '#1A1A2E',
                'card_subtext' => '#6B7280', 'price_color' => '#7B2FBE', 'sale_color'  => '#FF6B6B',
                'btn_bg'       => '#7B2FBE', 'btn_text'    => '#FFFFFF', 'btn_hover_bg'=> '#5A1F9A',
                'badge_bg'     => '#FF6B6B', 'badge_text'  => '#FFFFFF',
                'arrow_bg'     => '#7B2FBE', 'arrow_color' => '#FFFFFF', 'dot_color'   => '#7B2FBE',
            ] );
        }
        if ( ! get_option( 'wcp_design' ) ) {
            update_option( 'wcp_design', [
                'card_radius'     => 12,
                'img_height'      => 220,
                'card_gap'        => 20,
                'title_size'      => 15,
                'title_weight'    => 700,
                'price_size'      => 15,
                'btn_style'       => 'solid',
                'btn_radius'      => 8,
                'btn_size'        => 13,
                'carousel_effect' => 'slide',
                'entrance_anim'   => 'none',
                'anim_duration'   => 600,
                'card_layout'     => 'standard',
                'direction'       => 'horizontal',
                'custom_css'      => '',
            ] );
        }
        flush_rewrite_rules();
    }

    public static function deactivate(): void {
        flush_rewrite_rules();
    }
}

WCP_Plugin::instance();
