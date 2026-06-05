<?php
defined('ABSPATH') || exit;

class WCP_Shortcode {

    private $renderer;

    public function __construct() {
        $this->renderer = new WCP_Renderer();

        add_shortcode('wcp_carousel',         [$this, 'render']);
        add_shortcode('woocarousel',          [$this, 'render']);
        add_shortcode('woo_product_carousel', [$this, 'render']);
    }

    public function render($atts): string {
        $atts = shortcode_atts([
            'id'          => '',
            'style'       => '',
            'count'       => '',
            'category'    => '',
            'tag'         => '',
            'type'        => '',
            'orderby'     => '',
            'order'       => '',
            'per_row'     => '',
            'autoplay'    => '',
            'speed'       => '',
            'loop'        => '',
            'arrows'      => '',
            'dots'        => '',
            'rating'      => '',
            'badge'       => '',
            'wishlist'    => '',
            'compare'     => '',
            'filters'     => '',
            'countdown'   => '',
            'quickview'   => '',
            'hover'       => '',
            'font'        => '',
            'font_weight' => '',
        ], $atts, 'wcp_carousel');

        $mapped = [];
        if ($atts['id'] !== '')          $mapped['id']              = $atts['id'];
        if ($atts['style'] !== '')       $mapped['card_style']      = $atts['style'];
        if ($atts['count'] !== '')       $mapped['products_count']  = absint($atts['count']);
        if ($atts['category'] !== '')    $mapped['category']        = $atts['category'];
        if ($atts['tag'] !== '')         $mapped['tag']             = $atts['tag'];
        if ($atts['type'] !== '')        $mapped['query_type']      = $atts['type'];
        if ($atts['orderby'] !== '')     $mapped['orderby']         = $atts['orderby'];
        if ($atts['order'] !== '')       $mapped['order']           = $atts['order'];
        if ($atts['per_row'] !== '')     $mapped['per_row']         = absint($atts['per_row']);
        if ($atts['autoplay'] !== '')    $mapped['autoplay']        = absint($atts['autoplay']);
        if ($atts['speed'] !== '')       $mapped['autoplay_speed']  = absint($atts['speed']);
        if ($atts['loop'] !== '')        $mapped['loop']            = absint($atts['loop']);
        if ($atts['arrows'] !== '')      $mapped['arrows']          = absint($atts['arrows']);
        if ($atts['dots'] !== '')        $mapped['dots']            = absint($atts['dots']);
        if ($atts['rating'] !== '')      $mapped['show_rating']     = absint($atts['rating']);
        if ($atts['badge'] !== '')       $mapped['show_badge']      = absint($atts['badge']);
        if ($atts['wishlist'] !== '')    $mapped['show_wishlist']   = absint($atts['wishlist']);
        if ($atts['compare'] !== '')     $mapped['show_compare']    = absint($atts['compare']);
        if ($atts['filters'] !== '')     $mapped['show_filter_bar'] = absint($atts['filters']);
        if ($atts['countdown'] !== '')   $mapped['show_countdown']  = absint($atts['countdown']);
        if ($atts['quickview'] !== '')   $mapped['show_quick_view'] = absint($atts['quickview']);
        if ($atts['hover'] !== '')       $mapped['hover_effect']    = $atts['hover'];
        if ($atts['font'] !== '')        $mapped['google_font']     = $atts['font'];
        if ($atts['font_weight'] !== '') $mapped['font_weight']     = absint($atts['font_weight']);

        return $this->renderer->render($mapped);
    }
}

new WCP_Shortcode();
