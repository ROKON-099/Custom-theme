<footer class="site-footer">
  <div class="container py-5">
    <div class="row g-4">
      <div class="col-lg-4"><h4 class="footer-brand"><?php bloginfo('name'); ?></h4><p class="text-muted">A thoughtful shopping experience for products you'll love.</p></div>
      <div class="col-md-4"><h6>Explore</h6><ul class="footer-links"><li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li><li><a href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop')); ?>">Shop</a></li><li><a href="<?php echo esc_url(home_url('/about')); ?>">About</a></li></ul></div>
      <div class="col-md-4"><h6>Customer Care</h6><ul class="footer-links"><li><a href="<?php echo esc_url(home_url('/contact')); ?>">Contact</a></li><li><a href="<?php echo esc_url(home_url('/privacy-policy')); ?>">Privacy Policy</a></li><li><a href="<?php echo esc_url(home_url('/returns')); ?>">Returns</a></li></ul></div>
    </div>
    <hr><div class="d-flex flex-column flex-md-row justify-content-between text-muted small"><span>© <?php echo esc_html(date('Y')); ?> <?php bloginfo('name'); ?>. All rights reserved.</span><span>Designed for a better shopping experience.</span></div>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
