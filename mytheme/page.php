<?php get_header(); ?>
<main class="container py-5 content-page">
<?php while (have_posts()) : the_post(); ?>
<div class="page-header"><span class="eyebrow">MYTHEME</span><h1><?php the_title(); ?></h1></div>
<div class="page-content"><?php the_content(); ?></div>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
