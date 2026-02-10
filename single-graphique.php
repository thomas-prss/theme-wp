<?php get_header(); ?>

<?php while ( have_posts() ) : the_post(); ?>

    <article class="single-portfolio-container"> <h1 class="single-title"><?php the_title(); ?></h1>
        
        <div class="single-content">
            <?php the_content(); ?>
        </div>
        
        <p style="margin-top:40px;">
            <a href="<?php echo get_post_type_archive_link('audiovisuel'); ?>">← Retour aux projets audiovisuels</a>
        </p>

    </article>

<?php endwhile; ?>

<?php get_footer(); ?>