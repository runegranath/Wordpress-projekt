<?php
/*
Template Name: Bokningsformulär
*/
get_header();

$booking_sent  = false;
$booking_error = '';
$preselected   = isset($_GET['val']) ? html_entity_decode(sanitize_text_field(wp_unslash($_GET['val'])), ENT_QUOTES, 'UTF-8') : '';

// Hantera inskickat formulär på serversidan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['polarmind_booking_submit'])) {
    if (!isset($_POST['polarmind_booking_nonce']) || !wp_verify_nonce($_POST['polarmind_booking_nonce'], 'polarmind_booking_action')) {
        $booking_error = 'Säkerhetsverifieringen misslyckades. Ladda om sidan och försök igen.';
    } else {
        $behandling = sanitize_text_field(wp_unslash($_POST['pm_behandling'] ?? ''));
        $datum      = sanitize_text_field(wp_unslash($_POST['pm_datum'] ?? ''));
        $tid        = sanitize_text_field(wp_unslash($_POST['pm_tid'] ?? ''));
        $namn       = sanitize_text_field(wp_unslash($_POST['pm_namn'] ?? ''));
        $epost      = sanitize_email(wp_unslash($_POST['pm_epost'] ?? ''));
        $meddelande = sanitize_textarea_field(wp_unslash($_POST['pm_meddelande'] ?? ''));

        if (empty($behandling) || empty($datum) || empty($namn) || !is_email($epost)) {
            $booking_error = 'Vänligen fyll i behandling, datum, ditt namn och en giltig e-postadress.';
        } else {
            $admin_email = get_theme_mod('polarmind_email', get_option('admin_email'));
            $subject     = "Ny bokningsförfrågan: $behandling ($datum)";
            $body        = "Behandling: $behandling\nDatum: $datum kl. $tid\nNamn: $namn\nE-post: $epost\nÖnskemål: $meddelande";
            @wp_mail($admin_email, $subject, $body);

            $booking_sent = true;
        }
    }
}

// Hämta alla publicerade behandlingar till rullgardinsmenyn
$treatments = get_posts(array(
    'post_type'      => 'behandling',
    'posts_per_page' => -1,
    'orderby'        => 'title',
    'order'          => 'ASC',
));
?>

<section class="section">
    <div class="container container--narrow">
        <span class="section-label">Boka din stund</span>
        <h1>Skicka bokningsförfrågan</h1>
        <p class="page-intro">Välj önskad behandling och dag nedan så återkommer vi med bekräftelse inom ett par timmar.</p>

        <?php if ($booking_sent) : ?>
            <div class="card booking-notice booking-notice--success" role="status">
                <h2>Tack för din förfrågan, <?php echo esc_html($namn); ?>!</h2>
                <p>Vi har tagit emot din bokningsförfrågan för <strong><?php echo esc_html($behandling); ?></strong> den <strong><?php echo esc_html($datum); ?></strong> (kl. <?php echo esc_html($tid); ?>).</p>
                <p class="muted-text">En bekräftelse skickas till <strong><?php echo esc_html($epost); ?></strong>.</p>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-secondary" style="margin-top: 1rem;">Tillbaka till startsidan</a>
            </div>
        <?php else : ?>
            <?php if ($booking_error) : ?>
                <div class="card booking-notice booking-notice--error" role="alert">
                    <p><?php echo esc_html($booking_error); ?></p>
                </div>
            <?php endif; ?>

            <form method="post" action="<?php echo esc_url(get_permalink()); ?>" class="card booking-form">
                <?php wp_nonce_field('polarmind_booking_action', 'polarmind_booking_nonce'); ?>

                <div class="form-group">
                    <label for="pm_behandling">Välj behandling *</label>
                    <select id="pm_behandling" name="pm_behandling" required>
                        <option value="">-- Välj i listan --</option>
                        <?php foreach ($treatments as $item) :
                            $pris  = get_post_meta($item->ID, '_polarmind_pris', true);
                            $label = $pris ? "{$item->post_title} ({$pris})" : $item->post_title;
                        ?>
                            <option value="<?php echo esc_attr($item->post_title); ?>" <?php selected($preselected, $item->post_title); ?>>
                                <?php echo esc_html($label); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="pm_datum">Önskat datum *</label>
                        <input type="date" id="pm_datum" name="pm_datum" required>
                    </div>
                    <div class="form-group">
                        <label for="pm_tid">Önskad tid</label>
                        <select id="pm_tid" name="pm_tid">
                            <option value="10:00">10:00 (Förmiddag)</option>
                            <option value="13:30">13:30 (Eftermiddag)</option>
                            <option value="17:00">17:00 (Kvällsritual)</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="pm_namn">Ditt namn *</label>
                        <input type="text" id="pm_namn" name="pm_namn" placeholder="För- och efternamn" required>
                    </div>
                    <div class="form-group">
                        <label for="pm_epost">E-postadress *</label>
                        <input type="email" id="pm_epost" name="pm_epost" placeholder="namn@exempel.se" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="pm_meddelande">Särskilda önskemål (valfritt)</label>
                    <textarea id="pm_meddelande" name="pm_meddelande" rows="3" placeholder="T.ex. allergier, graviditet eller önskemål om terapeut..."></textarea>
                </div>

                <button type="submit" name="polarmind_booking_submit" class="btn btn-primary">
                    Skicka bokningsförfrågan
                </button>
            </form>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>