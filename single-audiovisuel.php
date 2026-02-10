<?php get_header(); ?>

<article class="single-project">
<h1><?php the_title(); ?></h1>
<?php the_post_thumbnail('full'); ?>
<div class="content">
<?php the_content(); ?>
</div>
</article>

<?php get_footer(); ?>