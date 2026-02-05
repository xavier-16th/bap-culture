<?php 

function mon_theme_charger_styles() {
    wp_enqueue_style( 'style-principal', get_stylesheet_uri() );
}

add_action( 'wp_enqueue_scripts', 'mon_theme_charger_styles' );