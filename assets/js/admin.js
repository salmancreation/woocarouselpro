/* ==========================================================================
   WooCarousel Pro — Admin JS v2.0.0 Premium
   ========================================================================== */
(function ($) {
  'use strict';

  var nonce   = wcpAdmin.nonce;
  var ajaxUrl = wcpAdmin.ajaxUrl;

  /* ── Utility ────────────────────────────────────────────────────────────── */
  function showMsg($el, msg, isError) {
    $el.text(msg)
       .removeClass('show error')
       .addClass('show' + (isError ? ' error' : ''));
    setTimeout(function () { $el.removeClass('show error'); }, 3500);
  }

  function copyText(text, $btn) {
    if (navigator.clipboard) {
      navigator.clipboard.writeText(text);
    } else {
      var ta = document.createElement('textarea');
      ta.value = text;
      document.body.appendChild(ta);
      ta.select();
      document.execCommand('copy');
      document.body.removeChild(ta);
    }
    var orig = $btn.text();
    $btn.text('Copied ✓');
    setTimeout(function () { $btn.text(orig); }, 1800);
  }

  /* ═══════════════════════════════ COLOR PICKERS ══════════════════════════ */
  function initColorPickers() {
    $('.wcp-color-picker').wpColorPicker({
      change: function () {},
      clear:  function () {},
    });
  }

  /* ═══════════════════════════════ DASHBOARD: CAROUSEL LIST ══════════════ */
  function loadCarouselList() {
    var $list = $('#wcp-carousels-list');
    if (!$list.length) return;

    $.post(ajaxUrl, { action: 'wcp_get_carousels', nonce: nonce }, function (res) {
      if (!res.success || !res.data.length) {
        $list.html('<div class="wcp-empty-state">No carousels yet. <a href="?page=woo-carousel-pro&tab=create">Create your first one →</a></div>');
        return;
      }

      var rows = res.data.map(function (c) {
        return '<tr>' +
          '<td><strong>' + escHtml(c.title) + '</strong></td>' +
          '<td><span class="wcp-badge-style">' + escHtml(c.style) + '</span></td>' +
          '<td>' + c.count + '</td>' +
          '<td><code class="wcp-sc-inline">' + escHtml(c.shortcode) + '</code></td>' +
          '<td>' + escHtml(c.date) + '</td>' +
          '<td><div class="wcp-action-btns">' +
            '<button class="wcp-edit-btn"   data-id="' + c.id + '">Edit</button>' +
            '<button class="wcp-delete-btn" data-id="' + c.id + '">Delete</button>' +
          '</div></td>' +
        '</tr>';
      }).join('');

      $list.html(
        '<table class="wcp-carousel-table">' +
          '<thead><tr><th>Name</th><th>Style</th><th>Products</th><th>Shortcode</th><th>Created</th><th>Actions</th></tr></thead>' +
          '<tbody>' + rows + '</tbody>' +
        '</table>'
      );
    }).fail(function () {
      $list.html('<div class="wcp-empty-state">Failed to load. Please refresh.</div>');
    });
  }

  $(document).on('click', '.wcp-edit-btn', function () {
    var id = $(this).data('id');
    $.post(ajaxUrl, { action: 'wcp_get_carousel', nonce: nonce, carousel_id: id }, function (res) {
      if (!res.success) return;
      window.location.href = '?page=woo-carousel-pro&tab=create&edit_id=' + id;
    });
  });

  $(document).on('click', '.wcp-delete-btn', function () {
    if (!confirm('Delete this carousel? This cannot be undone.')) return;
    var id  = $(this).data('id');
    var $tr = $(this).closest('tr');
    $.post(ajaxUrl, { action: 'wcp_delete_carousel', nonce: nonce, carousel_id: id }, function (res) {
      if (res.success) {
        $tr.fadeOut(300, function () { $(this).remove(); });
      }
    });
  });

  /* ═══════════════════════════════ IMPORT / EXPORT ════════════════════════ */
  $(document).on('click', '#wcp-export-btn', function () {
    var $btn = $(this).prop('disabled', true).text('Exporting…');
    $.post(ajaxUrl, { action: 'wcp_export_carousels', nonce: nonce }, function (res) {
      $btn.prop('disabled', false).text('📥 Export Carousels');
      if (res.success) {
        var blob = new Blob([JSON.stringify(res.data, null, 2)], { type: 'application/json' });
        var url  = URL.createObjectURL(blob);
        var a    = document.createElement('a');
        a.href   = url;
        a.download = 'woocarousel-export-' + new Date().toISOString().slice(0, 10) + '.json';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
      } else {
        alert('Export failed.');
      }
    });
  });

  $(document).on('click', '#wcp-import-btn', function (e) {
    e.preventDefault();
    var $file = $('#wcp-import-file');
    if (!$file[0].files.length) { alert('Please select a file.'); return; }
    var $btn   = $(this).prop('disabled', true).text('Importing…');
    var $msg   = $('#wcp-import-msg');
    var fd     = new FormData();
    fd.append('action', 'wcp_import_carousels');
    fd.append('nonce', nonce);
    fd.append('file', $file[0].files[0]);

    $.ajax({
      url: ajaxUrl,
      type: 'POST',
      data: fd,
      processData: false,
      contentType: false,
      success: function (res) {
        $btn.prop('disabled', false).text('📤 Import');
        if (res.success) {
          showMsg($msg, '✓ ' + res.data.message, false);
          loadCarouselList();
        } else {
          showMsg($msg, '✗ ' + (res.data || 'Import failed'), true);
        }
      },
      error: function () {
        $btn.prop('disabled', false).text('📤 Import');
        showMsg($msg, '✗ Network error', true);
      },
    });
  });

  /* ═══════════════════════════════ CREATE TAB ═════════════════════════════ */
  function maybeLoadEdit() {
    var params = new URLSearchParams(window.location.search);
    var editId = params.get('edit_id');
    if (!editId || !$('#wcp-carousel-id').length) return;

    $.post(ajaxUrl, { action: 'wcp_get_carousel', nonce: nonce, carousel_id: editId }, function (res) {
      if (!res.success) return;
      var c = res.data;
      $('#wcp-carousel-id').val(c.id);
      $('#wcp-f-title').val(c.title);
      $('#wcp-f-query-type').val(c.query_type || 'recent');
      $('#wcp-f-count').val(c.count || 8);
      $('#wcp-f-category').val(c.category || '');
      $('#wcp-f-orderby').val(c.orderby || 'date');
      $('#wcp-f-order').val(c.order || 'DESC');
      $('#wcp-f-per-row').val(c.per_row || 4);
      $('#wcp-f-speed').val(c.speed || 3000);
      $('#wcp-f-autoplay').prop('checked', !!c.autoplay);
      $('#wcp-f-loop').prop('checked',     !!c.loop);
      $('#wcp-f-arrows').prop('checked',   !!c.arrows);
      $('#wcp-f-dots').prop('checked',     !!c.dots);

      $('input[name="wcp_card_style"][value="' + (c.card_style || 'classic') + '"]').prop('checked', true);

      $('#wcp-form-title').text('Edit Carousel');
    });
  }

  $(document).on('click', '#wcp-save-carousel', function () {
    var $btn = $(this).prop('disabled', true).text('Saving…');
    var $msg = $('#wcp-save-msg');

    var data = {
      action      : 'wcp_save_carousel',
      nonce       : nonce,
      carousel_id : $('#wcp-carousel-id').val(),
      title       : $('#wcp-f-title').val() || 'My Carousel',
      card_style  : $('input[name="wcp_card_style"]:checked').val() || 'classic',
      query_type  : $('#wcp-f-query-type').val(),
      count       : $('#wcp-f-count').val(),
      category    : $('#wcp-f-category').val(),
      orderby     : $('#wcp-f-orderby').val(),
      order       : $('#wcp-f-order').val(),
      per_row     : $('#wcp-f-per-row').val(),
      autoplay    : $('#wcp-f-autoplay').is(':checked') ? 1 : 0,
      speed       : $('#wcp-f-speed').val(),
      loop        : $('#wcp-f-loop').is(':checked')   ? 1 : 0,
      arrows      : $('#wcp-f-arrows').is(':checked') ? 1 : 0,
      dots        : $('#wcp-f-dots').is(':checked')   ? 1 : 0,
    };

    $.post(ajaxUrl, data, function (res) {
      $btn.prop('disabled', false).text('Save Carousel');
      if (res.success) {
        showMsg($msg, '✓ ' + res.data.message, false);
        $('#wcp-carousel-id').val(res.data.id);
        $('#wcp-generated-shortcode').text(res.data.shortcode);
        $('#wcp-shortcode-result').slideDown(200);
        var url = new URL(window.location.href);
        url.searchParams.set('edit_id', res.data.id);
        window.history.replaceState({}, '', url.toString());
      } else {
        showMsg($msg, '✗ ' + (res.data || 'Save failed'), true);
      }
    }).fail(function () {
      $btn.prop('disabled', false).text('Save Carousel');
      showMsg($msg, '✗ Network error', true);
    });
  });

  $(document).on('click', '#wcp-reset-form', function () {
    $('#wcp-carousel-id').val('');
    $('#wcp-f-title').val('');
    $('#wcp-f-query-type').val('recent');
    $('#wcp-f-count').val(8);
    $('#wcp-f-category').val('');
    $('#wcp-f-orderby').val('date');
    $('#wcp-f-order').val('DESC');
    $('#wcp-f-per-row').val(4);
    $('#wcp-f-speed').val(3000);
    $('#wcp-f-autoplay, #wcp-f-loop, #wcp-f-arrows, #wcp-f-dots').prop('checked', true);
    $('input[name="wcp_card_style"][value="classic"]').prop('checked', true);
    $('#wcp-shortcode-result').slideUp(200);
    $('#wcp-form-title').text('Create New Carousel');
    var url = new URL(window.location.href);
    url.searchParams.delete('edit_id');
    window.history.replaceState({}, '', url.toString());
  });

  /* ═══════════════════════════════ SETTINGS TAB ═══════════════════════════ */
  $(document).on('click', '#wcp-save-settings', function () {
    var $btn = $(this).prop('disabled', true).text('Saving…');
    var $msg = $('#wcp-settings-msg');
    var data = { action: 'wcp_save_settings', nonce: nonce };

    $('.wcp-setting').each(function () {
      var $el = $(this);
      var key = $el.attr('name');
      if (!key) return;
      if ($el.is(':checkbox')) {
        data[key] = $el.is(':checked') ? '1' : '0';
      } else {
        data[key] = $el.val();
      }
    });

    $.post(ajaxUrl, data, function (res) {
      $btn.prop('disabled', false).text('Save Settings');
      showMsg($msg, res.success ? '✓ ' + res.data.message : '✗ Save failed', !res.success);
    });
  });

  /* ═══════════════════════════════ COLORS TAB ════════════════════════════ */
  $(document).on('click', '#wcp-save-colors', function () {
    var $btn = $(this).prop('disabled', true).text('Saving…');
    var $msg = $('#wcp-colors-msg');
    var data = { action: 'wcp_save_colors', nonce: nonce };

    $('.wcp-color').each(function () {
      data[$(this).attr('name')] = $(this).val();
    });

    $.post(ajaxUrl, data, function (res) {
      $btn.prop('disabled', false).text('Save Colors');
      showMsg($msg, res.success ? '✓ ' + res.data.message : '✗ Save failed', !res.success);
    });
  });

  var colorDefaults = {
    primary:'#7B2FBE', secondary:'#FF6B6B', accent:'#06D6A0',
    card_bg:'#FFFFFF', card_border:'#E8E8E8', card_text:'#333333', card_subtext:'#888888',
    price_color:'#7B2FBE', sale_color:'#FF6B6B',
    btn_bg:'#7B2FBE', btn_text:'#FFFFFF', btn_hover_bg:'#5A1F9A',
    badge_bg:'#FF6B6B', badge_text:'#FFFFFF',
    arrow_bg:'#7B2FBE', arrow_color:'#FFFFFF', dot_color:'#7B2FBE'
  };

  $(document).on('click', '#wcp-reset-colors', function () {
    if (!confirm('Reset all colors to defaults?')) return;
    $.each(colorDefaults, function (name, val) {
      var $input = $('[name="' + name + '"]');
      $input.val(val);
      if ($input.hasClass('wp-color-picker')) {
        $input.wpColorPicker('color', val);
      }
    });
  });

  /* ═══════════════════════════════ SHORTCODE GENERATOR ═══════════════════ */
  function buildShortcode() {
    var style    = $('#sg-style').val()    || 'classic';
    var count    = $('#sg-count').val()    || 8;
    var category = $('#sg-category').val().trim();
    var type     = $('#sg-type').val()     || 'recent';
    var perRow   = $('#sg-per-row').val()  || 4;
    var autoplay = $('#sg-autoplay').is(':checked') ? 1 : 0;
    var loop     = $('#sg-loop').is(':checked')     ? 1 : 0;
    var arrows   = $('#sg-arrows').is(':checked')   ? 1 : 0;
    var dots     = $('#sg-dots').is(':checked')     ? 1 : 0;
    var wishlist = $('#sg-wishlist').is(':checked') ? 1 : 0;
    var compare  = $('#sg-compare').is(':checked')  ? 1 : 0;
    var filters  = $('#sg-filters').is(':checked')  ? 1 : 0;
    var countdown= $('#sg-countdown').is(':checked')? 1 : 0;

    var sc = '[wcp_carousel';
    sc += ' style="' + style + '"';
    sc += ' count="' + count + '"';
    sc += ' type="'  + type  + '"';
    if (category) sc += ' category="' + category + '"';
    sc += ' per_row="' + perRow   + '"';
    sc += ' autoplay="' + autoplay + '"';
    sc += ' loop="'    + loop     + '"';
    sc += ' arrows="'  + arrows   + '"';
    sc += ' dots="'    + dots     + '"';
    if (wishlist) sc += ' wishlist="1"';
    if (compare)  sc += ' compare="1"';
    if (filters)  sc += ' filters="1"';
    if (countdown) sc += ' countdown="1"';
    sc += ']';

    $('#sg-output').text(sc);
  }

  $(document).on('change input',
    '#sg-style, #sg-count, #sg-category, #sg-type, #sg-per-row, ' +
    '#sg-autoplay, #sg-loop, #sg-arrows, #sg-dots, ' +
    '#sg-wishlist, #sg-compare, #sg-filters, #sg-countdown',
    buildShortcode
  );

  /* ═══════════════════════════════ COPY BUTTONS ═══════════════════════════ */
  $(document).on('click', '.wcp-copy-btn', function () {
    var targetId = $(this).data('target');
    var text     = targetId ? $('#' + targetId).text() : $(this).siblings('code').text();
    copyText(text, $(this));
  });

  /* ═══════════════════════════════ HELPERS ════════════════════════════════ */
  function escHtml(str) {
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  /* ═══════════════════════════════ INIT ══════════════════════════════════ */
  $(function () {
    initColorPickers();
    loadCarouselList();
    maybeLoadEdit();
    buildShortcode();

    if (window.location.href.indexOf('tab=create') > -1) {
      setTimeout(function () { $('#wcp-f-title').focus(); }, 100);
    }
  });

}(jQuery));
