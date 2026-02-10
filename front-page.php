<?php get_header(); ?>

<section class="portfolio-section">
    <h2>Graphique</h2>

    <?php
    $graphique = new WP_Query([
        'post_type' => 'graphique',
        'posts_per_page' => 3
    ]);

    if ($graphique->have_posts()) :
        while ($graphique->have_posts()) : $graphique->the_post();
            get_template_part('template-parts/project-card');
        endwhile;
        wp_reset_postdata();
    endif;
    ?>
</section>

<section class="portfolio-section">
    <h2>Audiovisuel</h2>

    <?php
    $audiovisuel = new WP_Query([
        'post_type' => 'audiovisuel',
        'posts_per_page' => 3
    ]);

    if ($audiovisuel->have_posts()) :
        while ($audiovisuel->have_posts()) : $audiovisuel->the_post();
            get_template_part('template-parts/project-card');
        endwhile;
        wp_reset_postdata();
    endif;
    ?>
</section>

<?php get_footer(); ?>
