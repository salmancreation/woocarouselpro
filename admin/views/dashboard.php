<?php
defined('ABSPATH') || exit;
if (!current_user_can('manage_options')) return;

$active_tab = isset($_GET['tab']) ? sanitize_key($_GET['tab']) : 'dashboard';
$settings   = (array) get_option('wcp_settings', []);
$colors     = (array) get_option('wcp_colors', []);

$card_styles = [
    'classic'  => ['label' => 'Classic',     'icon' => '🃏', 'desc' => 'Traditional card with image, title, price & button'],
    'modern'   => ['label' => 'Modern Dark',  'icon' => '🌑', 'desc' => 'Dark overlay with text on the image'],
    'minimal'  => ['label' => 'Minimal',      'icon' => '✦',  'desc' => 'Clean lines, lots of white space'],
    'gradient' => ['label' => 'Gradient',     'icon' => '🌈', 'desc' => 'Vibrant gradient overlay on product image'],
    'polaroid' => ['label' => 'Polaroid',     'icon' => '📷', 'desc' => 'Retro photo-frame style with shadow'],
    'flip'     => ['label' => 'Flip Card',    'icon' => '🔄', 'desc' => 'Hover to flip and reveal product details'],
];

$color_fields = [
    'primary'      => ['label' => 'Primary Color',      'group' => 'Brand'],
    'secondary'    => ['label' => 'Secondary Color',    'group' => 'Brand'],
    'accent'       => ['label' => 'Accent Color',       'group' => 'Brand'],
    'card_bg'      => ['label' => 'Card Background',    'group' => 'Card'],
    'card_border'  => ['label' => 'Card Border',        'group' => 'Card'],
    'card_text'    => ['label' => 'Card Text',          'group' => 'Card'],
    'card_subtext' => ['label' => 'Subtext / Meta',     'group' => 'Card'],
    'price_color'  => ['label' => 'Price',              'group' => 'Typography'],
    'sale_color'   => ['label' => 'Sale Price',         'group' => 'Typography'],
    'btn_bg'       => ['label' => 'Button Background',  'group' => 'Button'],
    'btn_text'     => ['label' => 'Button Text',        'group' => 'Button'],
    'btn_hover_bg' => ['label' => 'Button Hover BG',    'group' => 'Button'],
    'badge_bg'     => ['label' => 'Badge Background',   'group' => 'Badge'],
    'badge_text'   => ['label' => 'Badge Text',         'group' => 'Badge'],
    'arrow_bg'     => ['label' => 'Arrow Background',   'group' => 'Navigation'],
    'arrow_color'  => ['label' => 'Arrow Icon',         'group' => 'Navigation'],
    'dot_color'    => ['label' => 'Pagination Dot',     'group' => 'Navigation'],
];

$color_defaults = [
    'primary'=>'#7B2FBE','secondary'=>'#FF6B6B','accent'=>'#06D6A0',
    'card_bg'=>'#FFFFFF','card_border'=>'#E8E8E8','card_text'=>'#333333','card_subtext'=>'#888888',
    'price_color'=>'#7B2FBE','sale_color'=>'#FF6B6B',
    'btn_bg'=>'#7B2FBE','btn_text'=>'#FFFFFF','btn_hover_bg'=>'#5A1F9A',
    'badge_bg'=>'#FF6B6B','badge_text'=>'#FFFFFF',
    'arrow_bg'=>'#7B2FBE','arrow_color'=>'#FFFFFF','dot_color'=>'#7B2FBE',
];

$hover_effects = [
    'none'   => 'None',
    'lift'   => 'Lift (Default)',
    'zoom'   => 'Zoom In',
    'glow'   => 'Glow',
    'border' => 'Border Highlight',
    'blur'   => 'Image Blur',
    'shine'  => 'Shine',
];
?>
<div class="wcp-admin-wrap">

    <!-- ── Header ────────────────────────────────────────────────── -->
    <header class="wcp-admin-header">
        <div class="wcp-admin-header__brand">
            <div class="wcp-admin-header__logo">
                <svg viewBox="0 0 40 40" fill="none"><rect width="40" height="40" rx="10" fill="#7B2FBE"/><rect x="6" y="12" width="28" height="18" rx="3" stroke="#fff" stroke-width="2"/><path d="M6 18h28M14 12v18M26 12v18" stroke="#fff" stroke-width="1.5"/><circle cx="20" cy="34" r="2" fill="#FF6B6B"/></svg>
            </div>
            <div>
                <span class="wcp-admin-header__title">WooCarousel Pro</span>
                <span class="wcp-admin-header__version">v<?= WCP_VERSION ?></span>
            </div>
        </div>
        <nav class="wcp-admin-nav">
            <?php
            $tabs = [
                'dashboard'  => ['icon' => '⊞',  'label' => 'Dashboard'],
                'design'     => ['icon' => '🎨', 'label' => 'Card Designer'],
                'create'    => ['icon' => '+',   'label' => 'New Carousel'],
                'settings'  => ['icon' => '⚙',  'label' => 'Settings'],
                'colors'    => ['icon' => '🎨',  'label' => 'Colors'],
                'shortcodes'=> ['icon' => '{ }', 'label' => 'Shortcodes'],
            ];
            foreach ($tabs as $slug => $info): ?>
                <a href="<?= esc_url(admin_url('admin.php?page=woo-carousel-pro' . ($slug === 'dashboard' ? '' : '-' . $slug))) ?>"
                   class="wcp-nav-tab <?= (sanitize_key($_GET['page'] ?? 'woo-carousel-pro') === ('woo-carousel-pro' . ($slug === 'dashboard' ? '' : '-' . $slug))) ? 'is-active' : '' ?>">
                    <span class="wcp-nav-tab__icon"><?= $info['icon'] ?></span>
                    <?= esc_html($info['label']) ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </header>

    <!-- ── Page Body ─────────────────────────────────────────────── -->
    <div class="wcp-admin-body">

    <?php if ($active_tab === 'dashboard'): ?>

        <!-- Stats bar -->
        <div class="wcp-stats-row">
            <?php
            $total    = wp_count_posts('wcp_carousel')->publish ?? 0;
            $products = wp_count_posts('product')->publish ?? 0;
            $cats     = wp_count_terms('product_cat');
            ?>
            <div class="wcp-stat-card"><div class="wcp-stat-card__num"><?= $total ?></div><div class="wcp-stat-card__label">Saved Carousels</div></div>
            <div class="wcp-stat-card"><div class="wcp-stat-card__num"><?= $products ?></div><div class="wcp-stat-card__label">WooCommerce Products</div></div>
            <div class="wcp-stat-card"><div class="wcp-stat-card__num"><?= $cats ?></div><div class="wcp-stat-card__label">Product Categories</div></div>
            <div class="wcp-stat-card"><div class="wcp-stat-card__num">6</div><div class="wcp-stat-card__label">Card Styles</div></div>
        </div>

        <!-- Saved carousels table -->
        <div class="wcp-panel">
            <div class="wcp-panel__header">
                <h2>Your Carousels</h2>
                <a href="<?= esc_url(admin_url('admin.php?page=woo-carousel-pro&tab=create')) ?>" class="wcp-btn-primary">+ New Carousel</a>
            </div>
            <div id="wcp-carousels-list">
                <div class="wcp-loading">Loading carousels…</div>
            </div>
        </div>

        <!-- Import/Export -->
        <div class="wcp-panel">
            <div class="wcp-panel__header"><h2>Import / Export Carousels</h2></div>
            <div class="wcp-form-section" style="display:flex;gap:24px;flex-wrap:wrap;align-items:flex-end;">
                <div>
                    <label style="display:block;font-size:12px;font-weight:600;color:var(--wcp-muted);margin-bottom:6px;">Export all carousels as JSON</label>
                    <button class="wcp-btn-primary" id="wcp-export-btn">📥 Export Carousels</button>
                </div>
                <div>
                    <label style="display:block;font-size:12px;font-weight:600;color:var(--wcp-muted);margin-bottom:6px;">Import carousels from JSON file</label>
                    <form id="wcp-import-form" style="display:flex;gap:8px;align-items:center;">
                        <input type="file" id="wcp-import-file" accept=".json" style="font-size:13px;">
                        <button class="wcp-btn-primary" id="wcp-import-btn">📤 Import</button>
                    </form>
                </div>
            </div>
            <div style="padding:0 24px 20px;"><span class="wcp-save-msg" id="wcp-import-msg"></span></div>
        </div>

        <!-- Card style showcase -->
        <div class="wcp-panel">
            <div class="wcp-panel__header"><h2>Card Styles</h2></div>
            <div class="wcp-style-grid">
                <?php foreach ($card_styles as $key => $style): ?>
                <div class="wcp-style-card">
                    <div class="wcp-style-card__icon"><?= $style['icon'] ?></div>
                    <h4><?= esc_html($style['label']) ?></h4>
                    <p><?= esc_html($style['desc']) ?></p>
                    <code>[wcp_carousel style="<?= esc_attr($key) ?>"]</code>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

    <?php elseif ($active_tab === 'create'): ?>

        <div class="wcp-create-wrap">
            <div class="wcp-panel wcp-panel--form">
                <div class="wcp-panel__header">
                    <h2 id="wcp-form-title">Create New Carousel</h2>
                </div>
                <input type="hidden" id="wcp-carousel-id" value="">

                <div class="wcp-form-section">
                    <h3 class="wcp-form-section__title"><span class="wcp-step">1</span> Name &amp; Style</h3>
                    <div class="wcp-field-row">
                        <div class="wcp-field">
                            <label>Carousel Name</label>
                            <input type="text" id="wcp-f-title" placeholder="e.g. Homepage Featured Products" class="wcp-input">
                        </div>
                    </div>
                    <div class="wcp-field-row">
                        <div class="wcp-field wcp-field--full">
                            <label>Card Style</label>
                            <div class="wcp-style-picker" id="wcp-style-picker">
                                <?php foreach ($card_styles as $key => $style): ?>
                                <label class="wcp-style-option">
                                    <input type="radio" name="wcp_card_style" value="<?= esc_attr($key) ?>" <?= $key === 'classic' ? 'checked' : '' ?>>
                                    <div class="wcp-style-option__box">
                                        <div class="wcp-style-option__icon"><?= $style['icon'] ?></div>
                                        <div class="wcp-style-option__name"><?= esc_html($style['label']) ?></div>
                                    </div>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="wcp-form-section">
                    <h3 class="wcp-form-section__title"><span class="wcp-step">2</span> Products</h3>
                    <div class="wcp-field-row">
                        <div class="wcp-field">
                            <label>Show Products</label>
                            <select id="wcp-f-query-type" class="wcp-select">
                                <option value="recent">Recent</option>
                                <option value="featured">Featured</option>
                                <option value="sale">On Sale</option>
                                <option value="best_selling">Best Selling</option>
                                <option value="top_rated">Top Rated</option>
                            </select>
                        </div>
                        <div class="wcp-field">
                            <label>Number of Products</label>
                            <input type="number" id="wcp-f-count" value="8" min="1" max="50" class="wcp-input">
                        </div>
                    </div>
                    <div class="wcp-field-row">
                        <div class="wcp-field">
                            <label>Category Slug(s) <em>(optional)</em></label>
                            <input type="text" id="wcp-f-category" placeholder="e.g. clothing, accessories" class="wcp-input">
                        </div>
                        <div class="wcp-field">
                            <label>Order By</label>
                            <select id="wcp-f-orderby" class="wcp-select">
                                <option value="date">Date</option>
                                <option value="price">Price</option>
                                <option value="popularity">Popularity</option>
                                <option value="rating">Rating</option>
                                <option value="rand">Random</option>
                            </select>
                        </div>
                        <div class="wcp-field">
                            <label>Order</label>
                            <select id="wcp-f-order" class="wcp-select">
                                <option value="DESC">Descending</option>
                                <option value="ASC">Ascending</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="wcp-form-section">
                    <h3 class="wcp-form-section__title"><span class="wcp-step">3</span> Carousel Options</h3>
                    <div class="wcp-field-row">
                        <div class="wcp-field">
                            <label>Items per Row (Desktop)</label>
                            <input type="number" id="wcp-f-per-row" value="4" min="1" max="6" class="wcp-input">
                        </div>
                        <div class="wcp-field">
                            <label>Autoplay Speed (ms)</label>
                            <input type="number" id="wcp-f-speed" value="3000" min="500" max="10000" step="500" class="wcp-input">
                        </div>
                    </div>
                    <div class="wcp-toggle-row">
                        <label class="wcp-toggle"><input type="checkbox" id="wcp-f-autoplay" checked><span class="wcp-toggle__slider"></span>Autoplay</label>
                        <label class="wcp-toggle"><input type="checkbox" id="wcp-f-loop" checked><span class="wcp-toggle__slider"></span>Loop</label>
                        <label class="wcp-toggle"><input type="checkbox" id="wcp-f-arrows" checked><span class="wcp-toggle__slider"></span>Navigation Arrows</label>
                        <label class="wcp-toggle"><input type="checkbox" id="wcp-f-dots" checked><span class="wcp-toggle__slider"></span>Dots</label>
                    </div>
                </div>

                <div class="wcp-form-actions">
                    <button class="wcp-btn-primary" id="wcp-save-carousel">Save Carousel</button>
                    <button class="wcp-btn-secondary" id="wcp-reset-form">Reset</button>
                    <span class="wcp-save-msg" id="wcp-save-msg"></span>
                </div>
            </div>

            <div class="wcp-panel wcp-panel--shortcode-out" id="wcp-shortcode-result" style="display:none;">
                <div class="wcp-panel__header"><h2>🎉 Your Shortcode</h2></div>
                <p style="padding:0 24px;">Copy and paste this shortcode anywhere in your site:</p>
                <div style="padding:0 24px 20px;">
                    <div class="wcp-shortcode-box">
                        <code id="wcp-generated-shortcode"></code>
                        <button class="wcp-copy-btn" data-target="wcp-generated-shortcode">Copy</button>
                    </div>
                </div>
                <p class="wcp-hint">Use it in the Gutenberg editor, page builders, or widgets.</p>
            </div>
        </div>

    <?php elseif ($active_tab === 'settings'): ?>

        <div class="wcp-panel">
            <div class="wcp-panel__header"><h2>Default Settings</h2><p>These are used when no shortcode attributes are specified.</p></div>

            <div class="wcp-form-section">
                <h3 class="wcp-form-section__title"><span class="wcp-step">1</span> Product Query</h3>
                <div class="wcp-field-row">
                    <div class="wcp-field">
                        <label>Default Card Style</label>
                        <select name="card_style" class="wcp-select wcp-setting">
                            <?php foreach ($card_styles as $key => $info): ?>
                            <option value="<?= esc_attr($key) ?>" <?= selected($settings['card_style'] ?? 'classic', $key, false) ?>><?= esc_html($info['label']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="wcp-field">
                        <label>Products to Show</label>
                        <select name="products_to_show" class="wcp-select wcp-setting">
                            <option value="recent"       <?= selected($settings['products_to_show'] ?? 'recent', 'recent', false) ?>>Recent</option>
                            <option value="featured"     <?= selected($settings['products_to_show'] ?? '', 'featured', false) ?>>Featured</option>
                            <option value="sale"         <?= selected($settings['products_to_show'] ?? '', 'sale', false) ?>>On Sale</option>
                            <option value="best_selling" <?= selected($settings['products_to_show'] ?? '', 'best_selling', false) ?>>Best Selling</option>
                            <option value="top_rated"    <?= selected($settings['products_to_show'] ?? '', 'top_rated', false) ?>>Top Rated</option>
                        </select>
                    </div>
                    <div class="wcp-field">
                        <label>Products Count</label>
                        <input type="number" name="products_count" value="<?= esc_attr($settings['products_count'] ?? 8) ?>" min="1" max="50" class="wcp-input wcp-setting">
                    </div>
                </div>
                <div class="wcp-field-row">
                    <div class="wcp-field">
                        <label>Default Category Slug</label>
                        <input type="text" name="category" value="<?= esc_attr($settings['category'] ?? '') ?>" placeholder="Leave blank for all" class="wcp-input wcp-setting">
                    </div>
                    <div class="wcp-field">
                        <label>Order By</label>
                        <select name="orderby" class="wcp-select wcp-setting">
                            <option value="date"       <?= selected($settings['orderby'] ?? 'date', 'date', false) ?>>Date</option>
                            <option value="price"      <?= selected($settings['orderby'] ?? '', 'price', false) ?>>Price</option>
                            <option value="popularity" <?= selected($settings['orderby'] ?? '', 'popularity', false) ?>>Popularity</option>
                            <option value="rating"     <?= selected($settings['orderby'] ?? '', 'rating', false) ?>>Rating</option>
                            <option value="rand"       <?= selected($settings['orderby'] ?? '', 'rand', false) ?>>Random</option>
                        </select>
                    </div>
                    <div class="wcp-field">
                        <label>Order</label>
                        <select name="order" class="wcp-select wcp-setting">
                            <option value="DESC" <?= selected($settings['order'] ?? 'DESC', 'DESC', false) ?>>Descending</option>
                            <option value="ASC"  <?= selected($settings['order'] ?? '', 'ASC', false) ?>>Ascending</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="wcp-form-section">
                <h3 class="wcp-form-section__title"><span class="wcp-step">2</span> Responsive Layout</h3>
                <div class="wcp-field-row">
                    <div class="wcp-field">
                        <label>🖥 Desktop (items/row)</label>
                        <input type="number" name="items_desktop" value="<?= esc_attr($settings['items_desktop'] ?? 4) ?>" min="1" max="6" class="wcp-input wcp-setting">
                    </div>
                    <div class="wcp-field">
                        <label>📱 Tablet (items/row)</label>
                        <input type="number" name="items_tablet" value="<?= esc_attr($settings['items_tablet'] ?? 2) ?>" min="1" max="4" class="wcp-input wcp-setting">
                    </div>
                    <div class="wcp-field">
                        <label>📲 Mobile (items/row)</label>
                        <input type="number" name="items_mobile" value="<?= esc_attr($settings['items_mobile'] ?? 1) ?>" min="1" max="2" class="wcp-input wcp-setting">
                    </div>
                </div>
            </div>

            <div class="wcp-form-section">
                <h3 class="wcp-form-section__title"><span class="wcp-step">3</span> Carousel Behaviour</h3>
                <div class="wcp-field-row">
                    <div class="wcp-field">
                        <label>Autoplay Speed (ms)</label>
                        <input type="number" name="autoplay_speed" value="<?= esc_attr($settings['autoplay_speed'] ?? 3000) ?>" min="500" max="10000" step="500" class="wcp-input wcp-setting">
                    </div>
                    <div class="wcp-field">
                        <label>Transition Speed (ms)</label>
                        <input type="number" name="transition_speed" value="<?= esc_attr($settings['transition_speed'] ?? 600) ?>" min="100" max="2000" step="100" class="wcp-input wcp-setting">
                    </div>
                </div>
                <div class="wcp-toggle-row">
                    <label class="wcp-toggle"><input type="checkbox" name="autoplay"   class="wcp-setting" <?= !empty($settings['autoplay'])   ? 'checked' : '' ?>><span class="wcp-toggle__slider"></span>Autoplay</label>
                    <label class="wcp-toggle"><input type="checkbox" name="loop"       class="wcp-setting" <?= !empty($settings['loop'])       ? 'checked' : '' ?>><span class="wcp-toggle__slider"></span>Loop</label>
                    <label class="wcp-toggle"><input type="checkbox" name="nav_arrows" class="wcp-setting" <?= !empty($settings['nav_arrows']) ? 'checked' : '' ?>><span class="wcp-toggle__slider"></span>Navigation Arrows</label>
                    <label class="wcp-toggle"><input type="checkbox" name="dots"       class="wcp-setting" <?= !empty($settings['dots'])       ? 'checked' : '' ?>><span class="wcp-toggle__slider"></span>Pagination Dots</label>
                    <label class="wcp-toggle"><input type="checkbox" name="show_rating" class="wcp-setting" <?= !empty($settings['show_rating']) ? 'checked' : '' ?>><span class="wcp-toggle__slider"></span>Show Rating</label>
                    <label class="wcp-toggle"><input type="checkbox" name="show_badge"  class="wcp-setting" <?= !empty($settings['show_badge']) ? 'checked' : '' ?>><span class="wcp-toggle__slider"></span>Show Sale Badge</label>
                </div>
            </div>

            <!-- ── PREMIUM FEATURES SECTION ────────────────────────────── -->
            <div class="wcp-form-section" style="border-left:3px solid var(--wcp-brand);">
                <h3 class="wcp-form-section__title"><span class="wcp-step" style="background:var(--wcp-green);">✦</span> Premium Features</h3>

                <div class="wcp-toggle-row">
                    <label class="wcp-toggle"><input type="checkbox" name="show_wishlist" class="wcp-setting" <?= !empty($settings['show_wishlist']) ? 'checked' : '' ?>><span class="wcp-toggle__slider"></span>Show Wishlist Button</label>
                    <label class="wcp-toggle"><input type="checkbox" name="show_compare" class="wcp-setting" <?= !empty($settings['show_compare']) ? 'checked' : '' ?>><span class="wcp-toggle__slider"></span>Show Compare Button</label>
                    <label class="wcp-toggle"><input type="checkbox" name="show_filter_bar" class="wcp-setting" <?= !empty($settings['show_filter_bar']) ? 'checked' : '' ?>><span class="wcp-toggle__slider"></span>Show Filter Bar</label>
                    <label class="wcp-toggle"><input type="checkbox" name="show_countdown" class="wcp-setting" <?= !empty($settings['show_countdown']) ? 'checked' : '' ?>><span class="wcp-toggle__slider"></span>Show Countdown Timer</label>
                    <label class="wcp-toggle"><input type="checkbox" name="show_quick_view" class="wcp-setting" <?= !empty($settings['show_quick_view']) ? 'checked' : '' ?>><span class="wcp-toggle__slider"></span>Show Quick View</label>
                </div>

                <div class="wcp-field-row" style="margin-top:16px;">
                    <div class="wcp-field">
                        <label>Hover Effect</label>
                        <select name="hover_effect" class="wcp-select wcp-setting">
                            <?php foreach ($hover_effects as $val => $label): ?>
                            <option value="<?= esc_attr($val) ?>" <?= selected($settings['hover_effect'] ?? 'none', $val, false) ?>><?= esc_html($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="wcp-field-row">
                    <div class="wcp-field">
                        <label>Google Font <em>(optional)</em></label>
                        <input type="text" name="google_font" value="<?= esc_attr($settings['google_font'] ?? '') ?>" placeholder="e.g. Inter, Roboto, Open Sans" class="wcp-input wcp-setting">
                        <p style="font-size:11px;color:var(--wcp-muted);margin:4px 0 0;">Enter the font name exactly as shown on Google Fonts.</p>
                    </div>
                    <div class="wcp-field">
                        <label>Font Weight</label>
                        <select name="font_weight" class="wcp-select wcp-setting">
                            <?php foreach ([300, 400, 500, 600, 700, 800] as $w): ?>
                            <option value="<?= $w ?>" <?= selected($settings['font_weight'] ?? 400, $w, false) ?>><?= $w ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="wcp-form-actions">
                <button class="wcp-btn-primary" id="wcp-save-settings">Save Settings</button>
                <span class="wcp-save-msg" id="wcp-settings-msg"></span>
            </div>
        </div>

    <?php elseif ($active_tab === 'colors'): ?>

        <div class="wcp-panel">
            <div class="wcp-panel__header"><h2>Color Customization</h2><p>All colors cascade automatically to your carousel via CSS variables.</p></div>

            <?php
            $groups   = array_unique(array_column($color_fields, 'group'));
            $grouped  = [];
            foreach ($color_fields as $key => $field) {
                $grouped[$field['group']][$key] = $field;
            }
            foreach ($grouped as $group_name => $fields):
            ?>
            <div class="wcp-form-section">
                <h3 class="wcp-form-section__title"><?= esc_html($group_name) ?></h3>
                <div class="wcp-color-grid">
                    <?php foreach ($fields as $key => $field):
                        $val = $colors[$key] ?? $color_defaults[$key] ?? '#000000';
                    ?>
                    <div class="wcp-color-item">
                        <label><?= esc_html($field['label']) ?></label>
                        <div class="wcp-color-input-wrap">
                            <input type="text" class="wcp-color-picker wcp-color" name="<?= esc_attr($key) ?>" value="<?= esc_attr($val) ?>">
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>

            <div class="wcp-form-actions">
                <button class="wcp-btn-primary" id="wcp-save-colors">Save Colors</button>
                <button class="wcp-btn-secondary" id="wcp-reset-colors">Reset to Defaults</button>
                <span class="wcp-save-msg" id="wcp-colors-msg"></span>
            </div>
        </div>

    <?php elseif ($active_tab === 'shortcodes'): ?>

        <!-- Generator -->
        <div class="wcp-panel">
            <div class="wcp-panel__header"><h2>Shortcode Generator</h2></div>
            <div class="wcp-shortcode-gen">
                <div class="wcp-field-row">
                    <div class="wcp-field">
                        <label>Style</label>
                        <select id="sg-style" class="wcp-select">
                            <?php foreach ($card_styles as $k => $s): ?><option value="<?= $k ?>"><?= esc_html($s['label']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="wcp-field">
                        <label>Count</label>
                        <input type="number" id="sg-count" value="8" min="1" max="50" class="wcp-input">
                    </div>
                    <div class="wcp-field">
                        <label>Category</label>
                        <input type="text" id="sg-category" placeholder="slug" class="wcp-input">
                    </div>
                    <div class="wcp-field">
                        <label>Type</label>
                        <select id="sg-type" class="wcp-select">
                            <option value="recent">Recent</option>
                            <option value="featured">Featured</option>
                            <option value="sale">On Sale</option>
                            <option value="best_selling">Best Selling</option>
                            <option value="top_rated">Top Rated</option>
                        </select>
                    </div>
                    <div class="wcp-field">
                        <label>Per Row</label>
                        <input type="number" id="sg-per-row" value="4" min="1" max="6" class="wcp-input">
                    </div>
                </div>
                <div class="wcp-toggle-row">
                    <label class="wcp-toggle"><input type="checkbox" id="sg-autoplay" checked><span class="wcp-toggle__slider"></span>Autoplay</label>
                    <label class="wcp-toggle"><input type="checkbox" id="sg-loop" checked><span class="wcp-toggle__slider"></span>Loop</label>
                    <label class="wcp-toggle"><input type="checkbox" id="sg-arrows" checked><span class="wcp-toggle__slider"></span>Arrows</label>
                    <label class="wcp-toggle"><input type="checkbox" id="sg-dots" checked><span class="wcp-toggle__slider"></span>Dots</label>
                    <label class="wcp-toggle"><input type="checkbox" id="sg-wishlist"><span class="wcp-toggle__slider"></span>Wishlist</label>
                    <label class="wcp-toggle"><input type="checkbox" id="sg-compare"><span class="wcp-toggle__slider"></span>Compare</label>
                    <label class="wcp-toggle"><input type="checkbox" id="sg-filters"><span class="wcp-toggle__slider"></span>Filters</label>
                    <label class="wcp-toggle"><input type="checkbox" id="sg-countdown"><span class="wcp-toggle__slider"></span>Countdown</label>
                </div>
                <div class="wcp-shortcode-preview">
                    <div class="wcp-shortcode-box">
                        <code id="sg-output"></code>
                        <button class="wcp-copy-btn" data-target="sg-output">Copy</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reference -->
        <div class="wcp-panel">
            <div class="wcp-panel__header"><h2>Shortcode Reference</h2></div>
            <div class="wcp-sc-table-wrap">
                <table class="wcp-sc-table">
                    <thead><tr><th>Attribute</th><th>Values</th><th>Default</th><th>Description</th></tr></thead>
                    <tbody>
                        <tr><td><code>id</code></td><td>number</td><td>—</td><td>Load a saved carousel by ID</td></tr>
                        <tr><td><code>style</code></td><td>classic, modern, minimal, gradient, polaroid, flip</td><td>classic</td><td>Card visual style</td></tr>
                        <tr><td><code>count</code></td><td>1–50</td><td>8</td><td>Number of products to display</td></tr>
                        <tr><td><code>type</code></td><td>recent, featured, sale, best_selling, top_rated</td><td>recent</td><td>Product query type</td></tr>
                        <tr><td><code>category</code></td><td>slug, slug2</td><td>—</td><td>Filter by category slug(s)</td></tr>
                        <tr><td><code>orderby</code></td><td>date, price, popularity, rating, rand</td><td>date</td><td>Sort field</td></tr>
                        <tr><td><code>order</code></td><td>ASC, DESC</td><td>DESC</td><td>Sort direction</td></tr>
                        <tr><td><code>per_row</code></td><td>1–6</td><td>4</td><td>Products per row (desktop)</td></tr>
                        <tr><td><code>autoplay</code></td><td>0, 1</td><td>1</td><td>Enable autoplay</td></tr>
                        <tr><td><code>speed</code></td><td>ms</td><td>3000</td><td>Autoplay interval in milliseconds</td></tr>
                        <tr><td><code>loop</code></td><td>0, 1</td><td>1</td><td>Enable infinite loop</td></tr>
                        <tr><td><code>arrows</code></td><td>0, 1</td><td>1</td><td>Show prev/next arrows</td></tr>
                        <tr><td><code>dots</code></td><td>0, 1</td><td>1</td><td>Show pagination dots</td></tr>
                        <tr><td><code>rating</code></td><td>0, 1</td><td>1</td><td>Show product rating stars</td></tr>
                        <tr><td><code>badge</code></td><td>0, 1</td><td>1</td><td>Show sale/featured badge</td></tr>
                        <tr><td><code>wishlist</code></td><td>0, 1</td><td>0</td><td>Show wishlist button</td></tr>
                        <tr><td><code>compare</code></td><td>0, 1</td><td>0</td><td>Show compare button</td></tr>
                        <tr><td><code>filters</code></td><td>0, 1</td><td>0</td><td>Show category/price/sort filter bar</td></tr>
                        <tr><td><code>countdown</code></td><td>0, 1</td><td>0</td><td>Show sale countdown timer</td></tr>
                        <tr><td><code>quickview</code></td><td>0, 1</td><td>1</td><td>Show quick view button</td></tr>
                        <tr><td><code>hover</code></td><td>none, lift, zoom, glow, border, blur, shine</td><td>none</td><td>Card hover effect preset</td></tr>
                        <tr><td><code>font</code></td><td>Google Font name</td><td>—</td><td>Set carousel font family</td></tr>
                        <tr><td><code>font_weight</code></td><td>300, 400, 500, 600, 700, 800</td><td>400</td><td>Font weight</td></tr>
                    </tbody>
                </table>
            </div>

            <h3 style="margin-top:24px;padding:0 24px;">Example Shortcodes</h3>
            <div class="wcp-examples">
                <?php $examples = [
                    '[wcp_carousel]' => 'Basic carousel with default settings',
                    '[wcp_carousel style="modern" count="6"]' => 'Modern dark style, 6 products',
                    '[wcp_carousel type="sale" style="gradient" autoplay="0"]' => 'Sale products, gradient style, no autoplay',
                    '[wcp_carousel category="clothing" per_row="3" style="flip"]' => 'Clothing category, 3 per row, flip cards',
                    '[wcp_carousel wishlist="1" compare="1" filters="1"]' => 'Premium: wishlist, compare & filter bar',
                    '[wcp_carousel countdown="1" hover="glow" font="Inter"]' => 'Premium: countdown, glow hover, Inter font',
                    '[wcp_carousel type="sale" countdown="1" quickview="1"]' => 'Premium: sale products with countdown + quick view',
                    '[wcp_carousel id="42"]' => 'Load saved carousel with ID 42',
                ]; ?>
                <?php foreach ($examples as $code => $desc): ?>
                <div class="wcp-example-item">
                    <div class="wcp-shortcode-box">
                        <code class="wcp-example-code"><?= esc_html($code) ?></code>
                        <button class="wcp-copy-btn" onclick="navigator.clipboard.writeText(<?= htmlspecialchars(json_encode($code)) ?>)">Copy</button>
                    </div>
                    <p class="wcp-example-desc"><?= esc_html($desc) ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

    <?php endif; ?>
    </div><!-- .wcp-admin-body -->

    <!-- ── Footer ────────────────────────────────────────────────── -->
    <footer class="wcp-admin-footer">
        <span>WooCarousel Pro v<?= WCP_VERSION ?> — Premium Features: Quick View, Wishlist, Compare, Filters, Countdown, Google Fonts + more.</span>
        <div class="wcp-footer-links">
            <a href="https://woocarouselpro.com/docs" target="_blank">Documentation</a>
            <a href="https://woocarouselpro.com/support" target="_blank">Support</a>
        </div>
    </footer>
</div><!-- .wcp-admin-wrap -->
