<?php get_header(); ?>

<div class="container" style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    
    <h1>Portfolio Graphisme</h1>

    <div class="portfolio-grid"> <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
            
            <a href="<?php the_permalink(); ?>" class="portfolio-item">
                
                <?php if ( has_post_thumbnail() ) : ?>
                    <img src="<?php the_post_thumbnail_url('medium_large'); ?>" class="portfolio-thumbnail" alt="<?php the_title(); ?>">
                <?php endif; ?>

                <div class="portfolio-content">
                    <h2 class="portfolio-title"><?php the_title(); ?></h2>
                    <div class="portfolio-excerpt">
                        <?php the_excerpt(); ?>
                    </div>
                </div>
            </a>

        <?php endwhile; endif; ?>
        
    </div>

</div>

<?php get_footer(); ?>