<?php
// Mall för nyhetsarkiv / bloggsida (home.php)
get_header();
?>

<section class="section">
    <div class="container">
        <span class="section-label">Nyheter &amp; Retreats</span>
        <h1>Senaste nytt från Polar Mind</h1>
        <p class="page-intro">Här delar vi inspiration kring återhämtning, kommande retreats, kursstarter och nyheter från vårt spa.</p>

        <?php if (have_posts()) : ?>
            <div class="grid-3">
                <?php while (have_posts()) : the_post(); ?>
                    <article <?php post_class('card'); ?>>
                        <div>
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="news-thumb">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail('medium_large'); ?>
                                    </a>
                                </div>
                            <?php endif; ?>

                            <div class="news-meta">
                                <?php echo get_the_date(); ?> · Av <?php the_author(); ?>
                            </div>

                            <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                            <p class="muted-text"><?php echo wp_trim_words(get_the_excerpt(), 20);  ?></p>
                        </div>

                        <a href="<?php the_permalink(); ?>" class="puff-link">Läs hela inlägget →</a>
                    </article>
                <?php endwhile; ?>
            </div>

            <!-- Paginering om det finns många nyheter -->
            <div class="pagination-wrap">
                <?php
                the_posts_pagination(array(
                    'prev_text' => '← Föregående',
                    'next_text' => 'Nästa →',
                ));
                ?>
            </div>
        <?php else : ?>
            <p>Inga nyhetsinlägg har publicerats ännu.</p>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>