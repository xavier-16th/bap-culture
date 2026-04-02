<?php get_header(); ?>

<main>


<section class="post1">
    <?php
    $query = new WP_Query(array(
        'post_type' => 'a-propo',
        'p' => 221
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
                    <div class="hero-left">
                        <h1 class="overlay-title overlay-h1">
                            A PROPOS DE MOI
                        </h1>
                        <h2 class="overlay-title overlay-h2">
                            Lorem ipsum dolor
                        </h2>
                        <p class="overlay-text">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi.<br>
                            Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligu<br>
                            ultrices mauris. Maecenas vitae mattis tellus. Nullam quis imperdiet t amet,  <br>
                            Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien <br>
                            Maecenas vitae mattis tellus. Nullam quis imperdiet augue. Vestibulum <br>
                            non suscipit magna interdum eu. Curabitur pellentesque nibh nibh, 
                        </p>
                    </div>
                </div>
            </div>
            <?php
        endwhile;
    else:
        echo '<p>Post 221 not found</p>';
    endif;
    wp_reset_postdata();
    ?>
</section>

<section class="post2">
	<?php
	$query = new WP_Query(array(
		'post_type' => 'a-propo',
		'p' => 225 
	));

	if ($query->have_posts()):
        while ($query->have_posts()):
            $query->the_post();
            ?>
            <h5 class="apropos-section__heading"><?php the_title(); ?></h5>
            <div class="apropos-section">
                <div class="apropos-section__content">
                    <?php the_content(); ?>
                </div>
            </div>
            <?php
        endwhile;
    else:
        echo '<p>Post 225 not found</p>';
    endif;
    wp_reset_postdata();
    ?>

</section>

<div class="apropos-cta">
    <a href="<?php echo esc_url(home_url('/me-contacter')); ?>" class="apropos-cta__button">Prendre RDV</a>
</div>

</main>

<?php get_footer(); ?>