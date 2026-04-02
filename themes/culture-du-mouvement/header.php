<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="https://use.typekit.net/cgz1kjl.css">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php $rdv_url = esc_url(home_url('/prendre-rdv'));
    $calendly = get_theme_mod('cdm_calendly_url'); ?>
    <header class="site-header">
        <div class="site-branding">
            <a class="site-logo" href="<?php echo home_url(); ?>">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/Logo.png" alt="Logo" class="site-logo-img" />
            </a>
        </div>

        <nav class="site-nav">
            <?php if (has_nav_menu('menu-principal')) :
                wp_nav_menu(array(
                    'theme_location' => 'menu-principal',
                    'container'      => false,
                    'menu_class'     => 'ma-classe-css-menu'
                ));
            else : ?>
                <ul class="ma-classe-css-menu">
                    <li><a href="<?php echo home_url('/a-propos'); ?>">À propos</a></li>
                    <li><a href="<?php echo home_url('/mes-service'); ?>">Mes services</a></li>
                    <li><a href="<?php echo home_url('/blog'); ?>">Blog</a></li>
                    <li><a href="<?php echo home_url('/me-contacter'); ?>">Me contacter</a></li>
                </ul>
            <?php endif; ?>

        </nav>

        <div class="header-actions">
            <a href="<?php echo $rdv_url; ?>" id="nav-rdv-button" class="menu-cta btn-primary">Prendre RDV</a>
            <a href="https://www.instagram.com/laculturedumouvement?igsh=cmNmNzZ3ZjF6ZGc4" class="instagram-link" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                <svg class="instagram-icon" viewBox="0 0 24 24" width="24" height="24" fill="black">
                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.266.069 1.646.069 4.85 0 3.204-.012 3.584-.07 4.85-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.015-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm4.846-10.355c0 .795.645 1.44 1.44 1.44s1.44-.645 1.44-1.44-.645-1.44-1.44-1.44-1.44.645-1.44 1.44z" />
                </svg>
            </a>
        </div>
    </header>

    <!-- Calendly script removed from header; widget loaded on the 'prendre-rdv' page only -->