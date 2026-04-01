<?php

function mon_theme_charger_styles()
{
    // Load all CSS files in order
    wp_enqueue_style('style-common', get_template_directory_uri() . '/css/common.css');
    wp_enqueue_style('style-typography', get_template_directory_uri() . '/css/typography.css');
    wp_enqueue_style('style-header', get_template_directory_uri() . '/css/header.css');
    wp_enqueue_style('style-footer', get_template_directory_uri() . '/css/footer.css');
    $pages_css_path = get_template_directory() . '/css/pages.css';
    $pages_css_ver = file_exists($pages_css_path) ? filemtime($pages_css_path) : null;
    wp_enqueue_style('style-pages', get_template_directory_uri() . '/css/pages.css', array(), $pages_css_ver);

    // Main theme stylesheet (required by WordPress)
    wp_enqueue_style('style-principal', get_stylesheet_uri());
}

add_action('wp_enqueue_scripts', 'mon_theme_charger_styles');

// Fix menu links - change anchors to page URLs
function fix_menu_links($atts, $item, $depth)
{
    if ($item->title === 'Me contacter' && strpos($atts['href'], '#') === 0) {
        $atts['href'] = home_url('/me-contacter');
    }
    if ($item->title === 'Mes services' && strpos($atts['href'], '#') === 0) {
        $atts['href'] = home_url('/mes-services');
    }
    return $atts;
}
add_filter('nav_menu_link_attributes', 'fix_menu_links', 10, 3);

// Theme customizer setting for Calendly URL
function cdm_customize_register($wp_customize)
{
    $wp_customize->add_section('cdm_services', array(
        'title' => 'Services & Integrations',
        'priority' => 30,
    ));

    $wp_customize->add_setting('cdm_calendly_url', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control('cdm_calendly_url_control', array(
        'label' => 'Calendly URL',
        'section' => 'cdm_services',
        'settings' => 'cdm_calendly_url',
        'type' => 'url',
    ));

    // About page hero controls
    $wp_customize->add_section('cdm_about', array(
        'title' => 'About Page',
        'priority' => 31,
    ));

    $wp_customize->add_setting('cdm_hero_title', array(
        'default' => 'A propos de moi',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('cdm_hero_title_control', array(
        'label' => 'Hero main title',
        'section' => 'cdm_about',
        'settings' => 'cdm_hero_title',
        'type' => 'text',
    ));

    $wp_customize->add_setting('cdm_hero_heading', array(
        'default' => 'Lorem ipsum dolor',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('cdm_hero_heading_control', array(
        'label' => 'Hero heading (left)',
        'section' => 'cdm_about',
        'settings' => 'cdm_hero_heading',
        'type' => 'text',
    ));

    $wp_customize->add_setting('cdm_hero_text', array(
        'default' => 'Courte description à propos de vous. Présentez votre approche, votre pratique et ce que vous partagez via Hexfit.',
        'sanitize_callback' => 'wp_kses_post',
    ));
    $wp_customize->add_control('cdm_hero_text_control', array(
        'label' => 'Hero text (left)',
        'section' => 'cdm_about',
        'settings' => 'cdm_hero_text',
        'type' => 'textarea',
    ));

    $wp_customize->add_setting('cdm_hero_image', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'cdm_hero_image_control', array(
        'label' => 'Hero image (right)',
        'section' => 'cdm_about',
        'settings' => 'cdm_hero_image',
    )));
}
add_action('customize_register', 'cdm_customize_register');

// Register menu and create starter pages (run once)
function cdm_setup_theme()
{
    register_nav_menus(array(
        'menu-principal' => 'Menu Principal',
    ));
}
add_action('after_setup_theme', 'cdm_setup_theme');

function cdm_create_default_pages_and_menu()
{
    if (get_option('cdm_pages_created')) {
        return;
    }

    $pages = array(
        array('slug' => 'a-propos', 'title' => 'À propos', 'template' => 'page-about.php'),
        array('slug' => 'blog', 'title' => 'Blog', 'template' => 'page-blog.php'),
    );

    $created_ids = array();
    foreach ($pages as $p) {
        $existing = get_page_by_path($p['slug']);
        if ($existing) {
            $created_ids[] = $existing->ID;
            update_post_meta($existing->ID, '_wp_page_template', $p['template']);
            continue;
        }

        $post_id = wp_insert_post(array(
            'post_title'   => wp_strip_all_tags($p['title']),
            'post_name'    => $p['slug'],
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_content' => '',
        ));

        if ($post_id && ! is_wp_error($post_id)) {
            update_post_meta($post_id, '_wp_page_template', $p['template']);
            $created_ids[] = $post_id;
        }
    }

    // Create or get menu
    $menu_name = 'Menu principal';
    $menu = wp_get_nav_menu_object($menu_name);
    if (! $menu) {
        $menu_id = wp_create_nav_menu($menu_name);
    } else {
        $menu_id = $menu->term_id;
    }

    // Assign menu to theme location
    $locations = get_theme_mod('nav_menu_locations');
    if (! is_array($locations)) $locations = array();
    $locations['menu-principal'] = $menu_id;
    set_theme_mod('nav_menu_locations', $locations);

    // Add pages to menu
    foreach ($created_ids as $pid) {
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' => get_the_title($pid),
            'menu-item-object' => 'page',
            'menu-item-object-id' => $pid,
            'menu-item-type' => 'post_type',
            'menu-item-status' => 'publish'
        ));
    }

    update_option('cdm_pages_created', 1);
}
add_action('after_setup_theme', 'cdm_create_default_pages_and_menu');

// Populate created pages with starter content (run once)
function cdm_populate_pages_content()
{
    if (get_option('cdm_pages_populated')) {
        return;
    }

    $examples = array(
        'a-propos' => "<h2>A propos de moi</h2><p>Bonjour — je propose des accompagnements personnalisés en mouvement et bien-être. Ici vous pouvez décrire votre parcours, vos méthodes et indiquer que vous partagez des programmes via Hexfit pour vos clients.</p><h3>Services</h3><ul><li>Séances individuelles</li><li>Programmes à distance</li><li>Ateliers</li></ul>",
        'blog' => "<h2>Blog</h2><p>Bienvenue sur le blog — ici s'afficheront vos articles. Vous pouvez publier des articles depuis Articles → Ajouter.</p>",
    );

    foreach ($examples as $slug => $content) {
        $page = get_page_by_path($slug);
        if ($page && empty(trim($page->post_content))) {
            wp_update_post(array(
                'ID' => $page->ID,
                'post_content' => $content,
            ));
        }
    }

    update_option('cdm_pages_populated', 1);
}
add_action('after_setup_theme', 'cdm_populate_pages_content');

// Force-populate the About page with block markup (run once in admin)
function cdm_force_populate_about_page_once()
{
    if (! is_admin()) return;
    if (get_option('cdm_about_forced')) return;

    $page = get_page_by_path('a-propos');
    if (! $page) return;

    $content = '';
    $content .= "<!-- wp:heading {\"level\":2} --><h2>A propos de moi</h2><!-- /wp:heading -->\n";
    $content .= "<!-- wp:columns --><div class=\"wp-block-columns\">";
    $content .= "<div class=\"wp-block-column\" style=\"flex-basis:66.66%\">";
    $content .= "<!-- wp:heading {\"level\":3} --><h3>\"Lorem ipsum dolor\"</h3><!-- /wp:heading -->";
    $content .= "<!-- wp:paragraph --><p>Je suis praticienne spécialisée en mouvement et bien-être. J'accompagne mes clients via des séances personnalisées et des programmes partagés (Hexfit) pour la pratique à la maison.</p><!-- /wp:paragraph>";
    $content .= "</div>";
    $content .= "<div class=\"wp-block-column\" style=\"flex-basis:33.33%\">";
    $img = get_template_directory_uri() . '/assets/about-photo.svg';
    $content .= "<!-- wp:image --><figure class=\"wp-block-image\"><img src=\"$img\" alt=\"\"/></figure><!-- /wp:image -->";
    $content .= "</div></div><!-- /wp:columns -->";

    // Update post content only if empty or minimal
    if (empty(trim($page->post_content))) {
        wp_update_post(array(
            'ID' => $page->ID,
            'post_content' => $content,
        ));
    }

    // Ensure template meta set
    update_post_meta($page->ID, '_wp_page_template', 'page-about.php');

    update_option('cdm_about_forced', 1);
}
add_action('admin_init', 'cdm_force_populate_about_page_once');

// Overwrite About page content with wireframe markup (run once)
function cdm_overwrite_about_page_content()
{
    if (! is_admin()) return;
    if (get_option('cdm_about_overwritten')) return;

    $page = get_page_by_path('a-propos');
    if (! $page) return;

    $content = '';
    $content .= "<!-- wp:group {\"align\":\"full\"} --><div class=\"wp-block-group alignfull\">";
    $content .= "<!-- wp:heading {\"textAlign\":\"center\",\"level\":1} --><h1 style=\"text-align:center\">A propos de moi</h1><!-- /wp:heading -->";
    $content .= "<!-- wp:columns --><div class=\"wp-block-columns\">";
    $content .= "<div class=\"wp-block-column\" style=\"flex-basis:60%\">";
    $content .= "<!-- wp:heading {\"level\":3} --><h3>Lorem ipsum dolor</h3><!-- /wp:heading -->";
    $content .= "<!-- wp:paragraph --><p>Je suis praticienne spécialisée en mouvement et bien-être. J'accompagne mes clients via des séances personnalisées et des programmes partagés (Hexfit) pour la pratique à la maison.</p><!-- /wp:paragraph -->";
    $content .= "</div>";
    $img_url = get_template_directory_uri() . '/assets/about-photo.svg';
    $content .= "<div class=\"wp-block-column\" style=\"flex-basis:40%\">";
    $content .= "<!-- wp:image --><figure class=\"wp-block-image\"><img src=\"$img_url\" alt=\"Portrait\"/></figure><!-- /wp:image -->";
    $content .= "</div></div><!-- /wp:columns -->";

    $content .= "<!-- wp:separator --><hr class=\"wp-block-separator\"/><!-- /wp:separator -->";
    $content .= "<!-- wp:heading {\"textAlign\":\"center\",\"level\":2} --><h2 style=\"text-align:center\">Mes services</h2><!-- /wp:heading -->";
    $content .= "<!-- wp:list --><ul><li>Séances individuelles</li><li>Programmes à distance</li><li>Ateliers</li></ul><!-- /wp:list -->";

    // Overwrite content and ensure template
    wp_update_post(array(
        'ID' => $page->ID,
        'post_content' => $content,
        'post_status' => 'publish',
    ));
    update_post_meta($page->ID, '_wp_page_template', 'page-about.php');

    update_option('cdm_about_overwritten', 1);
}
add_action('admin_init', 'cdm_overwrite_about_page_content');

// Fix invalid Gutenberg block in About page by writing plain HTML content (run once)
function cdm_fix_about_invalid_block_once()
{
    if (! is_admin()) return;
    if (get_option('cdm_about_blockfixed')) return;

    $page = get_page_by_path('a-propos');
    if (! $page) return;

    // Simple HTML content (no <!-- wp:... --> comments) so editor shows classic content
    $img_url = get_template_directory_uri() . '/assets/about-photo.svg';
    $html = '';
    $html .= "<h1 style=\"text-align:center;\">A propos de moi</h1>\n";
    $html .= "<div style=\"display:flex;gap:40px;align-items:flex-start;\">\n";
    $html .= "<div style=\"flex:1;\">\n";
    $html .= "<h3>Lorem ipsum dolor</h3>\n";
    $html .= "<p>Je suis praticienne spécialisée en mouvement et bien-être. J'accompagne mes clients via des séances personnalisées et des programmes partagés (Hexfit) pour la pratique à la maison.</p>\n";
    $html .= "</div>\n";
    $html .= "<div style=\"width:420px;\"><img src=\"$img_url\" alt=\"Portrait\" style=\"max-width:100%\"></div>\n";
    $html .= "</div>\n";
    $html .= "<hr>\n";
    $html .= "<h2 style=\"text-align:center;\">Mes services</h2>\n";
    $html .= "<ul><li>Séances individuelles</li><li>Programmes à distance</li><li>Ateliers</li></ul>\n";

    // Update post content
    wp_update_post(array(
        'ID' => $page->ID,
        'post_content' => $html,
    ));

    update_option('cdm_about_blockfixed', 1);
}
add_action('admin_init', 'cdm_fix_about_invalid_block_once');

// Ensure menu contains expected items and order (run once)
function cdm_fix_menu_items_once()
{
    if (get_option('cdm_menu_fixed')) return;

    $menu_name = 'Menu principal';
    $menu = wp_get_nav_menu_object($menu_name);
    if (! $menu) return; // menu not created yet
    $menu_id = $menu->term_id;

    // Desired order/labels
    $items = array();

    // About page
    $about = get_page_by_path('a-propos');
    if ($about) $items[] = array('type' => 'post_type', 'object' => 'page', 'object_id' => $about->ID, 'title' => get_the_title($about->ID));

    // Mes services - anchor
    $items[] = array('type' => 'custom', 'url' => '#services', 'title' => 'Mes services');

    // Blog page
    $blog = get_page_by_path('blog');
    if ($blog) $items[] = array('type' => 'post_type', 'object' => 'page', 'object_id' => $blog->ID, 'title' => get_the_title($blog->ID));

    // Note: do not add a separate "Prendre RDV" menu item here because the header
    // already includes a prominent CTA button. Keeping the menu minimal avoids duplicates.

    // Me contacter anchor
    $items[] = array('type' => 'custom', 'url' => '#contact', 'title' => 'Me contacter');

    // Clear existing menu items
    $existing = wp_get_nav_menu_items($menu_id);
    if ($existing) {
        foreach ($existing as $ei) {
            wp_delete_post($ei->ID, true);
        }
    }

    // Add in order
    foreach ($items as $it) {
        if ($it['type'] === 'post_type') {
            wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => $it['title'],
                'menu-item-object' => 'page',
                'menu-item-object-id' => $it['object_id'],
                'menu-item-type' => 'post_type',
                'menu-item-status' => 'publish'
            ));
        } else {
            wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => $it['title'],
                'menu-item-url' => $it['url'],
                'menu-item-status' => 'publish'
            ));
        }
    }

    update_option('cdm_menu_fixed', 1);
}
add_action('admin_init', 'cdm_fix_menu_items_once');

// One-time: remove Query Monitor (and similar debug plugins) from active plugins to stop extra output
function cdm_disable_debug_plugins_once()
{
    if (get_option('cdm_debug_plugins_disabled')) return;
    $debug_plugins = array(
        'query-monitor/query-monitor.php',
    );
    $active = get_option('active_plugins', array());
    $changed = false;
    foreach ($active as $key => $plugin) {
        if (in_array($plugin, $debug_plugins, true) || strpos($plugin, 'query-monitor') !== false) {
            unset($active[$key]);
            $changed = true;
        }
    }
    if ($changed) {
        update_option('active_plugins', array_values($active));
    }
    update_option('cdm_debug_plugins_disabled', 1);
}
add_action('init', 'cdm_disable_debug_plugins_once', 1);

// Hide admin bar on the front-end to prevent admin HTML showing after the footer
add_action('after_setup_theme', function () {
    if (! is_admin()) {
        show_admin_bar(false);
    }
});

// One-time cleanup: remove any existing "Prendre RDV" menu item left from earlier run
function cdm_remove_prendre_rdv_menu_item_once()
{
    if (get_option('cdm_prendre_rdv_removed')) return;
    $menu = wp_get_nav_menu_object('Menu principal');
    if (! $menu) return;
    $items = wp_get_nav_menu_items($menu->term_id);
    if (! $items) return;
    foreach ($items as $it) {
        if (trim($it->title) === 'Prendre RDV') {
            wp_delete_post($it->ID, true);
        }
    }
    update_option('cdm_prendre_rdv_removed', 1);
}
add_action('admin_init', 'cdm_remove_prendre_rdv_menu_item_once');

// Auto-update post slug when title changes
function cdm_update_post_slug_on_title_change($post_id, $post, $update)
{
    // Only for posts, not automatic updates
    if ($post->post_type !== 'post' || defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // Generate new slug from title
    $new_slug = sanitize_title($post->post_title);

    // Only update if slug is different
    if ($new_slug !== $post->post_name) {
        wp_update_post(array(
            'ID' => $post_id,
            'post_name' => $new_slug,
        ), false);
    }
}
add_action('wp_insert_post', 'cdm_update_post_slug_on_title_change', 20, 3);
