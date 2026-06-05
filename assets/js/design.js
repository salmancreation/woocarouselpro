/* ==========================================================================
   WooCarousel Pro — Design Tab JS
   Live preview, color schemas, sliders, AJAX save
   ========================================================================== */
(function ($) {
  'use strict';

  var nonce   = wcpAdmin.nonce;
  var ajaxUrl = wcpAdmin.ajaxUrl;

  /* ── Preview state ─────────────────────────────────────────────────────── */
  var previewStyle  = 'classic';
  var previewLayout = $('[name="card_layout"]:checked').val() || 'standard';

  /* ── Dummy product data for preview cards ──────────────────────────────── */
  var products = [
    { name: 'Wireless Headphones Pro', cat: 'Electronics',  price: '$79.99', reg: '$99.99', badge: '-20%', stars: 4 },
    { name: 'Leather Weekend Bag',     cat: 'Accessories',  price: '$129.00', reg: '',      badge: '',      stars: 5 },
    { name: 'Smart Fitness Watch',     cat: 'Wearables',    price: '$199.00', reg: '$249.00',badge:'-20%',  stars: 4 },
  ];

  /* ── Card HTML builders ────────────────────────────────────────────────── */

  function imgPh() {
    return '<div class="wcp-preview-img-ph"></div>';
  }

  function stars(n) {
    var s = '';
    for (var i = 1; i <= 5; i++) {
      s += i <= n ? '★' : '<span>☆</span>';
    }
    return '<div class="wcp-preview-stars">' + s + ' <small style="color:var(--wcp-card-subtext)">(' + (n * 7) + ')</small></div>';
  }

  function priceHtml(p, reg) {
    if (reg) {
      return '<div class="wcp-card__price"><del><span class="woocommerce-Price-amount">' + reg + '</span></del> '
           + '<ins><span class="woocommerce-Price-amount">' + p + '</span></ins></div>';
    }
    return '<div class="wcp-card__price"><span class="woocommerce-Price-amount">' + p + '</span></div>';
  }

  function badgeHtml(b) {
    return b ? '<span class="wcp-badge wcp-badge--sale">' + b + '</span>' : '';
  }

  function btnHtml() {
    return '<a class="wcp-btn add_to_cart_button" href="#">Add to Cart</a>';
  }

  /* Build a single card for a given style */
  function buildCard(product, style) {
    var n = product.name, cat = product.cat, p = product.price, reg = product.reg, badge = product.badge, n_stars = product.stars;

    switch (style) {

      case 'modern':
        return '<div class="wcp-card wcp-modern" style="height:' + getVar('--wcp-img-height', 220) + 'px">'
          + '<div class="wcp-card__img-wrap" style="height:100%;position:relative">' + imgPh() + badgeHtml(badge)
          + '<div class="wcp-card__dark-overlay">'
          + '<div class="wcp-card__cats"><a>' + cat + '</a></div>'
          + '<h3 class="wcp-card__title"><a>' + n + '</a></h3>'
          + stars(n_stars)
          + '<div class="wcp-card__footer">' + priceHtml(p, reg) + btnHtml() + '</div>'
          + '</div></div></div>';

      case 'minimal':
        return '<div class="wcp-card wcp-minimal">'
          + '<div class="wcp-card__img-wrap">' + imgPh() + '</div>'
          + '<div class="wcp-card__body">'
          + '<div class="wcp-card__cats"><a>' + cat + '</a></div>'
          + '<h3 class="wcp-card__title"><a>' + n + '</a></h3>'
          + '<div class="wcp-card__footer">' + priceHtml(p, reg) + stars(n_stars) + '</div>'
          + '</div></div>';

      case 'gradient':
        return '<div class="wcp-card wcp-gradient" style="position:relative;overflow:hidden">'
          + '<div class="wcp-card__img-wrap" style="position:relative">' + imgPh() + badgeHtml(badge)
          + '<div class="wcp-grad-overlay"></div>'
          + '<div class="wcp-card__gradient-body">'
          + '<div class="wcp-card__cats"><a>' + cat + '</a></div>'
          + '<h3 class="wcp-card__title"><a>' + n + '</a></h3>'
          + '<div class="wcp-card__footer">' + priceHtml(p, reg) + btnHtml() + '</div>'
          + '</div></div></div>';

      case 'polaroid':
        return '<div class="wcp-card wcp-polaroid">'
          + '<div class="wcp-card__img-wrap">' + imgPh() + '</div>'
          + '<div class="wcp-card__body" style="text-align:center;padding:12px 4px 4px">'
          + '<h3 class="wcp-card__title" style="font-family:cursive"><a>' + n + '</a></h3>'
          + stars(n_stars)
          + priceHtml(p, reg)
          + btnHtml()
          + '</div></div>';

      case 'flip':
        return '<div class="wcp-card wcp-flip" style="height:320px;perspective:1100px">'
          + '<div class="wcp-flip__inner">'
          + '<div class="wcp-flip__front">'
          + imgPh()
          + '<div class="wcp-flip__front-body">'
          + '<h3 class="wcp-card__title"><a>' + n + '</a></h3>'
          + priceHtml(p, reg)
          + '</div></div>'
          + '<div class="wcp-flip__back">'
          + '<div class="wcp-flip__back-body">'
          + '<div class="wcp-card__cats"><a>' + cat + '</a></div>'
          + '<h3 class="wcp-card__title"><a>' + n + '</a></h3>'
          + stars(n_stars)
          + priceHtml(p, reg)
          + btnHtml()
          + '</div></div>'
          + '</div></div>';

      default: // classic
        return '<div class="wcp-card wcp-classic">'
          + '<div class="wcp-card__img-wrap">' + imgPh() + badgeHtml(badge)
          + '<div class="wcp-card__overlay"><a class="wcp-quick-view" href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>View</a></div>'
          + '</div>'
          + '<div class="wcp-card__body">'
          + '<div class="wcp-card__cats"><a>' + cat + '</a></div>'
          + '<h3 class="wcp-card__title"><a>' + n + '</a></h3>'
          + stars(n_stars)
          + '<div class="wcp-card__footer">' + priceHtml(p, reg) + btnHtml() + '</div>'
          + '</div></div>';
    }
  }

  /* ── Render preview grid ────────────────────────────────────────────────── */
  function renderPreview() {
    var $grid   = $('#wcp-preview-cards');
    var $preview = $('#wcp-live-preview');
    var html    = '';

    products.forEach(function (p) {
      html += '<div>' + buildCard(p, previewStyle) + '</div>';
    });

    $grid.html(html);

    // Layout class
    $preview
      .removeClass('wcp-layout-standard wcp-layout-horizontal')
      .addClass('wcp-layout-' + previewLayout);

    // Card style class
    var styleClasses = 'wcp-style-classic wcp-style-modern wcp-style-minimal wcp-style-gradient wcp-style-polaroid wcp-style-flip';
    $preview.removeClass(styleClasses).addClass('wcp-style-' + previewStyle);

    // Button style class
    var btnStyle = $('[name="btn_style"]:checked').val() || 'solid';
    $preview.removeClass('wcp-btn-style-solid wcp-btn-style-outline wcp-btn-style-ghost wcp-btn-style-pill wcp-btn-style-text');
    if (btnStyle !== 'solid') $preview.addClass('wcp-btn-style-' + btnStyle);
  }

  /* ── Read a CSS var from the preview container ──────────────────────────── */
  function getVar(name, fallback) {
    var val = parseInt(getComputedStyle(document.getElementById('wcp-live-preview') || document.body).getPropertyValue(name));
    return isNaN(val) ? fallback : val;
  }

  /* ── Apply CSS variable to preview container ────────────────────────────── */
  function applyCssVar(name, value) {
    var $el = $('#wcp-live-preview');
    var current = $el.attr('style') || '';
    // Remove existing declaration
    var re = new RegExp(name.replace(/[-[\]{}()*+?.,\\^$|#\s]/g, '\\$&') + '\\s*:[^;]+;?', 'g');
    current = current.replace(re, '');
    $el.attr('style', current + name + ':' + value + ';');
  }

  /* ── Handle slider changes ──────────────────────────────────────────────── */
  $(document).on('input', '.wcp-ds-range', function () {
    var $el  = $(this);
    var val  = $el.val();
    var unit = $el.data('unit') || '';
    var varName = $el.data('var');
    var valEl   = $el.data('valel');

    // Update displayed value
    if (valEl) $('#' + valEl).text(val);

    // Apply to preview
    if (varName) {
      applyCssVar(varName, val + unit);
      // Force re-render for height changes
      if (varName === '--wcp-img-height') renderPreview();
    }
  });

  /* ── Handle select changes ──────────────────────────────────────────────── */
  $(document).on('change', '.wcp-ds-select', function () {
    var $el  = $(this);
    var type = $el.data('type');
    var varName = $el.data('var');
    var val  = $el.val();

    if (varName) applyCssVar(varName, val);

    if (type === 'btn-style' || type === 'layout' || type === 'direction' || type === 'effect' || type === 'anim') {
      if (type === 'layout') { previewLayout = val; renderPreview(); }
    }
  });

  /* ── Handle radio changes (btn style, layout, direction) ─────────────────── */
  $(document).on('change', '[name="btn_style"]', function () {
    renderPreview();
  });

  $(document).on('change', '[name="card_layout"]', function () {
    previewLayout = $(this).val();
    renderPreview();
  });

  /* ── Font weight select ─────────────────────────────────────────────────── */
  $(document).on('change', '[name="title_weight"]', function () {
    applyCssVar('--wcp-title-weight', $(this).val());
    renderPreview();
  });

  /* ── Style switcher buttons ─────────────────────────────────────────────── */
  $(document).on('click', '.wcp-preview-style-btn', function () {
    previewStyle = $(this).data('style');
    $('.wcp-preview-style-btn').removeClass('is-active');
    $(this).addClass('is-active');
    renderPreview();
  });

  /* ── Device switcher ────────────────────────────────────────────────────── */
  $(document).on('click', '.wcp-dev-btn', function () {
    var device = $(this).data('device');
    $('.wcp-dev-btn').removeClass('is-active');
    $(this).addClass('is-active');
    $('#wcp-preview-frame').attr('data-device', device);
  });

  /* ── Accordion sections ─────────────────────────────────────────────────── */
  $(document).on('click', '.wcp-ds-section__head', function () {
    var section = $(this).closest('.wcp-ds-section');
    var isOpen  = section.hasClass('is-open');
    // Close all
    $('.wcp-ds-section').removeClass('is-open');
    // Toggle current
    if (!isOpen) section.addClass('is-open');
  });

  /* ── Color pickers ──────────────────────────────────────────────────────── */
  function initColorPickers() {
    $('.wcp-ds-color').each(function () {
      var $input  = $(this);
      var varName = $input.data('var');

      $input.wpColorPicker({
        change: function (event, ui) {
          var color = ui.color.toString();
          if (varName) applyCssVar(varName, color);
        },
        clear: function () {
          // reset handled on save reset
        },
        palettes: ['#7B2FBE','#FF6B6B','#06D6A0','#0070F3','#FF6B35','#2D6A4F'],
      });
    });
  }

  /* ── Color schema preset apply ───────────────────────────────────────────── */
  $(document).on('click', '.wcp-schema-swatch', function () {
    var $btn    = $(this);
    var colors  = $btn.data('colors');
    if (!colors) return;

    $('.wcp-schema-swatch').removeClass('is-active');
    $btn.addClass('is-active');

    $.each(colors, function (key, val) {
      var fieldId = 'dc-' + key.replace(/_/g, '-');
      var $field  = $('#' + fieldId);
      if ($field.length) {
        $field.val(val).trigger('change');
        // Update wp-color-picker swatch
        try { $field.wpColorPicker('color', val); } catch (e) {}
        // Apply CSS var
        var varName = '--wcp-' + key.replace(/_/g, '-');
        applyCssVar(varName, val);
      }
    });
  });

  /* ── Save design ────────────────────────────────────────────────────────── */
  $(document).on('click', '#wcp-save-design', function () {
    var $btn = $(this).prop('disabled', true).text('Saving…');
    var $msg = $('#wcp-design-msg');
    var data = { action: 'wcp_save_design', nonce: nonce };

    // Collect all named controls
    $('[name]', '.wcp-design-sidebar').each(function () {
      var $el  = $(this);
      var name = $el.attr('name');
      if (!name) return;
      if ($el.is('[type="radio"]') && !$el.is(':checked')) return;
      if ($el.is('[type="checkbox"]')) {
        data[name] = $el.is(':checked') ? '1' : '0';
      } else {
        data[name] = $el.val();
      }
    });

    // Gather color values from wp-color-picker inputs
    $('.wcp-ds-color').each(function () {
      var name = $(this).attr('name');
      if (name) data[name] = $(this).val();
    });

    // Custom CSS
    data['custom_css'] = $('#ds-custom-css').val();

    $.post(ajaxUrl, data, function (res) {
      $btn.prop('disabled', false).text('Save Design');
      if (res.success) {
        showMsg($msg, '✓ ' + res.data.message, false);
      } else {
        showMsg($msg, '✗ ' + (res.data || 'Save failed'), true);
      }
    }).fail(function () {
      $btn.prop('disabled', false).text('Save Design');
      showMsg($msg, '✗ Network error', true);
    });
  });

  /* ── Reset design ────────────────────────────────────────────────────────── */
  $(document).on('click', '#wcp-reset-design', function () {
    if (!confirm('Reset all design settings to defaults?')) return;
    $.post(ajaxUrl, { action: 'wcp_reset_design', nonce: nonce }, function (res) {
      if (res.success) window.location.reload();
    });
  });

  /* ── Utility ────────────────────────────────────────────────────────────── */
  function showMsg($el, msg, isError) {
    $el.text(msg)
       .removeClass('show error')
       .addClass('show' + (isError ? ' error' : ''));
    setTimeout(function () { $el.removeClass('show error'); }, 3500);
  }

  /* ── Initialise ─────────────────────────────────────────────────────────── */
  $(function () {
    // Open first section by default
    $('.wcp-ds-section').first().addClass('is-open');

    // Init color pickers
    initColorPickers();

    // Apply all existing CSS vars to preview on load
    $('.wcp-ds-range').each(function () {
      var $el = $(this);
      var varName = $el.data('var');
      var unit    = $el.data('unit') || '';
      if (varName) applyCssVar(varName, $el.val() + unit);
    });

    // Apply saved colors
    $('.wcp-ds-color').each(function () {
      var varName = $(this).data('var');
      if (varName) applyCssVar(varName, $(this).val());
    });

    // Initial render
    renderPreview();
  });

}(jQuery));
