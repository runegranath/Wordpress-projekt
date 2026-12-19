<?php
// Arkivmall för Custom Post Type: Behandlingar (/tjanster/)
get_header();
?>

<section class="section">
    <div class="container">
        <span class="section-label">Spa · Massage · Yoga</span>
        <h1>Våra behandlingar &amp; ritualer</h1>
        <p class="page-intro">Utforska vårt utbud av återhämtande upplevelser. Samtliga behandlingar inkluderar tillgång till vår vedeldade bastu och kallbad.</p>

        <?php if (have_posts()) : ?>
            <div class="grid-3">
                <?php while (have_posts()) : the_post();
                    $tid  = get_post_meta(get_the_ID(), '_polarmind_tid', true);
                    $pris = get_post_meta(get_the_ID(), '_polarmind_pris', true);
                ?>
                    <article <?php post_class('card'); ?>>
                        <div>
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="news-thumb">
                                    <?php the_post_thumbnail('medium_large'); ?>
                                </div>
                            <?php endif; ?>

                            <?php if ($tid) : ?>
                                <span class="puff-tag"><?php echo esc_html($tid); ?></span>
                            <?php endif; ?>

                            <h2><?php the_title(); ?></h2>
                            <div class="muted-text"><?php the_content(); ?></div>
                        </div>

                        <div class="treatment-footer">
                            <span class="treatment-price"><?php echo esc_html($pris ? $pris : 'Kontakta oss'); ?></span>
                            <a href="<?php echo esc_url(home_url('/bokning/?val=' . urlencode(get_the_title()))); ?>" class="btn btn-primary">
                                Boka
                            </a>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php else : ?>
            <p>Inga behandlingar har lagts till ännu. Lägg till dem under <strong>Behandlingar</strong> i wp-admin.</p>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>