    <!-- Decorative circles before footer -->
    <div class="footer-decoration">
        <svg viewBox="0 0 1000 500" preserveAspectRatio="xMidYMid meet" class="circles-svg" aria-hidden="true" focusable="false">
            <!-- Left circle: spaced more to the left and anchored low (restored) -->
            <circle cx="-400" cy="1400" r="1300" class="circle-1" />
            <!-- Right circle: spaced more to the right and anchored low (restored) -->
            <circle cx="1400" cy="1400" r="1300" class="circle-2" />
        </svg>
    </div>

    <footer class="site-footer">
        <div class="footer-container">

            <!-- Left column: Contact and Social Media -->
            <div class="footer-left">
                <h3>Contact</h3>
                <p>Mail : laculturedumouvement@gmail.fr</p>
                <p>Téléphone : +33 01 02 03 04 05</p>

                <div class="footer-section">
                    <h3>Réseaux sociaux</h3>
                    <p>Instagram : @laculturedumouvement</p>
                </div>

                <div class="footer-links">
                    <div class="footer-link"><a href="<?php echo site_url('/about-me/'); ?>">About me</a></div>
                    <div class="footer-link"><a href="<?php echo site_url('/mes-services/'); ?>">Mes services</a></div>
                    <div class="footer-link"><a href="<?php echo site_url('/blog/'); ?>">Blog</a></div>
                    <div class="footer-link contact-button"><a href="<?php echo site_url('/me-contacter/'); ?>">Me contacter</a></div>
                </div>
            </div>

            <!-- Right column: Logo -->
            <div class="footer-right">
                <div class="footer-logo-wrapper">
                    <div class="footer-logo">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/Logo blanc.png" alt="Logo" class="footer-logo-img" />
                        <div>
                            <div>LA CULTURE</div>
                            <div>DU MOUVEMENT</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <?php wp_footer(); ?>
    </body>

    </html>