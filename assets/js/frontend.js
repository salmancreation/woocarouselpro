/* ==========================================================================
   WooCarousel Pro — Frontend JS v2.0.0 Premium
   Swiper 11 initialization + Quick View Modal + Filters
   + Wishlist + Compare + Countdown + Cart Toast
   ========================================================================== */
(function ($) {
  'use strict';

  var initialized = [];

  /* ── Swiper init ──────────────────────────────────────────────────────────── */
  function initCarousel(el) {
    var $wrap = $(el);
    var id    = $wrap.attr('id');

    if (initialized.indexOf(id) !== -1) return;
    initialized.push(id);

    var $swiper     = $wrap.find('.wcp-swiper')[0];
    if (!$swiper) return;

    var autoplay   = $wrap.data('autoplay')    === '1' || $wrap.data('autoplay') === 1;
    var loop       = $wrap.data('loop')        === '1' || $wrap.data('loop')     === 1;
    var arrows     = $wrap.data('arrows')      === '1' || $wrap.data('arrows')   === 1;
    var dots       = $wrap.data('dots')        === '1' || $wrap.data('dots')     === 1;
    var speed      = parseInt($wrap.data('speed'),      10) || 3000;
    var transition = parseInt($wrap.data('transition'), 10) || 600;
    var desktop    = parseInt($wrap.data('desktop'),    10) || 4;
    var tablet     = parseInt($wrap.data('tablet'),     10) || 2;
    var mobile     = parseInt($wrap.data('mobile'),     10) || 1;
    var direction  = $wrap.data('direction')  || 'horizontal';
    var effect     = $wrap.data('effect')     || 'slide';

    if ($wrap.hasClass('wcp-style-flip')) loop = false;

    var isVertical = (direction === 'vertical');

    var cfg = {
      slidesPerView: mobile,
      spaceBetween:  16,
      speed:         transition,
      loop:          loop,
      grabCursor:    !isVertical,
      watchOverflow: true,
      direction:     isVertical ? 'vertical' : 'horizontal',
      effect:        effect,

      breakpoints: isVertical ? {} : {
        600:  { slidesPerView: tablet,  spaceBetween: 20 },
        1024: { slidesPerView: desktop, spaceBetween: 24 },
      },

      navigation: arrows ? {
        prevEl: $wrap.find('.wcp-arrow-prev')[0],
        nextEl: $wrap.find('.wcp-arrow-next')[0],
      } : false,

      pagination: dots ? {
        el:             $wrap.find('.wcp-dots')[0],
        clickable:      true,
        dynamicBullets: false,
      } : false,

      autoplay: autoplay ? {
        delay:                speed,
        disableOnInteraction: false,
        pauseOnMouseEnter:    true,
      } : false,

      a11y: {
        prevSlideMessage: 'Previous',
        nextSlideMessage: 'Next',
      },
    };

    if (effect === 'coverflow') {
      cfg.centeredSlides = true;
      cfg.coverflowEffect = { rotate: 50, stretch: 0, depth: 100, modifier: 1, slideShadows: false };
    }
    if (effect === 'cards') {
      cfg.centeredSlides = true;
      cfg.cardsEffect = { slideShadows: false };
    }
    if (effect === 'flip') {
      cfg.slidesPerView = 1;
      cfg.flipEffect    = { slideShadows: false };
    }
    if (effect === 'cube') {
      cfg.slidesPerView = 1;
      cfg.cubeEffect    = { shadow: false };
    }
    if (effect === 'fade') {
      cfg.slidesPerView = 1;
      cfg.fadeEffect    = { crossFade: true };
    }

    var swiper = new Swiper($swiper, cfg);

    if (autoplay) {
      $wrap.on('mouseenter', function () { if (swiper.autoplay) swiper.autoplay.stop();  });
      $wrap.on('mouseleave', function () { if (swiper.autoplay) swiper.autoplay.start(); });
    }

    // ── Filter integration ────────────────────────────────────────────
    var $filterBar = $wrap.find('.wcp-filter-bar');
    if ($filterBar.length) {
      $filterBar.on('click', '.wcp-filter-btn', function () {
        var $btn = $(this);
        $btn.closest('.wcp-filter-cats').find('.wcp-filter-btn').removeClass('is-active');
        $btn.addClass('is-active');
        filterProducts($wrap, swiper);
      });

      $filterBar.on('change', '.wcp-filter-select', function () {
        filterProducts($wrap, swiper);
      });
    }

    return swiper;
  }

  /* ── Filter products ──────────────────────────────────────────────────────── */
  function filterProducts($wrap, swiper) {
    var $slides = $wrap.find('.swiper-slide');
    var cat     = $wrap.find('.wcp-filter-btn.is-active').data('cat') || '';
    var price   = $wrap.find('[data-filter="price"]').val() || '';
    var sort    = $wrap.find('[data-filter="sort"]').val() || 'default';

    $slides.each(function () {
      var $slide  = $(this);
      var $card   = $slide.find('.wcp-card');
      var cats    = ($card.data('cats') || '').toString();
      var priceVal = parseFloat($card.data('price') || 0);

      var show = true;

      if (cat && cats.indexOf(cat) === -1) show = false;

      if (price && show) {
        var parts = price.split('-');
        if (parts.length === 1) {
          // Over X
          if (priceVal < parseInt(parts[0])) show = false;
        } else {
          var min = parseInt(parts[0]);
          var max = parseInt(parts[1]);
          if (priceVal < min || priceVal > max) show = false;
        }
      }

      $slide.toggle(show);
    });

    swiper.update();
    swiper.slideTo(0, 0);
  }

  /* ═══════════════════════════════════════════════════════════════════════════════
     QUICK VIEW MODAL
     ═══════════════════════════════════════════════════════════════════════════════ */
  var $modalOverlay;

  function ensureModal() {
    if ($modalOverlay && $modalOverlay.length) return;
    $('body').append(
      '<div class="wcp-modal-overlay" id="wcp-quick-view-modal">' +
        '<div class="wcp-modal">' +
          '<button class="wcp-modal-close">&times;</button>' +
          '<div class="wcp-modal-content"></div>' +
        '</div>' +
      '</div>'
    );
    $modalOverlay = $('#wcp-quick-view-modal');
  }

  $(document).on('click', '.wcp-quick-view, .wcp-quickview-btn', function (e) {
    e.preventDefault();
    var productId = $(this).data('product-id');
    if (!productId) return;

    ensureModal();
    $modalOverlay.addClass('is-open');
    $modalOverlay.find('.wcp-modal-content').html('<div class="wcp-modal-loading">Loading</div>');

    $.post(wcpData.ajaxUrl, {
      action:     'wcp_quick_view',
      nonce:      wcpData.nonce,
      product_id: productId,
    }, function (res) {
      if (res.success) {
        $modalOverlay.find('.wcp-modal-content').html(res.data.html);
        // Re-trigger WooCommerce variation forms
        if (typeof wc_add_to_cart_variation_params !== 'undefined') {
          $('.variations_form').wc_variation_form();
          $('.variations_form').find('.variations select').change();
        }
      } else {
        $modalOverlay.find('.wcp-modal-content').html('<p style="padding:40px;text-align:center;color:#e53e3e;">Failed to load product.</p>');
      }
    });
  });

  $(document).on('click', '.wcp-modal-close', function () {
    $modalOverlay.removeClass('is-open');
  });

  $(document).on('click', '#wcp-quick-view-modal', function (e) {
    if ($(e.target).is('.wcp-modal-overlay')) {
      $modalOverlay.removeClass('is-open');
    }
  });

  $(document).on('keydown', function (e) {
    if (e.key === 'Escape' && $modalOverlay && $modalOverlay.hasClass('is-open')) {
      $modalOverlay.removeClass('is-open');
    }
  });

  // Quick view thumb switcher
  $(document).on('click', '.wcp-qv-thumb', function () {
    var idx = $(this).data('index');
    $(this).closest('.wcp-qv-images').find('.wcp-qv-thumb').removeClass('is-active');
    $(this).addClass('is-active');
    var src = $(this).find('img').attr('src');
    $(this).closest('.wcp-qv-images').find('.wcp-qv-slide img').attr('src', src);
  });

  /* ═══════════════════════════════════════════════════════════════════════════════
     WISHLIST (localStorage-based)
     ═══════════════════════════════════════════════════════════════════════════════ */
  function getWishlist() {
    try {
      return JSON.parse(localStorage.getItem('wcp_wishlist') || '[]');
    } catch (e) { return []; }
  }

  function setWishlist(items) {
    localStorage.setItem('wcp_wishlist', JSON.stringify(items));
  }

  function isInWishlist(id) {
    return getWishlist().indexOf(id) !== -1;
  }

  function toggleWishlist(id, $btn) {
    var items = getWishlist();
    var idx   = items.indexOf(id);
    if (idx === -1) {
      items.push(id);
      $btn.addClass('is-active');
      showToast('Added to wishlist', 'success');
    } else {
      items.splice(idx, 1);
      $btn.removeClass('is-active');
      showToast('Removed from wishlist', '');
    }
    setWishlist(items);
  }

  // Init wishlist button states
  function initWishlistStates() {
    var items = getWishlist();
    items.forEach(function (id) {
      $('.wcp-wishlist-btn[data-product-id="' + id + '"]').addClass('is-active');
    });
  }

  $(document).on('click', '.wcp-wishlist-btn', function (e) {
    e.preventDefault();
    if (typeof localStorage === 'undefined') return;
    var id = $(this).data('product-id');
    toggleWishlist(id, $(this));
  });

  /* ═══════════════════════════════════════════════════════════════════════════════
     COMPARE
     ═══════════════════════════════════════════════════════════════════════════════ */
  function getCompare() {
    try {
      return JSON.parse(localStorage.getItem('wcp_compare') || '[]');
    } catch (e) { return []; }
  }

  function setCompare(items) {
    localStorage.setItem('wcp_compare', JSON.stringify(items));
  }

  function initCompareStates() {
    var items = getCompare();
    items.forEach(function (id) {
      $('.wcp-compare-btn[data-product-id="' + id + '"]').addClass('is-active');
    });
  }

  $(document).on('click', '.wcp-compare-btn', function (e) {
    e.preventDefault();
    if (typeof localStorage === 'undefined') return;
    var id   = $(this).data('product-id');
    var items = getCompare();
    var idx   = items.indexOf(id);
    if (idx === -1) {
      items.push(id);
      $(this).addClass('is-active');
      showToast('Added to compare', 'success');
    } else {
      items.splice(idx, 1);
      $(this).removeClass('is-active');
      showToast('Removed from compare', '');
    }
    setCompare(items);
  });

  /* ═══════════════════════════════════════════════════════════════════════════════
     CART TOAST NOTIFICATIONS
     ═══════════════════════════════════════════════════════════════════════════════ */
  var $toastContainer;

  function ensureToastContainer() {
    if ($toastContainer && $toastContainer.length) return;
    $('body').append('<div class="wcp-toast-container" id="wcp-toast-container"></div>');
    $toastContainer = $('#wcp-toast-container');
  }

  function showToast(msg, type) {
    ensureToastContainer();
    type = type || 'success';
    var $toast = $(
      '<div class="wcp-toast wcp-toast--' + type + '">' +
        '<svg class="wcp-toast-icon ' + type + '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">' +
          (type === 'success'
            ? '<polyline points="20 6 9 17 4 12"/>'
            : '<circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>') +
        '</svg>' +
        '<span>' + msg + '</span>' +
        '<button class="wcp-toast-close">&times;</button>' +
      '</div>'
    );
    $toastContainer.append($toast);
    setTimeout(function () { $toast.addClass('is-visible'); }, 30);
    setTimeout(function () {
      $toast.removeClass('is-visible');
      setTimeout(function () { $toast.remove(); }, 400);
    }, 3500);
  }

  $(document).on('click', '.wcp-toast-close', function () {
    var $toast = $(this).closest('.wcp-toast');
    $toast.removeClass('is-visible');
    setTimeout(function () { $toast.remove(); }, 400);
  });

  // WooCommerce AJAX add to cart toast
  $(document.body).on('added_to_cart', function (e, fragments, cart_hash, $btn) {
    var productId   = $btn && $btn.data('product_id');
    var productName = productId ? $('.wcp-card[data-product-id="' + productId + '"] .wcp-card__title a').first().text() : 'Product';
    if (!productName) productName = 'Item';
    showToast(productName + ' added to cart!', 'success');
  });

  $(document.body).on('wc_cart_button_updated', function () {
    // re-bind if needed
  });

  /* ── Init on DOM ready ─────────────────────────────────────────────────── */
  $(function () {
    $('.wcp-carousel-wrap').each(function () { initCarousel(this); });
    initWishlistStates();
    initCompareStates();
  });

  /* ── Re-init after AJAX / dynamic content ─────────────────────────────── */
  $(document).on('wcp:reinit', function () {
    $('.wcp-carousel-wrap').each(function () { initCarousel(this); });
    initWishlistStates();
    initCompareStates();
  });

  /* ── Elementor frontend ────────────────────────────────────────────────── */
  if (typeof window.elementorFrontend !== 'undefined') {
    window.elementorFrontend.hooks.addAction('frontend/element_ready/wcp_carousel.default', function ($scope) {
      $scope.find('.wcp-carousel-wrap').each(function () { initCarousel(this); });
    });
  }

  /* ── Expose reinit globally ────────────────────────────────────────────── */
  window.WCPCarousel = {
    reinit: function () { $(document).trigger('wcp:reinit'); },
    showToast: showToast,
  };

}(jQuery));
