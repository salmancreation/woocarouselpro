<?php
/**
 * WCP_Carousel_Manager
 *
 * Stores saved carousel configurations in wp_options (no custom post type).
 * Products are always queried via WooCommerce's native `product` post type.
 *
 * Option layout:
 *   wcp_saved_carousels  => [ id => config_array, ... ]
 *   wcp_next_carousel_id => int (auto-increment counter)
 */
defined('ABSPATH') || exit;

class WCP_Carousel_Manager {

    const OPTION_KEY  = 'wcp_saved_carousels';
    const NEXT_ID_KEY = 'wcp_next_carousel_id';

    /* ── Static CRUD helpers ─────────────────────────────────────────────── */

    /**
     * Return all saved carousels as [ id => config ].
     */
    public static function get_all(): array {
        return (array) get_option( self::OPTION_KEY, [] );
    }

    /**
     * Return a single saved carousel config or NULL if not found.
     */
    public static function get( int $id ): ?array {
        $all = self::get_all();
        return isset( $all[ $id ] ) ? (array) $all[ $id ] : null;
    }

    /**
     * Insert or update a carousel config.
     * Returns the carousel ID.
     */
    public static function save( array $data, int $id = 0 ): int {
        $all = self::get_all();

        if ( ! $id ) {
            $id = (int) get_option( self::NEXT_ID_KEY, 1 );
            update_option( self::NEXT_ID_KEY, $id + 1 );
        }

        $data['id']      = $id;
        $data['updated'] = current_time( 'mysql' );
        $all[ $id ]      = $data;

        update_option( self::OPTION_KEY, $all );
        return $id;
    }

    /**
     * Permanently delete a carousel config by ID.
     */
    public static function delete( int $id ): void {
        $all = self::get_all();
        unset( $all[ $id ] );
        update_option( self::OPTION_KEY, $all );
    }

    /* ── AJAX bootstrap ──────────────────────────────────────────────────── */

    public function __construct() {
        add_action( 'wp_ajax_wcp_save_carousel',    [ $this, 'ajax_save' ] );
        add_action( 'wp_ajax_wcp_delete_carousel',  [ $this, 'ajax_delete' ] );
        add_action( 'wp_ajax_wcp_get_carousels',    [ $this, 'ajax_get_list' ] );
        add_action( 'wp_ajax_wcp_get_carousel',     [ $this, 'ajax_get_one' ] );
        add_action( 'wp_ajax_wcp_save_settings',    [ $this, 'ajax_save_settings' ] );
        add_action( 'wp_ajax_wcp_save_colors',      [ $this, 'ajax_save_colors' ] );
    }

    /* ── AJAX: save carousel ─────────────────────────────────────────────── */

    public function ajax_save(): void {
        check_ajax_referer( 'wcp_admin', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( 'Unauthorized' );
        }

        $id = absint( $_POST['carousel_id'] ?? 0 );

        $config = [
            'title'       => sanitize_text_field( $_POST['title']      ?? 'Untitled Carousel' ),
            'card_style'  => sanitize_key(        $_POST['card_style'] ?? 'classic' ),
            'query_type'  => sanitize_key(        $_POST['query_type'] ?? 'recent' ),
            'category'    => sanitize_text_field( $_POST['category']   ?? '' ),
            'tag'         => sanitize_text_field( $_POST['tag']        ?? '' ),
            'count'       => absint(              $_POST['count']      ?? 8 ),
            'orderby'     => sanitize_key(        $_POST['orderby']    ?? 'date' ),
            'order'       => sanitize_key(        $_POST['order']      ?? 'DESC' ),
            'autoplay'    => absint(              $_POST['autoplay']   ?? 1 ),
            'speed'       => absint(              $_POST['speed']      ?? 3000 ),
            'loop'        => absint(              $_POST['loop']       ?? 1 ),
            'arrows'      => absint(              $_POST['arrows']     ?? 1 ),
            'dots'        => absint(              $_POST['dots']       ?? 1 ),
            'per_row'     => absint(              $_POST['per_row']    ?? 4 ),
            'created'     => $id ? '' : current_time( 'mysql' ),
        ];

        // Validate card_style is one of our known styles
        $allowed_styles = [ 'classic', 'modern', 'minimal', 'gradient', 'polaroid', 'flip' ];
        if ( ! in_array( $config['card_style'], $allowed_styles, true ) ) {
            $config['card_style'] = 'classic';
        }

        // Validate order
        if ( ! in_array( strtoupper( $config['order'] ), [ 'ASC', 'DESC' ], true ) ) {
            $config['order'] = 'DESC';
        }

        $saved_id = self::save( $config, $id );

        wp_send_json_success( [
            'id'        => $saved_id,
            'shortcode' => '[wcp_carousel id="' . $saved_id . '"]',
            'message'   => $id ? 'Carousel updated successfully!' : 'Carousel created successfully!',
        ] );
    }

    /* ── AJAX: delete carousel ───────────────────────────────────────────── */

    public function ajax_delete(): void {
        check_ajax_referer( 'wcp_admin', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( 'Unauthorized' );
        }

        $id = absint( $_POST['carousel_id'] ?? 0 );
        if ( ! $id ) {
            wp_send_json_error( 'Invalid ID' );
        }

        if ( ! self::get( $id ) ) {
            wp_send_json_error( 'Carousel not found' );
        }

        self::delete( $id );
        wp_send_json_success( [ 'message' => 'Carousel deleted.' ] );
    }

    /* ── AJAX: list all carousels ────────────────────────────────────────── */

    public function ajax_get_list(): void {
        check_ajax_referer( 'wcp_admin', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( 'Unauthorized' );
        }

        $all  = self::get_all();
        $list = [];

        foreach ( $all as $id => $cfg ) {
            $list[] = [
                'id'        => (int) $id,
                'title'     => $cfg['title']      ?? 'Untitled',
                'style'     => $cfg['card_style']  ?? 'classic',
                'count'     => $cfg['count']       ?? 8,
                'shortcode' => '[wcp_carousel id="' . $id . '"]',
                'date'      => ! empty( $cfg['created'] )
                               ? date_i18n( 'M j, Y', strtotime( $cfg['created'] ) )
                               : '—',
            ];
        }

        wp_send_json_success( $list );
    }

    /* ── AJAX: get single carousel ───────────────────────────────────────── */

    public function ajax_get_one(): void {
        check_ajax_referer( 'wcp_admin', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( 'Unauthorized' );
        }

        $id  = absint( $_POST['carousel_id'] ?? 0 );
        $cfg = self::get( $id );

        if ( ! $cfg ) {
            wp_send_json_error( 'Carousel not found' );
        }

        wp_send_json_success( $cfg );
    }

    /* ── AJAX: save global settings ──────────────────────────────────────── */

    public function ajax_save_settings(): void {
        check_ajax_referer( 'wcp_admin', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( 'Unauthorized' );
        }

        $allowed = [
            'items_desktop', 'items_tablet', 'items_mobile',
            'autoplay', 'autoplay_speed', 'transition_speed',
            'loop', 'nav_arrows', 'dots', 'card_style',
            'show_rating', 'show_badge', 'show_wishlist',
            'products_to_show', 'products_count', 'category',
            'orderby', 'order',
        ];

        $settings = [];
        foreach ( $allowed as $key ) {
            if ( isset( $_POST[ $key ] ) ) {
                $settings[ $key ] = sanitize_text_field( wp_unslash( $_POST[ $key ] ) );
            }
        }

        update_option( 'wcp_settings', $settings );
        wp_send_json_success( [ 'message' => 'Settings saved!' ] );
    }

    /* ── AJAX: save colors ───────────────────────────────────────────────── */

    public function ajax_save_colors(): void {
        check_ajax_referer( 'wcp_admin', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( 'Unauthorized' );
        }

        $allowed = [
            'primary', 'secondary', 'accent',
            'card_bg', 'card_border', 'card_text', 'card_subtext',
            'price_color', 'sale_color',
            'btn_bg', 'btn_text', 'btn_hover_bg',
            'badge_bg', 'badge_text',
            'arrow_bg', 'arrow_color', 'dot_color',
        ];

        $colors = [];
        foreach ( $allowed as $key ) {
            if ( isset( $_POST[ $key ] ) ) {
                $hex = sanitize_hex_color( wp_unslash( $_POST[ $key ] ) );
                if ( $hex ) {
                    $colors[ $key ] = $hex;
                }
            }
        }

        update_option( 'wcp_colors', $colors );
        wp_send_json_success( [ 'message' => 'Colors saved!' ] );
    }
}

new WCP_Carousel_Manager();
