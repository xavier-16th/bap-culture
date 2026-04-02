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
                <div class="culture-logo-title">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/Logo.png" alt="Logo" class="culture-logo">
                    <h2 class="culture-title">LA CULTURE<br>DU MOUVEMENT</h2>
                </div>
                
                <div class="culture-content-render">
                    <?php 
                    $content = get_the_content();
                    // Extract only the paragraph
                    if (preg_match_all('/<p class="has-text-align-center"[^>]*>(.*?)<\/p>/s', $content, $p_matches)) {
                        foreach ($p_matches[0] as $p_tag) {
                            echo $p_tag;
                        }
                    }
                    ?>
                    <div class="culture-btn-wrap">
                        <a href="<?php echo esc_url(home_url('/mes-service')); ?>" class="culture-btn">Mes services</a>
                    </div>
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

<section class="post4">
    <?php
    $query = new WP_Query(array(
        'post_type' => 'accueil',
        'p' => 263
    ));

    if ($query->have_posts()):
        while ($query->have_posts()):
            $query->the_post();
            ?>
            <div class="post4-grid">
                <?php
                $images = get_attached_media('image');
                // Fallback: parse content for image blocks
                $content = get_the_content();
                preg_match_all('/<img[^>]+src=["\']([^"\']+)["\'][^>]*>/i', $content, $matches);
                
                $labels = array(
                    'RELAXER LE CORPS ET L\'ESPRIT',
                    'FORTIFIER LE CORPS',
                    'SOULAGER LES DOULEURS'
                );

                $descriptions = array(
                    'Relâchez les tensions, respirez profondément et retrouvez un état de calme et d\'équilibre.',
                    'Renforcez vos muscles, améliorez votre stabilité et développez une force utile au quotidien.',
                    'Réduisez les inconforts, améliorez votre mobilité et bougez sans douleur au quotidien.'
                );
                
                if (!empty($matches[0])) {
                    foreach ($matches[0] as $index => $img_tag) {
                        $label = isset($labels[$index]) ? $labels[$index] : '';
                        $desc = isset($descriptions[$index]) ? $descriptions[$index] : '';
                        ?>
                        <div class="post4-item">
                            <div class="post4-card">
                                <?php echo $img_tag; ?>
                                <div class="post4-card__overlay"></div>
                                <h3 class="post4-card__title"><?php echo esc_html($label); ?></h3>
                            </div>
                            <p class="post4-card__desc"><?php echo esc_html($desc); ?></p>
                        </div>
                        <?php
                    }
                }
                ?>
            </div>
            <?php
        endwhile;
    endif;
    wp_reset_postdata();
    ?>
</section>
   
<section class="post5">
    <?php
    $query = new WP_Query(array(
        'post_type' => 'accueil',
        'p' => 264
    ));

    if ($query->have_posts()):
        while ($query->have_posts()):
            $query->the_post();
            ?>
            <div class="post5-banner">
                <?php
                $content = get_the_content();
                // Extract image from content for background
                if (preg_match('/<img[^>]+src=["\']([^"\']+)["\'][^>]*>/i', $content, $img_match)) {
                    echo '<img src="' . esc_url($img_match[1]) . '" alt="" class="post5-img">';
                }
                ?>
                <div class="post5-overlay"></div>
                <div class="post5-banner__content">
                    <?php
                    // Extract h2 heading
                    if (preg_match('/<h2[^>]*>(.*?)<\/h2>/s', $content, $h2_match)) {
                        echo '<h2 class="post5-title">' . $h2_match[1] . '</h2>';
                    }
                    // Extract paragraph text
                    if (preg_match_all('/<p[^>]*>(.*?)<\/p>/s', $content, $p_matches)) {
                        echo '<div class="post5-text">';
                        foreach ($p_matches[0] as $p_tag) {
                            echo $p_tag;
                        }
                        echo '</div>';
                    }
                    ?>
                    <a href="<?php echo esc_url(home_url('/a-propos')); ?>" class="post5-btn">A propos</a>
                </div>
            </div>
            <?php
        endwhile;
    endif;
    wp_reset_postdata();
    ?>
</section>

<section class="post6">
    <?php
    $query = new WP_Query(array(
        'post_type' => 'accueil',
        'p' => 267
    ));

    if ($query->have_posts()):
        while ($query->have_posts()):
            $query->the_post();
            ?>
            <div class="post6-wrapper">
                <div class="post6-icon">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/mingcute_calendar-fill.png" alt="Calendrier" width="48" height="48">
                </div>
                <?php the_content(); ?>
                <a href="<?php echo esc_url(home_url('/me-contacter')); ?>" class="post6-btn">Prendre RDV</a>
            </div>
            <?php
        endwhile;
    endif;
    wp_reset_postdata();
    ?>
</section>

</main>

<?php get_footer(); ?>