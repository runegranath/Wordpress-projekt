<?php

/**
 * Temafunktioner för Polar Mind – Spa & Hälsocenter
 */

if (!defined('ABSPATH')) { // Säkerställ att filen inte kan nås direkt
    exit;
}

// Registrera temastöd
function polarmind_theme_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    // Registrera huvudmeny och sidfotsmeny
    register_nav_menus(array(
        'primary' => __('Huvudmeny', 'polarmind'),
        'footer'  => __('Sidfotsmeny', 'polarmind'),
    ));
}
add_action('after_setup_theme', 'polarmind_theme_setup');

// Ladda in Google Fonts och temats stilmall
function polarmind_enqueue_assets()
{
    wp_enqueue_style(
        'polarmind-google-fonts',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'polarmind-style',
        get_stylesheet_uri(),
        array('polarmind-google-fonts'),
        wp_get_theme()->get('Version')
    );
}
add_action('wp_enqueue_scripts', 'polarmind_enqueue_assets');
