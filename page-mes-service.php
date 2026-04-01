<?php 
/**
 * Template Name: Mes Services
 */
get_header(); ?>

<main id="primary" class="site-main services-page">

    <header class="services-hero">
        <?php if (has_post_thumbnail()): ?>
            <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" alt="<?php the_title_attribute(); ?>" class="hero-bg">
        <?php endif; ?>
        <div class="hero-overlay">
            <h1><?php the_title(); ?></h1>
        </div>
    </header>

    <section class="services-intro">
        <?php the_content(); ?>
    </section>

    <section class="services-grid-container">
        <div class="services-grid">
            
            <?php 
            for ($i = 1; $i <= 3; $i++): 
                $title = get_field("service_{$i}_titre"); 
                $image = get_field("service_{$i}_image");
                $text  = get_field("service_{$i}_texte");
                
                if ($title): ?>
                    <article class="service-card">
                        <div class="card-content card-title">
                            <h3><?php echo esc_html($title); ?></h3>
                        </div>

                        <div class="card-image">
                            <?php if ($image): ?>
                                <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>">
                            <?php endif; ?>
                        </div>

                        <div class="card-content card-description">
                            <?php echo wp_kses_post($text); ?>
                        </div>
                    </article>
                <?php endif; 
            endfor; ?>

        </div>
    </section>

    <section class="services-cta">
        <p>Réservez votre appel de 15 mins</p>
        <a href="/prendre-rdv" class="btn-rdv">Prendre RDV</a>
    </section>
</main>

<?php get_footer(); ?>