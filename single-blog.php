

<?php
get_header();

    while (have_posts()) : the_post(); ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

            <?php
            $title = get_field('title');
            $content = get_field('content');
            $image = get_field('image');
            ?>

            
            <header class="entry-header">
                <?php if (!empty($title) && $title !== 'inserer votre titre') : ?>
                    <h1 class="entry-title"><?php echo esc_html($title); ?></h1>
                <?php else : ?>
                    <h1 class="entry-title"><?php the_title(); ?></h1>
                <?php endif; ?>
            </header>

            <!-- Affichage de l'image si elle existe -->
            <div class="entry-content">
                <?php if (!empty($image)) : ?>
                    <div class="blog-image">
                        <?php echo wp_get_attachment_image($image['ID'], $size); ?>
                    </div>
                <?php endif; ?>


                <!-- // Affichage du contenu de l'article -->
                <?php if (!empty($content)) : ?>
                    <div class="blog-content">
                        <?php echo wp_kses_post($content); ?>
                    </div>
                <?php endif; ?>
            </div>

        </article>

    <?php endwhile; ?>


<?php
get_sidebar();
get_footer();