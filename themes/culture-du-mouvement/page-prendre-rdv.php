<?php get_header(); ?>

<main class="rdv-page-container">

    <header class="rdv-header">
        <h1 class="rdv-title"><?php the_title(); ?></h1>

        <?php
        // On récupère l'ID de la page actuelle
        $page_id = get_the_ID();

        // On récupère les deux champs ACF
        $sous_titre = get_field('sous_titre_rendez_vous', $page_id);
        $description = get_field('description_calendrier', $page_id);
        ?>

        <?php if ($sous_titre) : ?>
            <p class="rdv-duration-subtitle">
                <?php echo esc_html($sous_titre); ?>
            </p>
        <?php endif; ?>

        <?php if ($description) : ?>
            <div class="rdv-description">
                <?php echo $description; ?>
            </div>
        <?php endif; ?>
    </header>

    <div class="rdv-calendar-wrapper">
        <div id="calendly-embed-container" class="rdv-calendar-square"></div>
    </div>

</main>

<script type="text/javascript" src="https://assets.calendly.com/assets/external/widget.js" async></script>

<script>
    window.onload = function() {
        if (window.Calendly) {
            // Récupération de l'URL Calendly via meta ou URL par défaut
            const calendlyUrl = "<?php echo get_post_meta(get_the_ID(), 'calendly_url', true) ?: 'https://calendly.com/julien-clavier95/30min'; ?>";

            Calendly.initInlineWidget({
                url: calendlyUrl,
                parentElement: document.getElementById('calendly-embed-container'),
                hideLandingPageDetails: false,
                hideEventTypeDetails: false,
                branding: false
            });
        }
    };
</script>

<?php get_footer(); ?>