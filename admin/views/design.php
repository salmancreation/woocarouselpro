<?php
defined( 'ABSPATH' ) || exit;
if ( ! current_user_can( 'manage_options' ) ) return;

$design = (array) get_option( 'wcp_design', [] );
$colors = (array) get_option( 'wcp_colors', [] );

$d = array_merge( [
    'card_radius'      => 12,
    'img_height'       => 220,
    'card_gap'         => 20,
    'title_size'       => 15,
    'title_weight'     => 700,
    'price_size'       => 15,
    'btn_style'        => 'solid',
    'btn_radius'       => 8,
    'btn_size'         => 13,
    'carousel_effect'  => 'slide',
    'entrance_anim'    => 'none',
    'anim_duration'    => 600,
    'card_layout'      => 'standard',
    'direction'        => 'horizontal',
    'custom_css'       => '',
], $design );

$color_defaults = [
    'primary' => '#7B2FBE', 'secondary' => '#FF6B6B', 'accent' => '#06D6A0',
    'card_bg' => '#FFFFFF', 'card_border' => '#E8E8E8', 'card_text' => '#1A1A2E',
    'card_subtext' => '#6B7280', 'price_color' => '#7B2FBE', 'sale_color' => '#FF6B6B',
    'btn_bg' => '#7B2FBE', 'btn_text' => '#FFFFFF', 'btn_hover_bg' => '#5A1F9A',
    'badge_bg' => '#FF6B6B', 'badge_text' => '#FFFFFF',
    'arrow_bg' => '#7B2FBE', 'arrow_color' => '#FFFFFF', 'dot_color' => '#7B2FBE',
];
$c = array_merge( $color_defaults, $colors );

$schemas = WCP_Renderer::get_schemas();

$card_styles = [
    'classic'  => [ 'icon' => '🃏', 'label' => 'Classic'     ],
    'modern'   => [ 'icon' => '🌑', 'label' => 'Modern Dark' ],
    'minimal'  => [ 'icon' => '✦',  'label' => 'Minimal'     ],
    'gradient' => [ 'icon' => '🌈', 'label' => 'Gradient'    ],
    'polaroid' => [ 'icon' => '📷', 'label' => 'Polaroid'    ],
    'flip'     => [ 'icon' => '🔄', 'label' => 'Flip Card'   ],
];

$font_weights = [ 400 => 'Regular', 500 => 'Medium', 600 => 'SemiBold', 700 => 'Bold', 800 => 'ExtraBold' ];
$effects      = [ 'slide' => 'Slide', 'fade' => 'Fade', 'coverflow' => 'Coverflow', 'cards' => 'Cards', 'flip' => 'Flip', 'cube' => 'Cube' ];
$anims        = [ 'none' => 'None', 'fade-up' => 'Fade Up', 'zoom-in' => 'Zoom In', 'slide-right' => 'Slide Right', 'bounce' => 'Bounce' ];
?>
<div class="wcp-design-page">

    <!-- ── Controls Sidebar ─────────────────────────────────────────────── -->
    <aside class="wcp-design-sidebar">
        <div class="wcp-design-sidebar__inner">

            <!-- Color Schemas -->
            <div class="wcp-ds-section" id="ds-section-schemas">
                <div class="wcp-ds-section__head" data-toggle="ds-section-schemas">
                    <span class="wcp-ds-section__icon">🎨</span>
                    <h3><?php esc_html_e( 'Color Schemas', 'woo-carousel-pro' ); ?></h3>
                    <span class="wcp-ds-chevron">▾</span>
                </div>
                <div class="wcp-ds-section__body">
                    <p class="wcp-ds-hint"><?php esc_html_e( 'Click a preset to apply instantly. Fine-tune colours below.', 'woo-carousel-pro' ); ?></p>
                    <div class="wcp-schema-grid" id="wcp-schema-grid">
                        <?php foreach ( $schemas as $slug => $schema ) : ?>
                        <button class="wcp-schema-swatch" type="button"
                                data-schema="<?php echo esc_attr( $slug ); ?>"
                                data-colors="<?php echo esc_attr( wp_json_encode( $schema['colors'] ) ); ?>"
                                title="<?php echo esc_attr( $schema['name'] ); ?>">
                            <span class="wcp-schema-swatch__dot" style="background:<?php echo esc_attr( $schema['swatch'] ); ?>"></span>
                            <span class="wcp-schema-swatch__name"><?php echo esc_html( $schema['name'] ); ?></span>
                        </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Card Colours -->
            <div class="wcp-ds-section" id="ds-section-colors">
                <div class="wcp-ds-section__head" data-toggle="ds-section-colors">
                    <span class="wcp-ds-section__icon">🖌</span>
                    <h3><?php esc_html_e( 'Colours', 'woo-carousel-pro' ); ?></h3>
                    <span class="wcp-ds-chevron">▾</span>
                </div>
                <div class="wcp-ds-section__body">
                    <?php
                    $color_groups = [
                        __( 'Brand',      'woo-carousel-pro' ) => [ 'primary', 'secondary', 'accent' ],
                        __( 'Card',       'woo-carousel-pro' ) => [ 'card_bg', 'card_border', 'card_text', 'card_subtext' ],
                        __( 'Typography', 'woo-carousel-pro' ) => [ 'price_color', 'sale_color' ],
                        __( 'Button',     'woo-carousel-pro' ) => [ 'btn_bg', 'btn_text', 'btn_hover_bg' ],
                        __( 'Badge',      'woo-carousel-pro' ) => [ 'badge_bg', 'badge_text' ],
                        __( 'Navigation', 'woo-carousel-pro' ) => [ 'arrow_bg', 'arrow_color', 'dot_color' ],
                    ];
                    $color_labels = [
                        'primary' => __( 'Primary', 'woo-carousel-pro' ),       'secondary' => __( 'Secondary', 'woo-carousel-pro' ),
                        'accent' => __( 'Accent', 'woo-carousel-pro' ),          'card_bg' => __( 'Background', 'woo-carousel-pro' ),
                        'card_border' => __( 'Border', 'woo-carousel-pro' ),     'card_text' => __( 'Text', 'woo-carousel-pro' ),
                        'card_subtext' => __( 'Subtext', 'woo-carousel-pro' ),   'price_color' => __( 'Price', 'woo-carousel-pro' ),
                        'sale_color' => __( 'Sale Price', 'woo-carousel-pro' ),  'btn_bg' => __( 'Background', 'woo-carousel-pro' ),
                        'btn_text' => __( 'Text', 'woo-carousel-pro' ),          'btn_hover_bg' => __( 'Hover BG', 'woo-carousel-pro' ),
                        'badge_bg' => __( 'Background', 'woo-carousel-pro' ),    'badge_text' => __( 'Text', 'woo-carousel-pro' ),
                        'arrow_bg' => __( 'Arrow BG', 'woo-carousel-pro' ),      'arrow_color' => __( 'Arrow Icon', 'woo-carousel-pro' ),
                        'dot_color' => __( 'Dot', 'woo-carousel-pro' ),
                    ];
                    foreach ( $color_groups as $group => $keys ) : ?>
                    <div class="wcp-ds-color-group">
                        <p class="wcp-ds-color-group__label"><?php echo esc_html( $group ); ?></p>
                        <div class="wcp-ds-color-row">
                            <?php foreach ( $keys as $key ) : $val = $c[ $key ] ?? '#000000'; ?>
                            <div class="wcp-ds-color-item">
                                <input type="text" class="wcp-ds-color wcp-preview-ctrl"
                                       name="color_<?php echo esc_attr( $key ); ?>"
                                       id="dc-<?php echo esc_attr( str_replace( '_', '-', $key ) ); ?>"
                                       value="<?php echo esc_attr( $val ); ?>"
                                       data-var="--wcp-<?php echo esc_attr( str_replace( '_', '-', $key ) ); ?>">
                                <label for="dc-<?php echo esc_attr( str_replace( '_', '-', $key ) ); ?>">
                                    <?php echo esc_html( $color_labels[ $key ] ?? $key ); ?>
                                </label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Card Dimensions -->
            <div class="wcp-ds-section" id="ds-section-dims">
                <div class="wcp-ds-section__head" data-toggle="ds-section-dims">
                    <span class="wcp-ds-section__icon">📐</span>
                    <h3><?php esc_html_e( 'Card Dimensions', 'woo-carousel-pro' ); ?></h3>
                    <span class="wcp-ds-chevron">▾</span>
                </div>
                <div class="wcp-ds-section__body">
                    <?php
                    $sliders = [
                        [ 'id' => 'card-radius',    'name' => 'card_radius',   'label' => __( 'Border Radius', 'woo-carousel-pro' ), 'min' => 0,  'max' => 40,  'step' => 1,  'unit' => 'px', 'var' => '--wcp-card-radius',  'val' => $d['card_radius'] ],
                        [ 'id' => 'img-height',     'name' => 'img_height',    'label' => __( 'Image Height',  'woo-carousel-pro' ), 'min' => 120,'max' => 400, 'step' => 5,  'unit' => 'px', 'var' => '--wcp-img-height',   'val' => $d['img_height']  ],
                        [ 'id' => 'card-gap',       'name' => 'card_gap',      'label' => __( 'Card Gap',      'woo-carousel-pro' ), 'min' => 0,  'max' => 48,  'step' => 2,  'unit' => 'px', 'var' => '--wcp-card-gap',     'val' => $d['card_gap']    ],
                    ];
                    foreach ( $sliders as $s ) : ?>
                    <div class="wcp-ds-slider">
                        <div class="wcp-ds-slider__head">
                            <label for="ds-<?php echo esc_attr( $s['id'] ); ?>"><?php echo esc_html( $s['label'] ); ?></label>
                            <span class="wcp-ds-slider__val" id="ds-<?php echo esc_attr( $s['id'] ); ?>-val"><?php echo absint( $s['val'] ); ?></span>
                            <span class="wcp-ds-slider__unit"><?php echo esc_html( $s['unit'] ); ?></span>
                        </div>
                        <input type="range" class="wcp-ds-range wcp-preview-ctrl"
                               id="ds-<?php echo esc_attr( $s['id'] ); ?>"
                               name="<?php echo esc_attr( $s['name'] ); ?>"
                               min="<?php echo absint( $s['min'] ); ?>"
                               max="<?php echo absint( $s['max'] ); ?>"
                               step="<?php echo absint( $s['step'] ); ?>"
                               value="<?php echo absint( $s['val'] ); ?>"
                               data-var="<?php echo esc_attr( $s['var'] ); ?>"
                               data-unit="<?php echo esc_attr( $s['unit'] ); ?>"
                               data-valel="ds-<?php echo esc_attr( $s['id'] ); ?>-val">
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Typography -->
            <div class="wcp-ds-section" id="ds-section-typo">
                <div class="wcp-ds-section__head" data-toggle="ds-section-typo">
                    <span class="wcp-ds-section__icon">Aa</span>
                    <h3><?php esc_html_e( 'Typography', 'woo-carousel-pro' ); ?></h3>
                    <span class="wcp-ds-chevron">▾</span>
                </div>
                <div class="wcp-ds-section__body">
                    <?php
                    $typo_sliders = [
                        [ 'id' => 'title-size',   'name' => 'title_size',   'label' => __( 'Title Size',   'woo-carousel-pro' ), 'min' => 10, 'max' => 28, 'step' => 1, 'unit' => 'px', 'var' => '--wcp-title-size',  'val' => $d['title_size']  ],
                        [ 'id' => 'price-size',   'name' => 'price_size',   'label' => __( 'Price Size',   'woo-carousel-pro' ), 'min' => 10, 'max' => 28, 'step' => 1, 'unit' => 'px', 'var' => '--wcp-price-size',  'val' => $d['price_size']  ],
                    ];
                    foreach ( $typo_sliders as $s ) : ?>
                    <div class="wcp-ds-slider">
                        <div class="wcp-ds-slider__head">
                            <label for="ds-<?php echo esc_attr( $s['id'] ); ?>"><?php echo esc_html( $s['label'] ); ?></label>
                            <span class="wcp-ds-slider__val" id="ds-<?php echo esc_attr( $s['id'] ); ?>-val"><?php echo absint( $s['val'] ); ?></span>
                            <span class="wcp-ds-slider__unit"><?php echo esc_html( $s['unit'] ); ?></span>
                        </div>
                        <input type="range" class="wcp-ds-range wcp-preview-ctrl"
                               id="ds-<?php echo esc_attr( $s['id'] ); ?>"
                               name="<?php echo esc_attr( $s['name'] ); ?>"
                               min="<?php echo absint( $s['min'] ); ?>"
                               max="<?php echo absint( $s['max'] ); ?>"
                               step="<?php echo absint( $s['step'] ); ?>"
                               value="<?php echo absint( $s['val'] ); ?>"
                               data-var="<?php echo esc_attr( $s['var'] ); ?>"
                               data-unit="<?php echo esc_attr( $s['unit'] ); ?>"
                               data-valel="ds-<?php echo esc_attr( $s['id'] ); ?>-val">
                    </div>
                    <?php endforeach; ?>
                    <div class="wcp-ds-field">
                        <label for="ds-title-weight"><?php esc_html_e( 'Title Font Weight', 'woo-carousel-pro' ); ?></label>
                        <select id="ds-title-weight" name="title_weight" class="wcp-ds-select wcp-preview-ctrl" data-var="--wcp-title-weight" data-unit="">
                            <?php foreach ( $font_weights as $val => $label ) : ?>
                            <option value="<?php echo absint( $val ); ?>" <?php selected( (int) $d['title_weight'], $val ); ?>><?php echo esc_html( $label ); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Button Style -->
            <div class="wcp-ds-section" id="ds-section-btn">
                <div class="wcp-ds-section__head" data-toggle="ds-section-btn">
                    <span class="wcp-ds-section__icon">🔘</span>
                    <h3><?php esc_html_e( 'Button Style', 'woo-carousel-pro' ); ?></h3>
                    <span class="wcp-ds-chevron">▾</span>
                </div>
                <div class="wcp-ds-section__body">
                    <div class="wcp-ds-field">
                        <label><?php esc_html_e( 'Preset Style', 'woo-carousel-pro' ); ?></label>
                        <div class="wcp-btn-style-picker" id="wcp-btn-style-picker">
                            <?php
                            $btn_styles = [
                                'solid'   => __( 'Solid',   'woo-carousel-pro' ),
                                'outline' => __( 'Outline', 'woo-carousel-pro' ),
                                'ghost'   => __( 'Ghost',   'woo-carousel-pro' ),
                                'pill'    => __( 'Pill',    'woo-carousel-pro' ),
                                'text'    => __( 'Text',    'woo-carousel-pro' ),
                            ];
                            foreach ( $btn_styles as $val => $label ) : ?>
                            <label class="wcp-btn-style-opt">
                                <input type="radio" name="btn_style" value="<?php echo esc_attr( $val ); ?>" class="wcp-preview-ctrl" data-type="btn-style" <?php checked( $d['btn_style'], $val ); ?>>
                                <span class="wcp-btn-preview-box wcp-btn-prev-<?php echo esc_attr( $val ); ?>"><?php echo esc_html( $label ); ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="wcp-ds-slider">
                        <div class="wcp-ds-slider__head">
                            <label for="ds-btn-radius"><?php esc_html_e( 'Border Radius', 'woo-carousel-pro' ); ?></label>
                            <span class="wcp-ds-slider__val" id="ds-btn-radius-val"><?php echo absint( $d['btn_radius'] ); ?></span>
                            <span class="wcp-ds-slider__unit">px</span>
                        </div>
                        <input type="range" class="wcp-ds-range wcp-preview-ctrl" id="ds-btn-radius" name="btn_radius"
                               min="0" max="40" step="1" value="<?php echo absint( $d['btn_radius'] ); ?>"
                               data-var="--wcp-btn-radius" data-unit="px" data-valel="ds-btn-radius-val">
                    </div>
                    <div class="wcp-ds-slider">
                        <div class="wcp-ds-slider__head">
                            <label for="ds-btn-size"><?php esc_html_e( 'Font Size', 'woo-carousel-pro' ); ?></label>
                            <span class="wcp-ds-slider__val" id="ds-btn-size-val"><?php echo absint( $d['btn_size'] ); ?></span>
                            <span class="wcp-ds-slider__unit">px</span>
                        </div>
                        <input type="range" class="wcp-ds-range wcp-preview-ctrl" id="ds-btn-size" name="btn_size"
                               min="10" max="20" step="1" value="<?php echo absint( $d['btn_size'] ); ?>"
                               data-var="--wcp-btn-size" data-unit="px" data-valel="ds-btn-size-val">
                    </div>
                </div>
            </div>

            <!-- Animations -->
            <div class="wcp-ds-section" id="ds-section-anim">
                <div class="wcp-ds-section__head" data-toggle="ds-section-anim">
                    <span class="wcp-ds-section__icon">✨</span>
                    <h3><?php esc_html_e( 'Animations', 'woo-carousel-pro' ); ?></h3>
                    <span class="wcp-ds-chevron">▾</span>
                </div>
                <div class="wcp-ds-section__body">
                    <div class="wcp-ds-field">
                        <label for="ds-carousel-effect"><?php esc_html_e( 'Carousel Transition', 'woo-carousel-pro' ); ?></label>
                        <select id="ds-carousel-effect" name="carousel_effect" class="wcp-ds-select wcp-preview-ctrl" data-type="effect">
                            <?php foreach ( $effects as $val => $label ) : ?>
                            <option value="<?php echo esc_attr( $val ); ?>" <?php selected( $d['carousel_effect'], $val ); ?>><?php echo esc_html( $label ); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="wcp-ds-field">
                        <label for="ds-entrance-anim"><?php esc_html_e( 'Card Entrance', 'woo-carousel-pro' ); ?></label>
                        <select id="ds-entrance-anim" name="entrance_anim" class="wcp-ds-select wcp-preview-ctrl" data-type="anim">
                            <?php foreach ( $anims as $val => $label ) : ?>
                            <option value="<?php echo esc_attr( $val ); ?>" <?php selected( $d['entrance_anim'], $val ); ?>><?php echo esc_html( $label ); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="wcp-ds-slider">
                        <div class="wcp-ds-slider__head">
                            <label for="ds-anim-duration"><?php esc_html_e( 'Duration', 'woo-carousel-pro' ); ?></label>
                            <span class="wcp-ds-slider__val" id="ds-anim-duration-val"><?php echo absint( $d['anim_duration'] ); ?></span>
                            <span class="wcp-ds-slider__unit">ms</span>
                        </div>
                        <input type="range" class="wcp-ds-range wcp-preview-ctrl" id="ds-anim-duration" name="anim_duration"
                               min="100" max="1200" step="50" value="<?php echo absint( $d['anim_duration'] ); ?>"
                               data-var="" data-unit="ms" data-valel="ds-anim-duration-val">
                    </div>
                </div>
            </div>

            <!-- Layout -->
            <div class="wcp-ds-section" id="ds-section-layout">
                <div class="wcp-ds-section__head" data-toggle="ds-section-layout">
                    <span class="wcp-ds-section__icon">⊞</span>
                    <h3><?php esc_html_e( 'Layout', 'woo-carousel-pro' ); ?></h3>
                    <span class="wcp-ds-chevron">▾</span>
                </div>
                <div class="wcp-ds-section__body">
                    <div class="wcp-ds-field">
                        <label><?php esc_html_e( 'Card Layout', 'woo-carousel-pro' ); ?></label>
                        <div class="wcp-layout-picker">
                            <label class="wcp-layout-opt">
                                <input type="radio" name="card_layout" value="standard" class="wcp-preview-ctrl" data-type="layout" <?php checked( $d['card_layout'], 'standard' ); ?>>
                                <span class="wcp-layout-box">
                                    <svg viewBox="0 0 48 56"><rect x="4" y="4" width="40" height="26" rx="2" fill="#ddd"/><rect x="4" y="34" width="40" height="5" rx="1" fill="#bbb"/><rect x="4" y="42" width="28" height="4" rx="1" fill="#ccc"/><rect x="4" y="49" width="18" height="4" rx="1" fill="#e8d5ff"/></svg>
                                    <span><?php esc_html_e( 'Standard', 'woo-carousel-pro' ); ?></span>
                                </span>
                            </label>
                            <label class="wcp-layout-opt">
                                <input type="radio" name="card_layout" value="horizontal" class="wcp-preview-ctrl" data-type="layout" <?php checked( $d['card_layout'], 'horizontal' ); ?>>
                                <span class="wcp-layout-box">
                                    <svg viewBox="0 0 56 36"><rect x="2" y="2" width="22" height="32" rx="2" fill="#ddd"/><rect x="28" y="4" width="24" height="5" rx="1" fill="#bbb"/><rect x="28" y="13" width="20" height="4" rx="1" fill="#ccc"/><rect x="28" y="21" width="14" height="4" rx="1" fill="#ccc"/><rect x="28" y="28" width="12" height="4" rx="1" fill="#e8d5ff"/></svg>
                                    <span><?php esc_html_e( 'Horizontal', 'woo-carousel-pro' ); ?></span>
                                </span>
                            </label>
                        </div>
                    </div>
                    <div class="wcp-ds-field">
                        <label><?php esc_html_e( 'Scroll Direction', 'woo-carousel-pro' ); ?></label>
                        <div class="wcp-direction-picker">
                            <label class="wcp-dir-opt">
                                <input type="radio" name="direction" value="horizontal" class="wcp-preview-ctrl" data-type="direction" <?php checked( $d['direction'], 'horizontal' ); ?>>
                                <span class="wcp-dir-box">
                                    <svg viewBox="0 0 32 20"><rect x="0" y="6" width="32" height="8" rx="2" fill="#e0d0f8"/><polygon points="28,2 32,10 28,18" fill="#7B2FBE"/><polygon points="4,2 0,10 4,18" fill="#7B2FBE"/></svg>
                                    <?php esc_html_e( 'Horizontal', 'woo-carousel-pro' ); ?>
                                </span>
                            </label>
                            <label class="wcp-dir-opt">
                                <input type="radio" name="direction" value="vertical" class="wcp-preview-ctrl" data-type="direction" <?php checked( $d['direction'], 'vertical' ); ?>>
                                <span class="wcp-dir-box">
                                    <svg viewBox="0 0 20 32"><rect x="6" y="0" width="8" height="32" rx="2" fill="#e0d0f8"/><polygon points="2,4 10,0 18,4" fill="#7B2FBE"/><polygon points="2,28 10,32 18,28" fill="#7B2FBE"/></svg>
                                    <?php esc_html_e( 'Vertical', 'woo-carousel-pro' ); ?>
                                </span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Custom CSS -->
            <div class="wcp-ds-section" id="ds-section-css">
                <div class="wcp-ds-section__head" data-toggle="ds-section-css">
                    <span class="wcp-ds-section__icon">{}</span>
                    <h3><?php esc_html_e( 'Custom CSS', 'woo-carousel-pro' ); ?></h3>
                    <span class="wcp-ds-chevron">▾</span>
                </div>
                <div class="wcp-ds-section__body">
                    <p class="wcp-ds-hint"><?php esc_html_e( 'Target .wcp-card, .wcp-btn, etc. Changes apply on save.', 'woo-carousel-pro' ); ?></p>
                    <textarea id="ds-custom-css" name="custom_css" class="wcp-ds-textarea" rows="10" placeholder="/* Custom CSS */
.wcp-card {
  /* your styles */
}
.wcp-btn {
  /* your button styles */
}"><?php echo esc_textarea( $d['custom_css'] ); ?></textarea>
                </div>
            </div>

        </div><!-- /.wcp-design-sidebar__inner -->

        <!-- Sticky Save Bar -->
        <div class="wcp-ds-save-bar">
            <button class="wcp-btn-primary" id="wcp-save-design"><?php esc_html_e( 'Save Design', 'woo-carousel-pro' ); ?></button>
            <button class="wcp-btn-secondary" id="wcp-reset-design"><?php esc_html_e( 'Reset All', 'woo-carousel-pro' ); ?></button>
            <span class="wcp-save-msg" id="wcp-design-msg"></span>
        </div>
    </aside>

    <!-- ── Live Preview Panel ────────────────────────────────────────────── -->
    <main class="wcp-design-preview-panel">

        <!-- Preview toolbar -->
        <div class="wcp-preview-toolbar">
            <div class="wcp-preview-toolbar__left">
                <span class="wcp-preview-label"><?php esc_html_e( 'Live Preview', 'woo-carousel-pro' ); ?></span>
                <span class="wcp-preview-hint"><?php esc_html_e( 'Changes reflect instantly', 'woo-carousel-pro' ); ?></span>
            </div>
            <div class="wcp-preview-toolbar__right">
                <!-- Style selector -->
                <div class="wcp-preview-styles" id="wcp-preview-styles">
                    <?php foreach ( $card_styles as $slug => $info ) : ?>
                    <button class="wcp-preview-style-btn <?php echo $slug === 'classic' ? 'is-active' : ''; ?>"
                            data-style="<?php echo esc_attr( $slug ); ?>"
                            title="<?php echo esc_attr( $info['label'] ); ?>">
                        <span><?php echo esc_html( $info['icon'] ); ?></span>
                        <span class="wcp-preview-style-btn__label"><?php echo esc_html( $info['label'] ); ?></span>
                    </button>
                    <?php endforeach; ?>
                </div>
                <!-- Device switcher -->
                <div class="wcp-device-switcher" id="wcp-device-switcher">
                    <button class="wcp-dev-btn is-active" data-device="desktop" title="Desktop">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
                    </button>
                    <button class="wcp-dev-btn" data-device="tablet" title="Tablet">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="2" width="16" height="20" rx="2"/><circle cx="12" cy="18" r="1" fill="currentColor"/></svg>
                    </button>
                    <button class="wcp-dev-btn" data-device="mobile" title="Mobile">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2"/><circle cx="12" cy="18" r="1" fill="currentColor"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Device frame -->
        <div class="wcp-preview-frame-wrap">
            <div class="wcp-preview-device-frame" id="wcp-preview-frame" data-device="desktop">
                <div class="wcp-preview-device-screen">
                    <div id="wcp-live-preview"
                         class="wcp-carousel-wrap wcp-style-classic">
                        <div class="wcp-preview-cards-grid" id="wcp-preview-cards">
                            <!-- Injected by design.js -->
                        </div>
                        <!-- Fake nav arrows -->
                        <div class="wcp-preview-arrows">
                            <div class="wcp-arrow wcp-arrow-prev wcp-preview-static-arrow">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
                            </div>
                            <div class="wcp-arrow wcp-arrow-next wcp-preview-static-arrow">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
                            </div>
                        </div>
                        <!-- Fake dots -->
                        <div class="wcp-dots wcp-preview-dots">
                            <span class="swiper-pagination-bullet swiper-pagination-bullet-active"></span>
                            <span class="swiper-pagination-bullet"></span>
                            <span class="swiper-pagination-bullet"></span>
                            <span class="swiper-pagination-bullet"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

</div><!-- /.wcp-design-page -->
