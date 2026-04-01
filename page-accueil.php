<?php get_header(); ?>

<main>


<section class="post1">
    <?php
    $query = new WP_Query(array(
        'post_type' => 'accueil',
        'p' => 191
    ));

    if ($query->have_posts()):
        while ($query->have_posts()):
            $query->the_post();
            ?>
            <div class="hero-wrapper">
                <div class="hero-image-container">
                    <?php if (has_post_thumbnail()) { the_post_thumbnail('full'); } ?>
                </div>

                <div class="hero-content">
                    <h1 class="overlay-title">
                        BOUGER MIEUX,<br>
                        COMPRENDRE SON CORPS,<br>
                        PERFORMER DURABLEMENT
                    </h1>
                </div>
            </div>
            <?php
        endwhile;
    else:
        echo '<p>Post 191 not found</p>';
    endif;
    wp_reset_postdata();
    ?>
</section>

<section class="post2">
    <?php
    $query = new WP_Query(array(
        'post_type' => 'accueil',
        'p' => 198
    ));

if ($query->have_posts()):
        while ($query->have_posts()):
            $query->the_post();
            ?>
            <div class="culture-section-wrapper">
                <div class="venn-diagram-bg"></div>
                
                <div class="culture-content-render">
                    <?php the_content(); ?>
                </div>
            </div>
            <?php
        endwhile;
    endif;
    wp_reset_postdata();
    ?>
</section>


<section class="post3">
    <?php
    $query = new WP_Query(array(
        'post_type' => 'accueil',
        'p' => 200
    ));

    if ($query->have_posts()):
        while ($query->have_posts()):
            $query->the_post();
            ?>
            <div class="post3-banner">
                <?php if (has_post_thumbnail()) { the_post_thumbnail('full', ['class' => 'post3-img']); } ?>
                <div class="post3-overlay"></div>
                <h1 class="post3-title">LES VALEURS DE LA CULTURE DU MOUVEMENT</h1>
            </div>
            <?php
        endwhile;
    endif;
    wp_reset_postdata();
    ?>
</section>


   

</main>

<?php get_footer(); ?>