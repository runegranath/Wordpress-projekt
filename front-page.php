<?php
// Mall för startsidan
get_header();

// Dynamisk herobild
$hero_bg_style = '';

// full size för högupplöst bild, gradient overlay för bättre kontrast mot texten, esc_url tvättar URL:en för säkerhet
// \' används för att undvika problem med enkla citationstecken i URL:en och punkter för att konkatenera strängen korrekt
if (has_post_thumbnail()) {
    $hero_img_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
    $hero_bg_style = 'style="background-image: linear-gradient(90deg, rgba(19, 26, 29, 0.88) 0%, rgba(19, 26, 29, 0.52) 45%, rgba(19, 26, 29, 0.12) 75%, rgba(19, 26, 29, 0.05) 100%), url(\'' . esc_url($hero_img_url) . '\');"';
}
?>

<!-- HERO-SEKTION -->
<section class="hero" <?php echo $hero_bg_style; ?>>
    <div class="container">
        <div class="hero-content">
            <h1>Polar Mind</h1>
            <p>Det norra hälsocentrumet</p>
            <div class="hero-actions">
                <a href="<?php echo esc_url(home_url('/bokning')); ?>" class="btn btn-primary">Boka upplevelse</a>
                <a href="<?php echo esc_url(get_post_type_archive_link('behandling') ?: home_url('/tjanster')); ?>" class="btn btn-secondary">Våra behandlingar</a>
            </div>
        </div>
    </div>
</section>

<!-- Luftig citat- & inspirationssektion -->
<section class="oasis-motto-section" style="background-image: url('<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/timber-pattern.webp');">
    <div class="container">
        <div class="motto-content">
            <span class="motto-badge">NORDISK FILOSOFI</span>

            <p class="motto-text">
                En oas av välmående och nordisk design vid vattnets kant, där vedeldad bastu möter arktisk kyla och rofylld återhämtning.
            </p>

            <div class="motto-divider">
                <span class="dot"></span>
                <span class="line"></span>
                <span class="dot"></span>
            </div>
        </div>
    </div>
</section>

<!-- 3 DYNAMISKA PUFFAR (VIA utseende -> anpassa), just en for-loop för att vi har exakt 3 puffar,
 satt default-puffar för att undvika valideringsfel  -->
<section class="section" aria-labelledby="puffar-heading">
    <div class="container">
        <span class="section-label">Aktuellt just nu</span>
        <h2 id="puffar-heading">Utvalda upplevelser &amp; erbjudanden</h2>

        <div class="grid-3">
            <?php
            $default_puffs = array(
                1 => array('tag' => 'ERBJUDANDE', 'title' => 'Vinterritual & Bastubad', 'text' => '20 % rabatt på kvällsentré inkl. varm örtdryck och tillgång till isvak.', 'link_text' => 'Läs mer & boka →', 'link_url' => '/bokning'),
                2 => array('tag' => 'NY KURSSTART', 'title' => 'Yin Yoga & Andning', 'text' => '6 veckors kvällskurs i små grupper. Inga förkunskaper krävs.', 'link_text' => 'Se kursstart →', 'link_url' => '/tjanster'),
                3 => array('tag' => 'GÅVA', 'title' => 'Digitalt Presentkort', 'text' => 'Ge bort en stund av stillhet. Gäller för samtliga behandlingar och dagspa.', 'link_text' => 'Beställ presentkort →', 'link_url' => '/kontakt'),
            );

            for ($i = 1; $i <= 3; $i++) :
                $tag       = get_theme_mod("puff_{$i}_tag", $default_puffs[$i]['tag']);
                $title     = get_theme_mod("puff_{$i}_title", $default_puffs[$i]['title']);
                $text      = get_theme_mod("puff_{$i}_text", $default_puffs[$i]['text']);
                $link_text = get_theme_mod("puff_{$i}_link_text", $default_puffs[$i]['link_text']);
                $link_url  = get_theme_mod("puff_{$i}_link_url", $default_puffs[$i]['link_url']);
                $card_class = ($i === 1) ? 'card puff-card puff-card--highlight' : 'card puff-card';
            ?>
                <article class="<?php echo esc_attr($card_class); ?>">
                    <div>
                        <?php if ($tag) : ?><span class="puff-tag"><?php echo esc_html($tag); ?></span><?php endif; ?>
                        <?php if ($title) : ?><h3><?php echo esc_html($title); ?></h3><?php endif; ?>
                        <?php if ($text) : ?><p><?php echo esc_html($text); ?></p><?php endif; ?>
                    </div>
                    <a href="<?php echo esc_url(home_url($link_url)); ?>" class="puff-link">
                        <?php echo esc_html($link_text); ?>
                    </a>
                </article>
            <?php endfor; ?>
        </div>
    </div>
</section>

<!-- DYNAMISK FÖRETAGSPRESENTATION (FRÅN STARTSIDAN I WP-ADMIN) -->
<section class="section" aria-labelledby="filosofi-heading">
    <div class="container split-grid">
        <div class="split-media">
            <?php
            $about_img = get_theme_mod('polarmind_about_image');
            if ($about_img) : ?>
                <img src="<?php echo esc_url($about_img); ?>" alt="Stämningsbild från Polar Mind spa">
            <?php elseif (has_post_thumbnail()) : ?>
                <?php the_post_thumbnail('large', array('alt' => 'Stämningsbild från Polar Mind spa')); ?>
            <?php else : ?>
                <span>Lägg till en bild i Customizer eller som Utvald bild på Startsidan</span>
            <?php endif; ?>
        </div>
        <div>
            <span class="section-label">Vår filosofi</span>
            <h2 id="filosofi-heading">Balansen mellan eld och is</h2>
            <?php
            if (have_posts()) :
                while (have_posts()) : the_post();
                    the_content();
                endwhile;
            endif;
            ?>
            <a href="<?php echo esc_url(home_url('/om-oss')); ?>" class="btn btn-secondary">Möt vårt team</a>
        </div>
    </div>
</section>

<!-- SENASTE NYHETERNA (WP_QUERY: 3 SENASTE INLÄGGEN) -->
<section class="section" aria-labelledby="nyheter-heading">
    <div class="container">
        <span class="section-label">Nyheter &amp; inspiration</span>
        <h2 id="nyheter-heading">Senaste nytt från studion</h2>

        <div class="grid-3">
            <?php
            $latest_news = new WP_Query(array(
                'post_type'      => 'post',
                'posts_per_page' => 3,
            ));

            if ($latest_news->have_posts()) :
                while ($latest_news->have_posts()) : $latest_news->the_post();
            ?>
                    <article <?php post_class('card'); ?>>
                        <div>
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="news-thumb">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail('medium_large'); ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                            <div class="news-meta"><?php echo get_the_date(); ?></div>
                            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                            <p style="color: var(--text-muted); font-size: 0.925rem;"><?php echo wp_trim_words(get_the_excerpt(), 18); ?></p>
                        </div>
                        <a href="<?php the_permalink(); ?>" class="puff-link">Läs artikeln →</a>
                    </article>
                <?php
                endwhile;
                wp_reset_postdata();
            else :
                ?>
                <p>Inga nyheter publicerade ännu.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>