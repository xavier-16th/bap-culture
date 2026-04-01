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
                        <svg width="50" height="50" viewBox="0 0 50 50">
                            <circle cx="25" cy="25" r="20" />
                            <circle cx="25" cy="25" r="15" fill="#BEE476" />
                        </svg>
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