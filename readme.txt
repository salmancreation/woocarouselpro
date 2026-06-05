=== WooCarousel Pro ===
Contributors: woocarouselpro
Tags: woocommerce, carousel, slider, products, elementor, divi, visual-composer, shortcode
Requires at least: 5.8
Tested up to: 6.6
Requires PHP: 7.4
WC requires at least: 6.0
WC tested up to: 9.0
Stable tag: 2.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Premium WooCommerce product carousel with 6 card styles, Quick View, Wishlist, Compare, AJAX Filters, Countdown Timer, Google Fonts, Import/Export, and full Elementor / Divi / WPBakery support.

== Description ==

**WooCarousel Pro v2.0** is a premium WooCommerce product carousel plugin with six beautiful card styles, a polished admin dashboard, Quick View modal, AJAX frontend filters, Wishlist & Compare buttons, Countdown timer, Google Fonts, Import/Export tooling, and deep integration with Elementor, Divi, and WPBakery.

= 6 Card Styles =
* **Classic** — Traditional card layout with image, title, price, and button
* **Modern Dark** — Bold dark overlay design with text on image
* **Minimal** — Clean, white-space-driven ultra-minimal card
* **Gradient** — Eye-catching colorful gradient over product image
* **Polaroid** — Fun retro photo-frame style with slight rotation and shadow
* **Flip Card** — Elegant 3D flip on hover to reveal full product details

= Page Builder Support =
* **Elementor** — Native widget with full controls in the Elementor panel
* **Divi** — Native Divi module (requires Divi theme or Divi Builder)
* **WPBakery / Visual Composer** — Full VC element with all options
* **Shortcodes** — Works in Gutenberg, Classic Editor, and any widget area

= Admin Dashboard =
* **Dashboard** — Stats overview and carousel management table
* **Create Carousel** — Step-by-step carousel builder with style picker
* **Settings** — Global default settings for all carousels
* **Colors** — Visual color pickers for every element
* **Shortcodes** — Shortcode reference, live generator, and examples

= Premium Features (v2.0) =
* **Quick View** — AJAX-powered modal with gallery thumbs, WooCommerce variation form support, and add-to-cart
* **Wishlist** — localStorage-based wishlist button on every card (no account required)
* **Compare** — localStorage-based compare button; add/remove products with a single click
* **AJAX Filter Bar** — Category, price range, and sort filters that re-organise carousel slides instantly
* **Countdown Timer** — Shows weeks/days/hours remaining for on-sale products with sale end dates
* **6 Hover Effects** — Lift, Zoom, Glow, Border, Blur, Shine — applied via CSS class hooks
* **Google Fonts** — Set any Google Font family + weight for the carousel
* **Import / Export** — Export all carousels as JSON; import carousels from JSON file
* **AJAX Cart Toast** — Animated notification when products are added to cart via AJAX
* **Advanced Hover Overlay** — Action buttons (wishlist, compare, quick view) appear on card hover

= Shortcode Usage =

Basic:
`[wcp_carousel]`

All options:
`[wcp_carousel style="modern" count="8" type="featured" category="clothing" per_row="4" autoplay="1" speed="3000" loop="1" arrows="1" dots="1"]`

Premium options:
`[wcp_carousel wishlist="1" compare="1" filters="1" countdown="1" quickview="1" hover="glow" font="Inter" font_weight="600"]`

Load a saved carousel:
`[wcp_carousel id="42"]`

= Shortcode Attributes =

| Attribute   | Values                                         | Default  |
|-------------|------------------------------------------------|----------|
| id          | number                                         | —        |
| style       | classic, modern, minimal, gradient, polaroid, flip | classic |
| count       | 1–50                                           | 8        |
| type        | recent, featured, sale, best_selling, top_rated | recent  |
| category    | category-slug(s)                               | —        |
| orderby     | date, price, popularity, rating, rand          | date     |
| order       | ASC, DESC                                      | DESC     |
| per_row     | 1–6                                            | 4        |
| autoplay    | 0, 1                                           | 1        |
| speed       | milliseconds                                   | 3000     |
| loop        | 0, 1                                           | 1        |
| arrows      | 0, 1                                           | 1        |
| dots        | 0, 1                                           | 1        |
| rating      | 0, 1                                           | 1        |
| badge       | 0, 1                                           | 1        |
| wishlist    | 0, 1                                           | 0        |
| compare     | 0, 1                                           | 0        |
| filters     | 0, 1                                           | 0        |
| countdown   | 0, 1                                           | 0        |
| quickview   | 0, 1                                           | 1        |
| hover       | none, lift, zoom, glow, border, blur, shine    | none     |
| font        | Google Font name                               | —        |
| font_weight | 300, 400, 500, 600, 700, 800                   | 400      |

== Installation ==

1. Upload the `woo-carousel-pro` folder to `/wp-content/plugins/`
2. Activate through **Plugins → Installed Plugins**
3. Make sure **WooCommerce** is installed and active
4. Go to **WooCarousel → Create Carousel** to build your first carousel
5. Copy the shortcode and paste it anywhere on your site

== Frequently Asked Questions ==

= Does this work without WooCommerce? =
No — WooCarousel Pro requires WooCommerce to function.

= How do I use it with Elementor? =
Search for "WooCarousel" in the Elementor widget panel. Drag it onto your page and configure all options in the panel sidebar.

= How do I use it with Divi? =
Insert a new module and look for "WooCarousel Pro" in the Divi module library.

= How do I use it with WPBakery / Visual Composer? =
Add a new element and search for "WooCarousel Pro". All settings are available in the element settings panel.

= Can I create multiple carousels with different settings? =
Yes — use the **Create Carousel** tab to save named carousel configs. Each gets its own shortcode like `[wcp_carousel id="42"]`.

= Can I change the colors? =
Yes — go to **WooCarousel → Colors** and use the visual color pickers to customise every element.

== Changelog ==

= 2.0.0 =
* **NEW** Quick View modal with AJAX loading, gallery thumbnails, WooCommerce variable product support
* **NEW** Wishlist button with localStorage persistence (no account or plugin required)
* **NEW** Compare button with localStorage persistence
* **NEW** AJAX filter bar — filter by category, price range, sorting (works on current slides)
* **NEW** Countdown timer for on-sale products with sale end dates
* **NEW** 6 hover effect presets: Lift, Zoom, Glow, Border Highlight, Image Blur, Shine
* **NEW** Google Font support — set any font family + weight per carousel or globally
* **NEW** Import / Export carousels as JSON files
* **NEW** AJAX cart toast notification when products are added to cart
* **NEW** Advanced hover overlay with action buttons (wishlist, compare, quick view)
* **NEW** Premium settings panel in admin (Dashboard → Settings → Premium Features)
* **NEW** Premium controls in Elementor widget (Wishlist, Compare, Filters, Countdown, Quick View, Hover, Google Font)
* **NEW** Premium fields in Divi module (all premium toggles + hover effect + Google Font)
* **NEW** Premium params in WPBakery (checkbox toggles for all premium features)
* **ENHANCED** Shortcode generator now includes premium toggles
* **ENHANCED** Shortcode reference table with 8 new premium attributes
* **ENHANCED** Frontend JS re-initialisation for Elementor live editing
* **DEV** Added `data-cats` and `data-price` attributes to every card for JS filter targeting

= 1.0.0 =
* Initial release
* 6 card styles: Classic, Modern Dark, Minimal, Gradient, Polaroid, Flip
* Elementor widget
* Divi module
* WPBakery / Visual Composer element
* Shortcode with full attribute support
* Admin dashboard: Dashboard, Create, Settings, Colors, Shortcodes tabs
* Swiper 11 integration
* Responsive breakpoints (desktop / tablet / mobile)
* WooCommerce AJAX add-to-cart support
* CSS custom properties for full color control
