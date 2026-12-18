<?php
// Mall för enskilt nyhetsinlägg (single.php)
get_header();
?>

<section class="section">
    <div class="container container--narrow">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                <article <?php post_class('single-article'); ?>>
                    <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts')) ?: home_url('/nyheter')); ?>" class="back-link">
                        ← Tillbaka till alla nyheter
                    </a>

                    <div class="news-meta" style="margin-top: 1.25rem;">
                        Publicerad <?php echo get_the_date(); ?> · Av <?php the_author(); ?>
                        <?php if (has_category()) : ?> · <?php the_category(', '); ?><?php endif; ?>
                    </div>

                    <h1><?php the_title(); ?></h1>

                    <?php if (has_post_thumbnail()) : ?>
                        <div class="single-featured-image">
                            <?php the_post_thumbnail('large'); ?>
                        </div>
                    <?php endif; ?>

                    <div class="entry-content">
                        <?php the_content(); ?>
                    </div>
                </article>
        <?php endwhile;
        endif; ?>
    </div>
</section>

<?php get_footer(); ?>