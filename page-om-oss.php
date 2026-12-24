<?php
/*
Template Name: Om oss & Team
*/
get_header();
?>

<section class="section">
    <div class="container">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                <div class="split-grid" style="margin-bottom: 4.5rem;">
                    <div>
                        <span class="section-label">Om Polar Mind</span>
                        <h1><?php the_title(); ?></h1>
                        <div class="entry-content">
                            <?php the_content(); ?>
                        </div>
                    </div>
                    <div class="split-media">
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('large'); ?>
                        <?php else : ?>
                            <span>Lägg till en Utvald bild på sidan Om oss i wp-admin</span>
                        <?php endif; ?>
                    </div>
                </div>
        <?php endwhile;
        endif; ?>

        <!-- NYCKELPERSONER & KONTAKTUPPGIFTER -->
        <span class="section-label">Vårt team</span>
        <h2>Möt våra nyckelpersoner</h2>
        <p class="page-intro">Våra erfarna terapeuter, instruktörer och värdar guidar dig till trygg återhämtning.</p>

        <?php
        $team_query = new WP_Query(array(
            'post_type'      => 'team',
            'posts_per_page' => -1,
            'orderby'        => 'date',
            'order'          => 'ASC',
        ));
        ?>

        <div class="grid-3">
            <?php if ($team_query->have_posts()) : ?>
                <?php while ($team_query->have_posts()) : $team_query->the_post();
                    $initials = get_post_meta(get_the_ID(), '_polarmind_team_initials', true);
                    $role     = get_post_meta(get_the_ID(), '_polarmind_team_role', true);
                    $email    = get_post_meta(get_the_ID(), '_polarmind_team_email', true);
                    $phone    = get_post_meta(get_the_ID(), '_polarmind_team_phone', true);

                    if (empty($initials)) {
                        $initials = mb_substr(get_the_title(), 0, 2);
                    }
                ?>
                    <article class="card team-card">
                        <div>
                            <div class="team-avatar" aria-hidden="true"><?php echo esc_html(strtoupper($initials)); ?></div>
                            <?php if ($role) : ?>
                                <span class="puff-tag"><?php echo esc_html($role); ?></span>
                            <?php endif; ?>
                            <h3><?php the_title(); ?></h3>
                            <div class="muted-text"><?php the_content(); ?></div>
                        </div>
                        <div class="team-contact">
                            <?php if ($email) : ?>
                                <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a><br>
                            <?php endif; ?>
                            <?php if ($phone) : ?>
                                <span>Tel: <?php echo esc_html($phone); ?></span>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endwhile;
                wp_reset_postdata(); ?>
            <?php else : ?>
                <?php
                // Fallback tills nyckelpersoner lagts in i wp-admin
                $team = array(
                    array(
                        'initials' => 'AL',
                        'role'     => 'Spa-chef & Grundare',
                        'name'     => 'Astrid Lindqvist',
                        'bio'      => 'Ansvarar för verksamheten, våra basturitualer och företagsbokningar.',
                        'email'    => 'astrid@polarmind.se',
                        'phone'    => '060-12 34 51',
                    ),
                    array(
                        'initials' => 'ES',
                        'role'     => 'Huvudinstruktör Yoga & Andning',
                        'name'     => 'Elias Sjöberg',
                        'bio'      => 'Certifierad Yin- och Hathayogalärare med fokus på stresshantering och kallbad.',
                        'email'    => 'elias@polarmind.se',
                        'phone'    => '060-12 34 52',
                    ),
                    array(
                        'initials' => 'MN',
                        'role'     => 'Leg. Massageterapeut',
                        'name'     => 'Maja Nyström',
                        'bio'      => 'Specialiserad på djupgående aromamassage och idrottsmassage med nordiska oljor.',
                        'email'    => 'maja@polarmind.se',
                        'phone'    => '060-12 34 53',
                    ),
                );

                foreach ($team as $member) :
                ?>
                    <article class="card team-card">
                        <div>
                            <div class="team-avatar" aria-hidden="true"><?php echo esc_html($member['initials']); ?></div>
                            <span class="puff-tag"><?php echo esc_html($member['role']); ?></span>
                            <h3><?php echo esc_html($member['name']); ?></h3>
                            <p class="muted-text"><?php echo esc_html($member['bio']); ?></p>
                        </div>
                        <div class="team-contact">
                            <a href="mailto:<?php echo esc_attr($member['email']); ?>"><?php echo esc_html($member['email']); ?></a><br>
                            <span>Tel: <?php echo esc_html($member['phone']); ?></span>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>