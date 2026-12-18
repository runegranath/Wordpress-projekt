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

        <div class="grid-3">
            <?php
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
        </div>
    </div>
</section>

<?php get_footer(); ?>