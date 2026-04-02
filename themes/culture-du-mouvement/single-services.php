<?php
/* Template Name: Figma Services Layout */


/**
 * The template for displaying Service custom posts
 *
 * @package la_culture_du_mouvement
 */

get_header();
?>



<main id="primary" class="site-main">
    <div class="services-wrapper">
        <?php 
        // We loop through your 3 sets of ACF fields
        for ($i = 1; $i <= 3; $i++) : 
            $title = get_field("service_{$i}_titre");
            $image = get_field("service_{$i}_image");
            $text  = get_field("service_{$i}_texte");

            if ($title) : ?>
                <div class="service-card">
                    <h2><?php echo esc_html($title); ?></h2>
                    
                    <?php if ($image) : ?>
                        <?php echo wp_get_attachment_image($image, 'large'); ?>
                    <?php endif; ?>

                    <p><?php echo esc_html($text); ?></p>
                </div>
            <?php endif; 
        endfor; ?>
    </div>
</main>

<?php
get_footer();