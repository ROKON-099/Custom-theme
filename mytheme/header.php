<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="announcement-bar">Free shipping on selected orders • Shop with confidence</div>
<header class="site-header">
  <div class="container">
    <nav class="navbar navbar-expand-lg py-3">
      <a class="navbar-brand brand-mark" href="<?php echo esc_url(home_url('/')); ?>">
        <?php if (has_custom_logo()) { the_custom_logo(); } else { ?><span><?php bloginfo('name'); ?></span><?php } ?>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav mx-auto align-items-lg-center">
          <li class="nav-item"><a class="nav-link" href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop')); ?>">Shop</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo esc_url(home_url('/about')); ?>">About</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo esc_url(home_url('/contact')); ?>">Contact</a></li>
        </ul>
        <div class="nav-actions d-flex align-items-center gap-3">
          <a class="icon-link" href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('myaccount') : home_url('/my-account')); ?>" aria-label="My account"><i class="bi bi-person"></i></a>
          <a class="icon-link cart-link" href="<?php echo esc_url(function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/cart')); ?>" aria-label="Cart"><i class="bi bi-bag"></i><span class="cart-count"><?php echo function_exists('WC') && WC()->cart ? esc_html(WC()->cart->get_cart_contents_count()) : '0'; ?></span></a>
        </div>
      </div>
    </nav>
  </div>
</header>
