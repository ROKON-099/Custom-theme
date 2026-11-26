<?php get_header(); ?>
<main class="container py-5 content-page">
<?php while (have_posts()) : the_post(); ?>
<article <?php post_class(); ?>><h1><?php the_title(); ?></h1><?php if (has_post_thumbnail()) the_post_thumbnail('large',array('class'=>'img-fluid rounded mb-4')); ?><div><?php the_content(); ?></div></article>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
