<?php get_header(); ?>
<main class="container py-5">
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <article <?php post_class('content-card mb-4'); ?>>
      <h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
      <?php the_excerpt(); ?>
    </article>
  <?php endwhile; else: ?><p><?php esc_html_e('Nothing found.', 'mytheme'); ?></p><?php endif; ?>
</main>
<?php get_footer(); ?>
