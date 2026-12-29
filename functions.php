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

// 3 dynamiska puffar + kontaktuppgifter & öppettider i sidfoten
function polarmind_customize_register($wp_customize)
{
    // --- Sektion 1: Startsidans puffar ---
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

    // --- Sektion 2: Kontaktuppgifter & Öppettider (Sidfot) ---
    $wp_customize->add_section('polarmind_contact_section', array(
        'title'       => __('Kontaktuppgifter & Öppettider', 'polarmind'),
        'description' => __('Hantera adress, kontaktvägar och öppettider som visas i sidfoten.', 'polarmind'),
        'priority'    => 35,
    ));

    $contact_fields = array(
        'polarmind_address' => array(
            'label'   => 'Besöksadress',
            'default' => 'Norra Kajen 14, 852 31 Sundsvall',
            'type'    => 'text',
        ),
        'polarmind_email' => array(
            'label'   => 'E-postadress',
            'default' => 'hej@polarmind.se',
            'type'    => 'email',
        ),
        'polarmind_phone' => array(
            'label'   => 'Telefonnummer',
            'default' => '060-12 34 56',
            'type'    => 'text',
        ),
        'polarmind_hours_weekdays' => array(
            'label'   => 'Öppettider (Vardagar)',
            'default' => 'Mån–Fre: 09:00 – 21:00',
            'type'    => 'text',
        ),
        'polarmind_hours_weekend' => array(
            'label'   => 'Öppettider (Helger)',
            'default' => 'Lör–Sön: 10:00 – 20:00',
            'type'    => 'text',
        ),
    );

    // foreach då vi inte vet hur många fält som kan komma att läggas till i framtiden
    foreach ($contact_fields as $id => $field) {
        $sanitize = ($field['type'] === 'email') ? 'sanitize_email' : 'sanitize_text_field';

        $wp_customize->add_setting($id, array(
            'default'           => $field['default'],
            'sanitize_callback' => $sanitize,
        ));

        $wp_customize->add_control($id, array(
            'label'   => $field['label'],
            'section' => 'polarmind_contact_section',
            'type'    => $field['type'],
        ));
    }

    // --- Sektion 3: Bild i Vår filosofi-sektionen ---
    $wp_customize->add_section('polarmind_filosofi_section', array(
        'title'       => __('Startsidans filosofibild', 'polarmind'),
        'description' => __('Välj bild som visas bredvid texten "Balansen mellan eld och is" på startsidan.', 'polarmind'),
        'priority'    => 32,
    ));

    $wp_customize->add_setting('polarmind_about_image', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'polarmind_about_image', array(
        'label'   => __('Bild i Vår filosofi-sektionen', 'polarmind'),
        'section' => 'polarmind_filosofi_section',
    )));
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

// --- Custom Post Type: Nyckelpersoner (Team) ---
function polarmind_register_team_cpt()
{
    register_post_type('team', array(
        'labels' => array(
            'name'          => 'Nyckelpersoner',
            'singular_name' => 'Nyckelperson',
            'add_new'       => 'Lägg till person',
            'add_new_item'  => 'Lägg till ny nyckelperson',
            'edit_item'     => 'Redigera nyckelperson',
        ),
        'public'       => true,
        'has_archive'  => false,
        'menu_icon'    => 'dashicons-groups',
        'supports'     => array('title', 'editor', 'thumbnail'),
        'show_in_rest' => true,
    ));
}
add_action('init', 'polarmind_register_team_cpt');

function polarmind_add_team_meta_box()
{
    add_meta_box(
        'polarmind_team_details',
        'Roll, Initialer & Kontaktuppgifter',
        'polarmind_team_meta_box_html',
        'team',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'polarmind_add_team_meta_box');

function polarmind_team_meta_box_html($post)
{
    wp_nonce_field('polarmind_save_team_meta', 'polarmind_team_nonce');
    $initials = get_post_meta($post->ID, '_polarmind_team_initials', true);
    $role     = get_post_meta($post->ID, '_polarmind_team_role', true);
    $email    = get_post_meta($post->ID, '_polarmind_team_email', true);
    $phone    = get_post_meta($post->ID, '_polarmind_team_phone', true);
?>
    <p>
        <label for="polarmind_team_initials"><strong>Initialer (2 bokstäver, t.ex. AL – används om ingen utvald bild laddats upp):</strong></label><br>
        <input type="text" id="polarmind_team_initials" name="polarmind_team_initials" value="<?php echo esc_attr($initials); ?>" maxlength="3" style="width: 100px;">
    </p>
    <p>
        <label for="polarmind_team_role"><strong>Roll / Titel (t.ex. Spa-chef &amp; Grundare):</strong></label><br>
        <input type="text" id="polarmind_team_role" name="polarmind_team_role" value="<?php echo esc_attr($role); ?>" class="widefat">
    </p>
    <p>
        <label for="polarmind_team_email"><strong>E-postadress:</strong></label><br>
        <input type="email" id="polarmind_team_email" name="polarmind_team_email" value="<?php echo esc_attr($email); ?>" class="widefat">
    </p>
    <p>
        <label for="polarmind_team_phone"><strong>Telefonnummer:</strong></label><br>
        <input type="text" id="polarmind_team_phone" name="polarmind_team_phone" value="<?php echo esc_attr($phone); ?>" class="widefat">
    </p>
<?php
}

function polarmind_save_team_meta($post_id)
{
    if (!isset($_POST['polarmind_team_nonce']) || !wp_verify_nonce($_POST['polarmind_team_nonce'], 'polarmind_save_team_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (isset($_POST['polarmind_team_initials'])) {
        update_post_meta($post_id, '_polarmind_team_initials', sanitize_text_field($_POST['polarmind_team_initials']));
    }
    if (isset($_POST['polarmind_team_role'])) {
        update_post_meta($post_id, '_polarmind_team_role', sanitize_text_field($_POST['polarmind_team_role']));
    }
    if (isset($_POST['polarmind_team_email'])) {
        update_post_meta($post_id, '_polarmind_team_email', sanitize_email($_POST['polarmind_team_email']));
    }
    if (isset($_POST['polarmind_team_phone'])) {
        update_post_meta($post_id, '_polarmind_team_phone', sanitize_text_field($_POST['polarmind_team_phone']));
    }
}
add_action('save_post_team', 'polarmind_save_team_meta');
