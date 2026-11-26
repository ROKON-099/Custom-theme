<?php get_header(); ?>
<main>
<section class="hero-section">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <span class="eyebrow">CURATED FOR YOUR LIFESTYLE</span>
        <h1><?php echo esc_html(mytheme_store_get_hero_title()); ?></h1>
        <p class="hero-copy"><?php echo esc_html(mytheme_store_get_hero_subtitle()); ?></p>
        <div class="d-flex flex-wrap gap-3"><a class="btn btn-dark btn-lg" href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop')); ?>">Shop collection <i class="bi bi-arrow-right ms-2"></i></a><a class="btn btn-outline-dark btn-lg" href="<?php echo esc_url(home_url('/about')); ?>">Discover more</a></div>
        <div class="hero-trust mt-4"><i class="bi bi-star-fill"></i> <strong>Customer-first shopping</strong> <span class="text-muted">• Secure checkout</span></div>
      </div>
      <div class="col-lg-6"><div class="hero-image-wrap"><img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1200&q=85" alt="Modern boutique store" class="hero-image"><div class="hero-image-note"><span>NEW SEASON</span><strong>Elevate your everyday</strong></div></div></div>
    </div>
  </div>
</section>
<section class="benefits-section py-4"><div class="container"><div class="row g-3 text-center">
<div class="col-6 col-lg-3"><div class="benefit"><i class="bi bi-truck"></i><div><strong>Fast Delivery</strong><small>Reliable shipping</small></div></div></div>
<div class="col-6 col-lg-3"><div class="benefit"><i class="bi bi-shield-check"></i><div><strong>Secure Payments</strong><small>Safe checkout</small></div></div></div>
<div class="col-6 col-lg-3"><div class="benefit"><i class="bi bi-arrow-repeat"></i><div><strong>Easy Returns</strong><small>Shop with confidence</small></div></div></div>
<div class="col-6 col-lg-3"><div class="benefit"><i class="bi bi-headset"></i><div><strong>Support</strong><small>We're here to help</small></div></div></div>
</div></div></section>
<section class="category-section section-padding"><div class="container"><div class="section-heading"><div><span class="eyebrow">EXPLORE</span><h2>Shop by category</h2></div><a href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop')); ?>" class="text-link">View all <i class="bi bi-arrow-right"></i></a></div>
<div class="row g-4">
<?php
$cats = function_exists('get_terms') ? get_terms(array('taxonomy'=>'product_cat','hide_empty'=>false,'number'=>4)) : array();
$cat_imgs = array(
'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=700&q=80',
'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?auto=format&fit=crop&w=700&q=80',
'https://images.unsplash.com/photo-1526170375885-4d8ecf77b99d?auto=format&fit=crop&w=700&q=80',
'https://images.unsplash.com/photo-1494438639946-1ebd1d20bf85?auto=format&fit=crop&w=700&q=80');
if (!is_wp_error($cats) && $cats) { $i=0; foreach($cats as $cat): ?>
<div class="col-6 col-lg-3"><a class="category-card" href="<?php echo esc_url(get_term_link($cat)); ?>"><img src="<?php echo esc_url($cat_imgs[$i%4]); ?>" alt="<?php echo esc_attr($cat->name); ?>"><div class="category-card-overlay"><h3><?php echo esc_html($cat->name); ?></h3><span>Explore <i class="bi bi-arrow-right"></i></span></div></a></div>
<?php $i++; endforeach; } else { ?>
<div class="col-6 col-lg-3"><a class="category-card" href="#"><img src="<?php echo esc_url($cat_imgs[0]); ?>" alt="Category"><div class="category-card-overlay"><h3>Category One</h3><span>Explore</span></div></a></div>
<?php } ?>
</div></div></section>
<section class="products-section section-padding bg-light-soft"><div class="container">
<div class="section-heading"><div><span class="eyebrow">HANDPICKED FOR YOU</span><h2>Featured products</h2><p class="text-muted mb-0">Discover our most-loved products.</p></div><a href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop')); ?>" class="text-link">Shop all <i class="bi bi-arrow-right"></i></a></div>
<?php if (class_exists('WooCommerce')) { echo do_shortcode('[products limit="8" columns="4" orderby="popularity" visibility="visible"]'); } else { ?>
<div class="alert alert-info">Install and activate WooCommerce to display products here.</div>
<?php } ?>
</div></section>
<section class="promo-section"><div class="container"><div class="promo-card"><div><span class="eyebrow">THE STORE EDIT</span><h2>Good design.<br>Everyday value.</h2><p>Explore a collection made to inspire your next favorite find.</p><a href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop')); ?>" class="btn btn-light">Explore the shop <i class="bi bi-arrow-right ms-2"></i></a></div><img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=900&q=85" alt="Shopping collection"></div></div></section>
<section class="newsletter-section section-padding"><div class="container text-center"><span class="eyebrow">STAY IN THE LOOP</span><h2>Inspiration, delivered.</h2><p class="text-muted">Stay up to date with new arrivals and special offers.</p><form class="newsletter-form" action="#" method="post"><input type="email" placeholder="Your email address" aria-label="Email address"><button type="submit" class="btn btn-dark">Subscribe</button></form><small class="text-muted">Newsletter demo form. Connect a mailing-list plugin to collect subscriptions.</small></div></section>
</main>
<?php get_footer(); ?>
