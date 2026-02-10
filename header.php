<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <?php wp_head(); ?> 
</head>

<body <?php body_class(); ?>>

<header class="site-header">
    <div class="header-container">
        
        <div class="logo">
            <a href="<?php echo home_url(); ?>">
                <?php bloginfo('name'); ?>
            </a>
        </div>

        <nav class="main-navigation">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'menu-principal',
                'menu_id'        => 'primary-menu',
                'container'      => false,
                'menu_class'     => 'nav-menu',
                'fallback_cb'    => false // N'affiche rien si pas de menu assigné
            ) );
            ?>
        </nav>

    </div>
</header>
<div class="site-content">

</div> <footer class="site-footer" style="text-align: center; padding: 20px; border-top: 1px solid #ddd; margin-top: 50px;">
    <p>&copy; <?php echo date('Y'); ?> - <?php bloginfo('name'); ?> - Portfolio Étudiant</p>
</footer>

<?php wp_footer(); ?>

</body>
</html>