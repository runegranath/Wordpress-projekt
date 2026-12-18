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

// 3 dynamiska puffar
function polarmind_customize_register($wp_customize)
{
    $wp_customize->add_section('polarmind_puffar_section', array(
        'title'       => __('Startsidans puffar', 'polarmind'),
        'description' => __('Redigera de tre aktuella puffarna på startsidan.', 'polarmind'),
        'priority'    => 30,
    ));

    $defaults = array(
        1 => array('tag' => 'ERBJUDANDE', 'title' => 'Vinterritual & Bastubad', 'text' => '20 % rabatt på kvällsentré inkl. varm örtdryck och tillgång till isvak.', 'link_text' => 'Läs mer & boka →', 'link_url' => '/bokning'),
        2 => array('tag' => 'NY KURSSTART', 'title' => 'Yin Yoga & Andning', 'text' => '6 veckors kvällskurs i små grupper. Inga förkunskaper krävs.', 'link_text' => 'Se kursstart →', 'link_url' => '/tjanster'),
        3 => array('tag' => 'GÅVA', 'title' => 'Digitalt Presentkort', 'text' => 'Ge bort en stund av stillhet. Gäller för samtliga behandlingar och dagspa.', 'link_text' => 'Beställ presentkort →', 'link_url' => '/kontakt'),
    );

    for ($i = 1; $i <= 3; $i++) {
        // Etikett, sanering med sanitize_text_field för säkerhet
        $wp_customize->add_setting("puff_{$i}_tag", array('default' => $defaults[$i]['tag'], 'sanitize_callback' => 'sanitize_text_field'));
        $wp_customize->add_control("puff_{$i}_tag", array('label' => "Puff $i – Etikett", 'section' => 'polarmind_puffar_section', 'type' => 'text'));

        // Rubrik
        $wp_customize->add_setting("puff_{$i}_title", array('default' => $defaults[$i]['title'], 'sanitize_callback' => 'sanitize_text_field'));
        $wp_customize->add_control("puff_{$i}_title", array('label' => "Puff $i – Rubrik", 'section' => 'polarmind_puffar_section', 'type' => 'text'));

        // Beskrivning
        $wp_customize->add_setting("puff_{$i}_text", array('default' => $defaults[$i]['text'], 'sanitize_callback' => 'sanitize_textarea_field'));
        $wp_customize->add_control("puff_{$i}_text", array('label' => "Puff $i – Beskrivning", 'section' => 'polarmind_puffar_section', 'type' => 'textarea'));

        // Länktext
        $wp_customize->add_setting("puff_{$i}_link_text", array('default' => $defaults[$i]['link_text'], 'sanitize_callback' => 'sanitize_text_field'));
        $wp_customize->add_control("puff_{$i}_link_text", array('label' => "Puff $i – Länktext", 'section' => 'polarmind_puffar_section', 'type' => 'text'));

        // Länkadress
        $wp_customize->add_setting("puff_{$i}_link_url", array('default' => $defaults[$i]['link_url'], 'sanitize_callback' => 'esc_url_raw'));
        $wp_customize->add_control("puff_{$i}_link_url", array('label' => "Puff $i – Länk-URL", 'section' => 'polarmind_puffar_section', 'type' => 'text'));
    }
}
add_action('customize_register', 'polarmind_customize_register');
