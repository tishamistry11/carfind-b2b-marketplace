<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- STANDALONE CARFIND HEADER NAVBAR (3-PART LAYOUT) -->
<nav class="navbar navbar-expand-lg navbar-dark cf-navbar sticky-top py-3">
    <div class="container d-flex align-items-center justify-content-between">
        
        <!-- 1st Part: Left Side Logo & Name -->
        <a class="navbar-brand d-flex align-items-center gap-2 fw-extrabold fs-4 text-white m-0 me-lg-4" href="<?php echo esc_url(home_url('/')); ?>">
            <div class="bg-primary text-white rounded-circle p-2 d-flex align-items-center justify-content-center" style="width:38px; height:38px;">
                <i class="bi bi-car-front-fill fs-5"></i>
            </div>
            <span>Car<span class="text-primary">Find</span></span>
            <span class="badge bg-primary bg-opacity-25 text-primary small ms-1 border border-primary border-opacity-25" style="font-size:0.65rem;">B2B Directory</span>
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#carfindNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="carfindNav">
            
            <!-- 2nd Part: Menu in Center -->
            <div class="mx-auto my-2 my-lg-0">
                <?php
                if (has_nav_menu('primary_header_menu')) {
                    wp_nav_menu(array(
                        'theme_location' => 'primary_header_menu',
                        'container'      => false,
                        'menu_class'     => 'navbar-nav mx-auto mb-2 mb-lg-0 gap-2 justify-content-center',
                        'fallback_cb'    => false,
                    ));
                } ?>
            </div>

            <!-- 3rd Part: Right Action -->
            <div class="d-flex align-items-center gap-2 ms-lg-auto">
                <a href="<?php echo esc_url(home_url('/get-matched/')); ?>" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                    <i class="bi bi-funnel-fill me-1"></i> Get Matched
                </a>
            </div>

        </div>
    </div>
</nav>

<div id="main-content">
