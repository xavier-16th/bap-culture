<?php
get_header();

// --- SYSTÈME DE VUES PAR VISITEUR UNIQUE (SESSION) ---
$post_id = get_the_ID();
if (!session_id()) {
    session_start();
}
$session_key = 'vue_article_' . $post_id;

if (!isset($_SESSION[$session_key])) {
    $count = get_field('nombre_de_vues', $post_id);
    $count = $count ? (int)$count : 0;
    $count++;
    update_field('nombre_de_vues', $count, $post_id);
    $_SESSION[$session_key] = true;
}
?>

<main class="single-post-container">

    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

            <article class="post-detail">

                <div class="post-navigation">
                    <a href="<?php echo site_url('/blog'); ?>" class="back-link">
                        ‹ Retour
                    </a>
                </div>

                <div class="post-card-wrapper">
                    <header class="post-header">
                        <div class="post-header-top">
                            <h1 class="post-title"><?php the_title(); ?></h1>
                            <span class="meta-date"><?php echo get_the_date('j F Y'); ?></span>
                        </div>
                    </header>

                    <div class="post-banner">
                        <?php
                        $image = get_field('image_de_couverture');
                        if ($image) {
                            echo wp_get_attachment_image($image, 'full');
                        } else {
                            echo '<div class="placeholder-grey"></div>';
                        }
                        ?>
                    </div>

                    <div class="post-card-content">
                        <div class="post-excerpt">
                            <?php
                            $description = get_field('description_courte');
                            if ($description) {
                                echo $description;
                            }
                            ?>
                        </div>

                        <div class="post-main-content">
                            <?php
                            $article_content = get_field('contenu_detaille');
                            if ($article_content) :
                                echo $article_content;
                            else :
                                echo '<p>Le contenu de cet article est en cours de rédaction...</p>';
                            endif;
                            ?>
                        </div>
                    </div>

                    <footer class="post-footer">
                        <div class="share-box">
                            <a href="#" class="social-btn-icon">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/instagram.png" alt="Instagram">
                            </a>
                            <a href="#" class="social-btn-icon">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/tiktok.png" alt="TikTok">
                            </a>
                            <a href="#" class="social-btn-icon">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/copie.png" alt="Copier">
                            </a>
                        </div>
                    </footer>
                </div>

            </article>

            <section class="related-posts">
                <div class="related-header">
                    <h3>Autres blog</h3>
                    <p>D’autres blog qui pourraient vous intéresser</p>
                </div>

                <div class="related-grid">
                    <?php
                    $current_post_id = get_the_ID();
                    $args = array(
                        'post_type'      => 'post',
                        'posts_per_page' => 3,
                        'post__not_in'   => array($current_post_id),
                        'orderby'        => 'rand'
                    );

                    $related_query = new WP_Query($args);

                    if ($related_query->have_posts()) :
                        while ($related_query->have_posts()) : $related_query->the_post(); ?>

                            <div class="related-item">
                                <a href="<?php the_permalink(); ?>">
                                    <div class="related-image">
                                        <?php
                                        $rel_image = get_field('image_de_couverture');
                                        if ($rel_image) {
                                            echo wp_get_attachment_image($rel_image, 'medium');
                                        } else {
                                            echo '<div class="placeholder-grey"></div>';
                                        }
                                        ?>
                                    </div>
                                    <h4><?php the_title(); ?></h4>
                                </a>
                            </div>

                        <?php endwhile;
                        wp_reset_postdata();
                    else : ?>
                        <p>Aucun autre article pour le moment.</p>
                    <?php endif; ?>
                </div>
            </section>

    <?php endwhile;
    endif; ?>

</main>

<?php get_footer(); ?>