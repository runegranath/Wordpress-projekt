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

// Custom Post Type: Behandlingar & Spa-ritualer
function polarmind_register_behandling_cpt()
{
    $labels = array(
        'name'               => 'Behandlingar',
        'singular_name'      => 'Behandling',
        'menu_name'          => 'Behandlingar',
        'add_new'            => 'Lägg till ny',
        'add_new_item'       => 'Lägg till ny behandling',
        'edit_item'          => 'Redigera behandling',
        'new_item'           => 'Ny behandling',
        'view_item'          => 'Visa behandling',
        'search_items'       => 'Sök behandlingar',
        'not_found'          => 'Inga behandlingar hittades',
    );

    register_post_type('behandling', array(
        'labels'       => $labels,
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => array('slug' => 'tjanster'),
        'menu_icon'    => 'dashicons-heart',
        'supports'     => array('title', 'editor', 'thumbnail', 'excerpt'),
        'show_in_rest' => true,
    ));
}
add_action('init', 'polarmind_register_behandling_cpt');

// Egna fält (Meta Box) för pris och tidsåtgång på Behandlingar
function polarmind_add_behandling_metabox()
{
    add_meta_box(
        'polarmind_behandling_details',
        'Detaljer för behandling (Pris & Tid)',
        'polarmind_render_behandling_metabox',
        'behandling',
        'side',
        'high'
    );
}
add_action('add_meta_boxes', 'polarmind_add_behandling_metabox');

// ritar ut meta-boxen med fälten för pris och tidsåtgång och ett säkerhetsfält (nonce) för att förhindra CSRF-attacker
function polarmind_render_behandling_metabox($post)
{
    wp_nonce_field('polarmind_save_behandling_meta', 'polarmind_behandling_nonce');
    $pris = get_post_meta($post->ID, '_polarmind_pris', true);
    $tid  = get_post_meta($post->ID, '_polarmind_tid', true);
?>
    <p>
        <label for="polarmind_tid"><strong>Tidsåtgång (t.ex. 60 min):</strong></label><br>
        <input type="text" id="polarmind_tid" name="polarmind_tid" value="<?php echo esc_attr($tid); ?>" style="width:100%;">
    </p>
    <p>
        <label for="polarmind_pris"><strong>Pris (t.ex. 895 kr):</strong></label><br>
        <input type="text" id="polarmind_pris" name="polarmind_pris" value="<?php echo esc_attr($pris); ?>" style="width:100%;">
    </p>
<?php
}

// Spara meta-data för Behandlingar, verify_nonce används för säkerhet
function polarmind_save_behandling_meta($post_id)
{
    if (!isset($_POST['polarmind_behandling_nonce']) || !wp_verify_nonce($_POST['polarmind_behandling_nonce'], 'polarmind_save_behandling_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    if (isset($_POST['polarmind_tid'])) {
        update_post_meta($post_id, '_polarmind_tid', sanitize_text_field($_POST['polarmind_tid']));
    }
    if (isset($_POST['polarmind_pris'])) {
        update_post_meta($post_id, '_polarmind_pris', sanitize_text_field($_POST['polarmind_pris']));
    }
}
add_action('save_post_behandling', 'polarmind_save_behandling_meta');
