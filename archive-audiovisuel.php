<?php get_header(); ?>

<h1><?php post_type_archive_title(); ?></h1>

<?php if (have_posts()) :
    while (have_posts()) : the_post();
        get_template_part('template-parts/project-card');
    endwhile;
endif; ?>

<?php get_footer(); ?>
