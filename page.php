<?php
// Standardmall för statiska sidor och nya undersidor 
get_header();
?>

<section class="section">
    <div class="container container--narrow">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                <article <?php post_class(); ?>>
                    <span class="section-label">Polar Mind</span>
                    <h1><?php the_title(); ?></h1>

                    <?php if (has_post_thumbnail()) : ?>
                        <div class="single-featured-image">
                            <?php the_post_thumbnail('large'); ?>
                        </div>
                    <?php endif; ?>

                    <div class="entry-content card">
                        <?php the_content(); ?>
                    </div>
                </article>
        <?php endwhile;
        endif; ?>
    </div>
</section>

<?php get_footer(); ?>