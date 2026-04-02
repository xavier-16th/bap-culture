# La Culture du Mouvement — Site WordPress

Thème WordPress personnalisé pour **La Culture du Mouvement**, un site de coaching en mouvement et bien-être.

## Structure

```
wp-content/
├── themes/culture-du-mouvement/   # Thème personnalisé
│   ├── sass/                      # Fichiers SCSS sources
│   ├── assets/                    # Images, icônes, logo
│   ├── js/                        # JavaScript
│   ├── page-accueil.php           # Page d'accueil
│   ├── page-a-propos.php          # Page à propos
│   ├── page-mes-service.php       # Page services
│   ├── page-me-contacter.php      # Page contact
│   ├── page-prendre-rdv.php       # Page prise de RDV
│   ├── single.php                 # Article de blog
│   ├── header.php                 # En-tête du site
│   ├── footer.php                 # Pied de page
│   └── functions.php              # Fonctions du thème
├── plugins/                       # Extensions WordPress
└── uploads/                       # Médias uploadés
```

## Stack technique

- **CMS :** WordPress
- **Base du thème :** Underscores
- **Styles :** SCSS (compilé en CSS)
- **Développement local :** Local by Flywheel

## Compilation SCSS

```bash
cd wp-content/themes/culture-du-mouvement
npx sass sass/style.scss:style.css --no-source-map
```

## Pages

| Page | Template | Description |
|------|----------|-------------|
| Accueil | `page-accueil.php` | Page d'accueil avec hero, valeurs, cartes services, CTA |
| À propos | `page-a-propos.php` | Page de présentation avec bio et sections |
| Mes services | `page-mes-service.php` | Liste des services |
| Me contacter | `page-me-contacter.php` | Formulaire de contact |
| Prendre RDV | `page-prendre-rdv.php` | Prise de rendez-vous |
| Blog | `single.php` | Articles de blog individuels |

## Types de contenu personnalisés

- `accueil` — Sections de la page d'accueil
- `a-propo` — Sections de la page à propos
- `services` — Entrées de services
