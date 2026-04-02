# La Culture du Mouvement — WordPress Website

Custom WordPress theme for **La Culture du Mouvement**, a movement coaching and wellness website.

## Structure

```
wp-content/
├── themes/culture-du-mouvement/   # Custom theme
│   ├── sass/                      # SCSS source files
│   ├── assets/                    # Images, icons, logos
│   ├── js/                        # JavaScript
│   ├── page-accueil.php           # Homepage
│   ├── page-a-propos.php          # About page
│   ├── page-mes-service.php       # Services page
│   ├── page-me-contacter.php      # Contact page
│   ├── page-prendre-rdv.php       # Booking page
│   ├── single.php                 # Single blog post
│   ├── header.php                 # Site header
│   ├── footer.php                 # Site footer
│   └── functions.php              # Theme functions
├── plugins/                       # WordPress plugins
└── uploads/                       # Media uploads
```

## Tech Stack

- **CMS:** WordPress
- **Theme base:** Underscores
- **Styles:** SCSS (compiled to CSS)
- **Local dev:** Local by Flywheel

## SCSS Compilation

```bash
cd wp-content/themes/culture-du-mouvement
npx sass sass/style.scss:style.css --no-source-map
```

## Pages

| Page | Template | Description |
|------|----------|-------------|
| Accueil | `page-accueil.php` | Homepage with hero, values, services cards, CTA |
| A propos | `page-a-propos.php` | About page with bio and content sections |
| Mes services | `page-mes-service.php` | Services listing |
| Me contacter | `page-me-contacter.php` | Contact form |
| Prendre RDV | `page-prendre-rdv.php` | Appointment booking |
| Blog | `single.php` | Individual blog posts |

## Custom Post Types

- `accueil` — Homepage sections
- `a-propo` — About page sections
- `services` — Service entries
