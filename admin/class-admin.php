<?php
defined( 'ABSPATH' ) || exit;

class WCP_Admin {

    public function __construct() {
        add_action( 'admin_menu',           [ $this, 'add_menu' ] );
        add_action( 'admin_enqueue_scripts',[ $this, 'enqueue' ] );
    }

    public function add_menu(): void {
        $svg = 'data:image/svg+xml;base64,' . base64_encode(
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#a7aaad" stroke-width="1.8"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="m8 21 4-4 4 4M12 17v4"/><rect x="5" y="7" width="4" height="6" rx="1"/><rect x="10" y="7" width="4" height="6" rx="1"/><rect x="15" y="7" width="4" height="6" rx="1"/></svg>'
        );

        add_menu_page(
            esc_html__( 'WooCarousel Pro', 'woo-carousel-pro' ),
            esc_html__( 'WooCarousel',     'woo-carousel-pro' ),
            'manage_options',
            'woo-carousel-pro',
            [ $this, 'page_main' ],
            $svg,
            58
        );

        $pages = [
            'woo-carousel-pro'           => __( 'Dashboard',       'woo-carousel-pro' ),
            'woo-carousel-pro-create'    => __( '+ New Carousel',  'woo-carousel-pro' ),
            'woo-carousel-pro-design'    => __( '🎨 Card Designer','woo-carousel-pro' ),
            'woo-carousel-pro-settings'  => __( 'Settings',        'woo-carousel-pro' ),
            'woo-carousel-pro-colors'    => __( 'Colors',          'woo-carousel-pro' ),
            'woo-carousel-pro-shortcodes'=> __( 'Shortcodes',      'woo-carousel-pro' ),
        ];

        foreach ( $pages as $slug => $title ) {
            $cb = ( $slug === 'woo-carousel-pro' ) ? [ $this, 'page_main' ] : [ $this, 'page_main' ];
            add_submenu_page(
                'woo-carousel-pro',
                esc_html( $title ),
                esc_html( $title ),
                'manage_options',
                $slug,
                $cb
            );
        }
    }

    public function page_main(): void {
        $page = sanitize_key( $_GET['page'] ?? 'woo-carousel-pro' );

        $tab_map = [
            'woo-carousel-pro'            => 'dashboard',
            'woo-carousel-pro-create'     => 'create',
            'woo-carousel-pro-design'     => 'design',
            'woo-carousel-pro-settings'   => 'settings',
            'woo-carousel-pro-colors'     => 'colors',
            'woo-carousel-pro-shortcodes' => 'shortcodes',
        ];

        $tab = $tab_map[ $page ] ?? 'dashboard';

        if ( $tab === 'design' ) {
            // Design page has its own full-width layout
            require_once WCP_DIR . 'admin/views/design-wrapper.php';
        } else {
            require_once WCP_DIR . 'admin/views/dashboard.php';
        }
    }

    public function enqueue( string $hook ): void {
        // Only load on WooCarousel pages
        if ( ! $this->is_wcp_page( $hook ) ) return;

        $page = sanitize_key( $_GET['page'] ?? '' );

        wp_enqueue_style( 'wp-color-picker' );
        wp_enqueue_style( 'wcp-admin', WCP_URL . 'assets/css/admin.css', [ 'wp-color-picker' ], WCP_VERSION );

        wp_enqueue_media();
        wp_enqueue_script( 'wp-color-picker' );
        wp_enqueue_script(
            'wcp-admin',
            WCP_URL . 'assets/js/admin.js',
            [ 'jquery', 'wp-color-picker' ],
            WCP_VERSION,
            true
        );

        if ( $page === 'woo-carousel-pro-design' ) {
            wp_enqueue_style(
                'wcp-frontend',
                WCP_URL . 'assets/css/frontend.css',
                [], WCP_VERSION
            );
            wp_enqueue_style(
                'wcp-design',
                WCP_URL . 'assets/css/design.css',
                [ 'wcp-admin', 'wcp-frontend' ], WCP_VERSION
            );
            wp_enqueue_script(
                'wcp-design',
                WCP_URL . 'assets/js/design.js',
                [ 'jquery', 'wp-color-picker', 'wcp-admin' ],
                WCP_VERSION,
                true
            );
        }

        wp_localize_script( 'wcp-admin', 'wcpAdmin', [
            'ajaxUrl' => admin_url( 'admin-ajax.php' ),
            'nonce'   => wp_create_nonce( 'wcp_admin' ),
            'siteUrl' => get_site_url(),
        ] );
    }

    private function is_wcp_page( string $hook ): bool {
        $wcp_hooks = [ 'toplevel_page_woo-carousel-pro', 'woocarousel_page_' ];
        foreach ( $wcp_hooks as $h ) {
            if ( strpos( $hook, 'woo-carousel-pro' ) !== false ) return true;
        }
        return false;
    }
}

new WCP_Admin();
