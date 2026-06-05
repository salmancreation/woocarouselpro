<?php
defined( 'ABSPATH' ) || exit;
if ( ! current_user_can( 'manage_options' ) ) return;

// Require renderer for schema data
if ( ! class_exists( 'WCP_Renderer' ) ) {
    require_once WCP_DIR . 'includes/class-renderer.php';
}
?>
<div class="wcp-admin-wrap">

    <!-- ── Header ──────────────────────────────────────────────────────── -->
    <header class="wcp-admin-header">
        <div class="wcp-admin-header__brand">
            <div class="wcp-admin-header__logo">
                <svg viewBox="0 0 40 40" fill="none"><rect width="40" height="40" rx="10" fill="#7B2FBE"/><rect x="6" y="12" width="28" height="18" rx="3" stroke="#fff" stroke-width="2"/><rect x="12" y="12" width="2" height="18" fill="rgba(255,255,255,.3)"/><rect x="26" y="12" width="2" height="18" fill="rgba(255,255,255,.3)"/><circle cx="20" cy="34" r="2" fill="#FF6B6B"/></svg>
            </div>
            <div>
                <span class="wcp-admin-header__title">WooCarousel Pro</span>
                <span class="wcp-admin-header__version">v<?php echo esc_html( WCP_VERSION ); ?></span>
            </div>
        </div>
        <nav class="wcp-admin-nav">
            <?php
            $tabs = [
                [ 'page' => 'woo-carousel-pro',            'icon' => '⊞',   'label' => 'Dashboard'    ],
                [ 'page' => 'woo-carousel-pro-create',     'icon' => '+',    'label' => 'New Carousel' ],
                [ 'page' => 'woo-carousel-pro-design',     'icon' => '🎨',   'label' => 'Card Designer'],
                [ 'page' => 'woo-carousel-pro-settings',   'icon' => '⚙',   'label' => 'Settings'     ],
                [ 'page' => 'woo-carousel-pro-colors',     'icon' => '🎨',   'label' => 'Colors'       ],
                [ 'page' => 'woo-carousel-pro-shortcodes', 'icon' => '{ }',  'label' => 'Shortcodes'   ],
            ];
            $current = sanitize_key( $_GET['page'] ?? 'woo-carousel-pro' );
            foreach ( $tabs as $t ) : ?>
                <a href="<?php echo esc_url( admin_url( 'admin.php?page=' . $t['page'] ) ); ?>"
                   class="wcp-nav-tab <?php echo $current === $t['page'] ? 'is-active' : ''; ?>">
                    <span class="wcp-nav-tab__icon"><?php echo esc_html( $t['icon'] ); ?></span>
                    <?php echo esc_html( $t['label'] ); ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </header>

    <!-- ── Design tab body (full height, no body padding) ──────────────── -->
    <?php require_once WCP_DIR . 'admin/views/design.php'; ?>

    <footer class="wcp-admin-footer">
        <span>WooCarousel Pro v<?php echo esc_html( WCP_VERSION ); ?> — Made with ♥</span>
        <div class="wcp-footer-links">
            <a href="https://woocarouselpro.com/docs" target="_blank" rel="noopener"><?php esc_html_e( 'Documentation', 'woo-carousel-pro' ); ?></a>
            <a href="https://woocarouselpro.com/support" target="_blank" rel="noopener"><?php esc_html_e( 'Support', 'woo-carousel-pro' ); ?></a>
        </div>
    </footer>

</div>
