<?php get_header();  ?>

<main>
    <?php
    // Only show the main loop on blog/home/archive/search views.
    if (is_home() || is_archive() || is_search()) {
        if (have_posts()) :
            while (have_posts()) : the_post(); ?>
                <article>
                    <h2><?php the_title(); ?></h2>
                    <div><?php the_content(); ?></div>
                </article>
    <?php endwhile;
        else :
            echo "<p>Aucun contenu trouvé.</p>";
        endif;
    }
    ?>
</main>

<?php get_footer(); ?>