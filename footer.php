</div><!-- #main-content -->

<!-- STANDALONE CARFIND FOOTER -->
<footer class="cf-footer">
    <div class="container mb-5">
        <div class="row g-4">
            
            <!-- Col 1: Brand Info -->
            <div class="col-lg-4">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="d-flex align-items-center gap-2 fw-bold fs-4 text-white text-decoration-none mb-3">
                    <div class="bg-primary text-white rounded-circle p-2 d-flex align-items-center justify-content-center" style="width:34px; height:34px;">
                        <i class="bi bi-car-front-fill fs-6"></i>
                    </div>
                    <span>Car<span class="text-primary">Find</span></span>
                </a>
                <p class="small text-secondary mb-3 leading-relaxed">
                    India's leading B2B Automotive Directory & Marketplace. Connect with 10+ verified dealers, compare commercial EV & cargo transport pricing, and route quote requests.
                </p>
                <div class="d-flex gap-2">
                    <a href="#" class="btn btn-sm btn-outline-light rounded-circle"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="btn btn-sm btn-outline-light rounded-circle"><i class="bi bi-linkedin"></i></a>
                    <a href="#" class="btn btn-sm btn-outline-light rounded-circle"><i class="bi bi-twitter-x"></i></a>
                </div>
            </div>

            <!-- Col 2: Footer Menu Location 1 (Directory) -->
            <div class="col-6 col-lg-2">
                <h5 class="mb-3">Directory</h5>
                <?php
                if (has_nav_menu('footer_menu_1')) {
                    wp_nav_menu(array(
                        'theme_location' => 'footer_menu_1',
                        'container'      => false,
                        'menu_class'     => 'list-unstyled d-flex flex-column gap-2 small',
                        'fallback_cb'    => false,
                    ));
                } ?>
            </div>

            <!-- Col 3: Footer Menu Location 2 (Locations) -->
            <div class="col-6 col-lg-3">
                <h5 class="mb-3">Top Locations</h5>
                <?php
                if (has_nav_menu('footer_menu_2')) {
                    wp_nav_menu(array(
                        'theme_location' => 'footer_menu_2',
                        'container'      => false,
                        'menu_class'     => 'list-unstyled d-flex flex-column gap-2 small',
                        'fallback_cb'    => false,
                    ));
                }?>
            </div>

            <!-- Col 4: Footer Menu Location 3 (Company & Support) -->
            <div class="col-lg-3">
                <h5 class="mb-3">Support</h5>
                <?php
                if (has_nav_menu('footer_menu_3')) {
                    wp_nav_menu(array(
                        'theme_location' => 'footer_menu_3',
                        'container'      => false,
                        'menu_class'     => 'list-unstyled d-flex flex-column gap-2 small mb-3',
                        'fallback_cb'    => false,
                    ));
                } ?>
                <div class="small text-secondary mt-2">
                    <i class="bi bi-envelope me-1"></i> support@carfind.in
                </div>
            </div>

        </div>
    </div>

    <div class="border-top border-secondary border-opacity-25 pt-4 text-center">
        <div class="container">
            <p class="small mb-0 text-secondary">
                Copyright © <?php echo date('Y'); ?> <strong>CarFind B2B Marketplace</strong>. All rights reserved.
            </p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
