<?php
/**
 * 404 Page Not Found Template for CarFind Theme
 */

get_header(); ?>

<!-- 404 HERO BANNER -->
<section class="cf-hero-full py-5 text-center">
    <div class="container py-4">
        <span class="badge bg-danger bg-opacity-25 text-white mb-3 px-3 py-2 rounded-pill">
            <i class="bi bi-exclamation-triangle-fill me-1"></i> Error 404
        </span>
        <h1 class="display-4 fw-extrabold text-white mb-3" style="font-weight: 800;">
            Page or Listing Not Found
        </h1>
        <p class="lead text-light text-opacity-75 mb-4 max-w-700 mx-auto">
            The vehicle listing, dealer profile, or page you are looking for might have been moved, sold, or doesn't exist.
        </p>

        <!-- Action Buttons -->
        <div class="d-flex flex-wrap align-items-center justify-content-center gap-3">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary btn-lg rounded-pill px-4 fw-bold shadow">
                <i class="bi bi-house-door-fill me-2"></i> Back to Homepage
            </a>
            <a href="<?php echo get_post_type_archive_link('car'); ?>" class="btn btn-success btn-lg rounded-pill px-4 fw-bold shadow">
                <i class="bi bi-car-front-fill me-2"></i> Browse Vehicles
            </a>
            <a href="<?php echo get_post_type_archive_link('dealer'); ?>" class="btn btn-outline-light btn-lg rounded-pill px-4 fw-semibold">
                <i class="bi bi-building me-2"></i> Browse Dealers
            </a>
        </div>
    </div>
</section>

<div class="container py-5 text-center">
    <div class="cf-row-card p-5 max-w-700 mx-auto shadow-sm">
        <h4 class="fw-bold mb-3"><i class="bi bi-robot text-primary me-2"></i>Need Help Finding Something?</h4>
        <p class="text-secondary small mb-4">You can use our homepage AI Fleet Search Engine or Lead Matchmaker to locate verified vehicles and partners.</p>
        <a href="<?php echo esc_url(home_url('/get-matched/')); ?>" class="btn btn-outline-primary rounded-pill px-4 fw-semibold">
            <i class="bi bi-magic me-1"></i> Try AI Matchmaker
        </a>
    </div>
</div>

<?php get_footer(); ?>
