<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title><?php bloginfo('name'); ?></title>
    <?php wp_head(); ?>
</head>

<body>
    <header>
        <nav>
            <?php
            wp_nav_menu(array(
                'theme_location' => 'menu-principal',
                'container'      => false, 
                'menu_class'     => 'ma-classe-css-menu'
            ));
            ?>
        </nav>
        <h1><a href="<?php echo home_url(); ?>"><?php bloginfo('name'); ?></a></h1>
        <p><?php bloginfo('description'); ?></p>
    </header>
    <hr>