<?php get_header(); ?>

<main class="blog-container">
    <h1 class="blog-title">Blog</h1>

    <div class="search-bar-container">
        <div class="search-bar">
            <button class="search-btn" type="button">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/recherche.png" alt="Rechercher">
            </button>
            <div class="search-separator"></div>
            <input
                type="text"
                id="article-search"
                class="search-input"
                placeholder="Rechercher un article...">
            <button id="clear-search" class="clear-btn" type="button" style="display: none;">
                ✕
            </button>
        </div>
    </div>

    <div class="articles-grid" id="articles-grid">

        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

                <article class="article-card">
                    <a href="<?php the_permalink(); ?>" class="card-link">

                        <div class="card-image">
                            <?php
                            $image = get_field('image_de_couverture');
                            if ($image) {
                                echo wp_get_attachment_image($image, 'large');
                            } else {
                                echo '<span class="no-image">Aucune image</span>';
                            }
                            ?>
                            <div class="card-image-overlay">
                                <h2 class="card-image-title"><?php the_title(); ?></h2>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="card-excerpt">
                                <?php the_field('description_courte'); ?>
                            </div>
                        </div>
                    </a>

                    <div class="card-footer">
                        <span class="card-date"><?php echo get_the_date('j F Y'); ?></span>
                        <span class="card-views">
                            <?php
                            $vues = get_field('nombre_de_vues');
                            echo $vues ? $vues : '0';
                            ?> Vues
                        </span>
                    </div>

                </article>

        <?php endwhile;
        endif; ?>

    </div>

    <div class="load-more-container" style="display: none;">
        <button id="load-more-btn" class="load-more-btn">Afficher plus</button>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('article-search');
            const clearBtn = document.getElementById('clear-search');
            const articlesGrid = document.getElementById('articles-grid');
            const loadMoreBtn = document.getElementById('load-more-btn');
            const loadMoreContainer = document.querySelector('.load-more-container');

            let allArticles = articlesGrid.querySelectorAll('.article-card');
            let visibleCount = 6;
            const itemsPerPage = 4;

            // Initialiser - masquer les articles après le 6ème
            function initializeArticles() {
                allArticles.forEach((article, index) => {
                    if (index >= visibleCount) {
                        article.style.display = 'none';
                        article.classList.add('hidden-article');
                    } else {
                        article.style.display = 'flex';
                    }
                });
                updateLoadMoreButton();
            }

            // Mettre à jour la visibilité du bouton "Afficher plus"
            function updateLoadMoreButton() {
                let displayedCount = 0;
                allArticles.forEach(article => {
                    if (article.style.display !== 'none') {
                        displayedCount++;
                    }
                });

                if (displayedCount < allArticles.length) {
                    loadMoreContainer.style.display = 'flex';
                } else {
                    loadMoreContainer.style.display = 'none';
                }
            }

            // Fonction de recherche
            function filterArticles() {
                const searchTerm = searchInput.value.toLowerCase().trim();

                // Afficher/masquer le bouton clear
                if (searchTerm !== '') {
                    clearBtn.style.display = 'flex';
                } else {
                    clearBtn.style.display = 'none';
                }

                if (searchTerm === '') {
                    // Si la recherche est vide, réinitialiser la pagination
                    visibleCount = 6;
                    initializeArticles();
                    return;
                }

                // Sinon, afficher tous les articles correspondants
                allArticles.forEach(article => {
                    const title = article.querySelector('.card-image-title').textContent.toLowerCase();
                    const excerpt = article.querySelector('.card-excerpt').textContent.toLowerCase();

                    if (title.includes(searchTerm) || excerpt.includes(searchTerm)) {
                        article.style.display = 'flex';
                        article.classList.remove('hidden-article');
                    } else {
                        article.style.display = 'none';
                        article.classList.add('hidden-article');
                    }
                });

                // Masquer le bouton "Afficher plus" pendant la recherche
                loadMoreContainer.style.display = 'none';
            }

            // Bouton "Afficher plus"
            loadMoreBtn.addEventListener('click', function() {
                visibleCount += itemsPerPage;
                allArticles.forEach((article, index) => {
                    if (index < visibleCount) {
                        article.style.display = 'flex';
                        article.classList.remove('hidden-article');
                    }
                });
                updateLoadMoreButton();
            });

            // Event listener pour la saisie
            searchInput.addEventListener('input', filterArticles);

            // Event listener pour le bouton clear
            clearBtn.addEventListener('click', function() {
                searchInput.value = '';
                clearBtn.style.display = 'none';
                filterArticles();
                searchInput.focus();
            });

            // Initialiser au chargement
            initializeArticles();
        });
    </script>
</main>

<?php get_footer(); ?>