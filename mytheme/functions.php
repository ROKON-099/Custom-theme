<?php
if (!defined('ABSPATH')) exit;

function mytheme_store_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption','style','script'));
    add_theme_support('woocommerce');
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'mytheme'),
        'footer'  => __('Footer Menu', 'mytheme')
    ));
}
add_action('after_setup_theme','mytheme_store_setup');

function mytheme_store_assets() {
    wp_enqueue_style('mytheme-bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css', array(), '5.3.3');
    wp_enqueue_style('mytheme-icons', 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css', array(), '1.11.3');
    wp_enqueue_style('mytheme-style', get_stylesheet_uri(), array('mytheme-bootstrap'), '1.0.0');
    wp_enqueue_style('mytheme-custom', get_theme_file_uri('/assets/css/theme.css'), array('mytheme-style'), '1.0.0');
    wp_enqueue_script('mytheme-bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', array(), '5.3.3', true);
    wp_enqueue_script('mytheme-main', get_theme_file_uri('/assets/js/main.js'), array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts','mytheme_store_assets');

function mytheme_store_widgets() {
    register_sidebar(array(
        'name' => __('Shop Sidebar', 'mytheme'),
        'id' => 'shop-sidebar',
        'before_widget' => '<div class="shop-widget mb-4">',
        'after_widget' => '</div>',
        'before_title' => '<h5 class="widget-title">',
        'after_title' => '</h5>',
    ));
}
add_action('widgets_init','mytheme_store_widgets');

function mytheme_store_product_loop_columns() { return 3; }
add_filter('loop_shop_columns','mytheme_store_product_loop_columns');

function mytheme_store_excerpt_length($length) { return 18; }
add_filter('excerpt_length','mytheme_store_excerpt_length',999);

function mytheme_store_add_cart_count_fragment($fragments) {
    if (function_exists('WC') && WC()->cart) {
        ob_start(); ?>
        <span class="cart-count"><?php echo esc_html(WC()->cart->get_cart_contents_count()); ?></span>
        <?php $fragments['span.cart-count'] = ob_get_clean();
    }
    return $fragments;
}
add_filter('woocommerce_add_to_cart_fragments','mytheme_store_add_cart_count_fragment');

function mytheme_store_customizer($wp_customize) {
    $wp_customize->add_section('mytheme_store_section', array(
        'title' => __('Store Hero', 'mytheme'),
        'priority' => 30,
    ));
    $wp_customize->add_setting('mytheme_hero_title', array('default' => 'Find your everyday essentials'));
    $wp_customize->add_control('mytheme_hero_title', array(
        'label' => __('Hero title', 'mytheme'), 'section' => 'mytheme_store_section', 'type' => 'text'
    ));
    $wp_customize->add_setting('mytheme_hero_subtitle', array('default' => 'Quality products. Thoughtful prices. Fast delivery.'));
    $wp_customize->add_control('mytheme_hero_subtitle', array(
        'label' => __('Hero subtitle', 'mytheme'), 'section' => 'mytheme_store_section', 'type' => 'textarea'
    ));
}
add_action('customize_register','mytheme_store_customizer');

function mytheme_store_get_hero_title() {
    return get_theme_mod('mytheme_hero_title', 'Find your everyday essentials');
}
function mytheme_store_get_hero_subtitle() {
    return get_theme_mod('mytheme_hero_subtitle', 'Quality products. Thoughtful prices. Fast delivery.');
}
