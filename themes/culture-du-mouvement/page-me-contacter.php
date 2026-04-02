<?php get_header(); ?>

<main class="page-contact">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

        <div class="contact-grid-wrapper">

            <div class="contact-column-left">

                <div class="section-rdv-infos">
                    <h2 class="rdv-mini-title"><?php the_field('titre_rdv_contact'); ?></h2>
                    <p class="rdv-mini-text"><?php the_field('texte_rdv_contact'); ?></p>
                    <a href="/prendre-rdv" class="btn-rdv-green">Prendre RDV</a>
                </div>

                <div class="section-me-contacter">
                    <h2 class="contact-main-title"><?php the_field('titre_contact'); ?></h2>
                    <p class="contact-subtitle-acf"><?php the_field('sous-titre_contact'); ?></p>
                    
                    <ul class="contact-info-list">
                        <li class="contact-item">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/mail.png" alt="Email" class="contact-icon">
                            <a href="mailto:<?php the_field('email_contact'); ?>"><?php the_field('email_contact'); ?></a>
                        </li>

                        <li class="contact-item">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/téléphone.png" alt="Téléphone" class="contact-icon">
                            <a href="tel:<?php the_field('telephone_contact'); ?>"><?php the_field('telephone_contact'); ?></a>
                        </li>

                        <li class="contact-item">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/instagram.png" alt="Instagram" class="contact-icon">
                            <a href="https://instagram.com/<?php echo str_replace('@', '', get_field('insta_contact')); ?>" target="_blank">
                                <?php the_field('insta_contact'); ?>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="contact-column-right">
                <h2 class="form-title">Écrivez moi</h2>
                <div class="form-container">
                    <?php the_content(); ?>
                </div>
            </div>

        </div>

    <?php endwhile; endif; ?>
</main>

<?php get_footer(); ?>