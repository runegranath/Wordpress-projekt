<?php
// Obligatorisk reservmall för temat
get_header();
?>

<section class="section">
    <div class="container">
        <!-- Loop för att visa inlägg om sådana finns, med artikelkort, länk, titel och utdrag -->
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                <article <?php post_class('card'); ?> style="margin-bottom: 1.5rem;">
                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <div><?php the_excerpt(); ?></div>
                </article>
            <?php endwhile; ?>

            <!-- Reservmeddelande om inga inlägg eller sidor hittades -->
        <?php else : ?>
            <p>Inget innehåll hittades ännu.</p>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>