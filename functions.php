<?php

if (!defined('ABSPATH')) {
    exit;
}

/* ==================================================
   SUPPORTS DU THÈME
================================================== */
function portfolio_theme_supports() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ]);
}
add_action('after_setup_theme', 'portfolio_theme_supports');

/* ==================================================
   CHARGEMENT DES ASSETS (CSS / JS)
================================================== */
function portfolio_enqueue_assets() {

    /* CSS principal */
    wp_enqueue_style(
        'portfolio-main-style',
        get_template_directory_uri() . '/assets/css/main.css',
        [],
        filemtime(get_template_directory() . '/assets/css/main.css')
    );

}
add_action('wp_enqueue_scripts', 'portfolio_enqueue_assets');

/* ==================================================
   CUSTOM POST TYPES – PORTFOLIO
================================================== */
function portfolio_register_cpt() {

    // Graphique
    register_post_type('graphique', [
        'labels' => [
            'name' => 'Graphique',
            'singular_name' => 'Projet graphique',
        ],
        'public' => true,
        'menu_icon' => 'dashicons-art',
        'supports' => ['title', 'editor', 'thumbnail'],
        'has_archive' => true,
        'rewrite' => ['slug' => 'graphique'],
        'show_in_rest' => true,
    ]);

    // Audiovisuel
    register_post_type('audiovisuel', [
        'labels' => [
            'name' => 'Audiovisuel',
            'singular_name' => 'Projet audiovisuel',
        ],
        'public' => true,
        'menu_icon' => 'dashicons-video-alt3',
        'supports' => ['title', 'editor', 'thumbnail'],
        'has_archive' => true,
        'rewrite' => ['slug' => 'audiovisuel'],
        'show_in_rest' => true,
    ]);

}
add_action('init', 'portfolio_register_cpt');

function charger_mes_styles() {
    // Charge le fichier style.css qui est à la racine du thème
    wp_enqueue_style( 'style-principal', get_stylesheet_uri() );
}
add_action( 'wp_enqueue_scripts', 'charger_mes_styles' );