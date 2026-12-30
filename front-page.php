<?php
/**
 * Template Name: Clutch-Style Homepage
 * The front page template for CarFind B2B Marketplace
 */

get_header(); ?>

<!-- 1. HERO BANNER (CLUTCH STYLE) -->
<section class="cf-hero-full py-5 mb-5 text-center text-lg-start">
    <div class="container py-3">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge bg-primary bg-opacity-25 text-white mb-3 px-3 py-2 rounded-pill">
                    <i class="bi bi-shield-check me-1"></i> B2B Automotive Directory & Marketplace
                </span>
                <h1 class="display-4 fw-extrabold text-white mb-3" style="font-weight: 800; letter-spacing: -0.03em;">
                    Connect with trusted automotive partners for your next fleet project.
                </h1>
                <p class="lead text-light text-opacity-75 mb-4">
                    Browse 10+ verified dealers, compare pricing in Indian Rupees, and find 20+ commercial EVs, SUVs, and cargo transport fleets.
                </p>

                <!-- Dual Action Buttons -->
                <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
                    <a href="<?php echo esc_url(home_url('/get-matched/')); ?>" class="btn btn-primary btn-lg rounded-pill px-4 fw-bold shadow-lg">
                        <i class="bi bi-magic me-2"></i> Let Us Match You
                    </a>
                    <a href="<?php echo get_post_type_archive_link('dealer'); ?>" class="btn btn-outline-light btn-lg rounded-pill px-4 fw-semibold">
                        <i class="bi bi-grid-fill me-2"></i> Browse Directory
                    </a>
                </div>
            </div>

            <div class="col-lg-5">
                <!-- AI QUICK SEARCH CARD -->
                <div class="bg-white p-4 rounded-4 shadow-lg text-dark">
                    <h5 class="fw-bold mb-2 text-dark"><i class="bi bi-robot text-primary me-2"></i>AI Fleet Search Engine</h5>
                    <p class="text-secondary small mb-3">Type what vehicle or dealer location you need:</p>
                    <form action="<?php echo esc_url(home_url('/')); ?>" method="GET">
                        <div class="mb-3">
                            <input type="text" name="s" class="form-control form-control-lg border-2" placeholder="e.g. Electric commercial vans in Mumbai..." value="<?php echo esc_attr(get_search_query()); ?>" required>
                        </div>
                        <button type="submit" class="btn btn-success btn-lg w-100 rounded-pill fw-bold shadow-sm">
                            <i class="bi bi-magic me-1"></i> Search with AI
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container pb-5">

    <!-- 2. TOP VERIFIED DEALERS & PARTNERS -->
    <section class="mb-5">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h2 class="fw-bold mb-1">Top Verified Dealers & Partners</h2>
                <p class="text-secondary mb-0">Verified automotive suppliers with high ratings</p>
            </div>
            <a href="<?php echo get_post_type_archive_link('dealer'); ?>" class="btn btn-outline-primary rounded-pill">
                View All Dealers <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php
            $dealer_query = new WP_Query(array('post_type' => 'dealer', 'posts_per_page' => 3));
            while ($dealer_query->have_posts()) : $dealer_query->the_post();
                $tagline     = get_field('company_tagline');
                $is_verified = get_field('is_verified');
                $rating      = get_field('overall_rating');
                $reviews     = get_field('review_count');
                $logo        = get_field('company_logo');
                $terms       = get_the_terms(get_the_ID(), 'car_location');
            ?>
                <div class="col-md-4">
                    <div class="cf-row-card h-100 d-flex flex-column justify-content-between p-4">
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <?php if (!empty($logo) && isset($logo['url'])) : ?>
                                    <img src="<?php echo esc_url($logo['url']); ?>" alt="<?php the_title_attribute(); ?>" class="rounded-3" style="width:50px; height:50px; object-fit:cover;">
                                <?php else : ?>
                                    <div class="cf-avatar" style="width:50px; height:50px; font-size:1.2rem;">
                                        <?php echo esc_html(substr(get_the_title(), 0, 1)); ?>
                                    </div>
                                <?php endif; ?>

                                <?php if ($is_verified) : ?>
                                    <span class="cf-badge-verified"><i class="bi bi-patch-check-fill"></i> Verified</span>
                                <?php endif; ?>
                            </div>

                            <h3 class="h5 fw-bold mb-1">
                                <a href="<?php the_permalink(); ?>" class="text-decoration-none text-dark"><?php the_title(); ?></a>
                            </h3>
                            <p class="text-secondary small mb-3"><?php echo esc_html($tagline); ?></p>
                        </div>

                        <div class="pt-3 border-top d-flex align-items-center justify-content-between">
                            <?php if ($rating) : ?>
                                <span class="cf-rating-box"><i class="bi bi-star-fill me-1"></i><?php echo esc_html($rating); ?> (<?php echo esc_html($reviews); ?>)</span>
                            <?php endif; ?>
                            <a href="<?php the_permalink(); ?>" class="btn btn-sm btn-primary rounded-pill px-3">View Profile</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
    </section>

    <!-- 3. VEHICLE CATEGORY SHOWCASE -->
    <section class="mb-5">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h2 class="fw-bold mb-1">The Right Vehicle for Every Business & Fleet</h2>
                <p class="text-secondary mb-0">Explore commercial trucks, electric fleets, and executive passenger vehicles</p>
            </div>
            <a href="<?php echo get_post_type_archive_link('car'); ?>" class="btn btn-outline-success rounded-pill">
                Explore Categories <i class="bi bi-grid me-1"></i>
            </a>
        </div>

        <div class="row g-3">
            <div class="col-6 col-md-3">
                <a href="<?php echo get_post_type_archive_link('car'); ?>?fuel_filter=electric-ev" class="text-decoration-none">
                    <div class="cf-row-card text-center p-4 h-100 hover-primary">
                        <div class="avatar bg-success bg-opacity-10 text-success rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width:60px; height:60px;">
                            <i class="bi bi-ev-front-fill fs-3"></i>
                        </div>
                        <h5 class="fw-bold text-dark h6 mb-1">EV & Green Fleet</h5>
                        <span class="small text-muted">Zero-emission transport</span>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="<?php echo get_post_type_archive_link('car'); ?>?body_filter=pickup" class="text-decoration-none">
                    <div class="cf-row-card text-center p-4 h-100 hover-primary">
                        <div class="avatar bg-warning bg-opacity-10 text-warning rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width:60px; height:60px;">
                            <i class="bi bi-truck fs-3"></i>
                        </div>
                        <h5 class="fw-bold text-dark h6 mb-1">Heavy Cargo & Pickups</h5>
                        <span class="small text-muted">Logistics & payload</span>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="<?php echo get_post_type_archive_link('car'); ?>?body_filter=suv" class="text-decoration-none">
                    <div class="cf-row-card text-center p-4 h-100 hover-primary">
                        <div class="avatar bg-primary bg-opacity-10 text-primary rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width:60px; height:60px;">
                            <i class="bi bi-car-front-fill fs-3"></i>
                        </div>
                        <h5 class="fw-bold text-dark h6 mb-1">Executive SUVs</h5>
                        <span class="small text-muted">Corporate fleet mobility</span>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="<?php echo get_post_type_archive_link('car'); ?>?fuel_filter=cng" class="text-decoration-none">
                    <div class="cf-row-card text-center p-4 h-100 hover-primary">
                        <div class="avatar bg-info bg-opacity-10 text-info rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width:60px; height:60px;">
                            <i class="bi bi-fuel-pump-fill fs-3"></i>
                        </div>
                        <h5 class="fw-bold text-dark h6 mb-1">CNG Delivery Vans</h5>
                        <span class="small text-muted">Low TCO transport</span>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- 4. FEATURED VEHICLE MARKETPLACE LISTINGS -->
    <section class="mb-5">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h2 class="fw-bold mb-1">Featured Vehicle Marketplace</h2>
                <p class="text-secondary mb-0">Browse commercial EVs, fleet pickups, and passenger vehicles</p>
            </div>
            <a href="<?php echo get_post_type_archive_link('car'); ?>" class="btn btn-outline-success rounded-pill">
                View All Vehicles <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php
            $car_query = new WP_Query(array('post_type' => 'car', 'posts_per_page' => 3));
            while ($car_query->have_posts()) : $car_query->the_post();
                $price       = get_field('car_price');
                $year        = get_field('model_year');
                $trans       = get_field('transmission_type');
                $dealer_obj  = get_field('associated_dealer');
                $fuel_terms  = get_the_terms(get_the_ID(), 'fuel_type');
                
                $price_formatted = 'Contact Dealer';
                if (!empty($price) && is_numeric($price)) {
                    if ($price >= 10000000) {
                        $price_formatted = '₹' . number_format($price / 10000000, 2) . ' Cr';
                    } elseif ($price >= 100000) {
                        $price_formatted = '₹' . number_format($price / 100000, 2) . ' Lakhs';
                    } else {
                        $price_formatted = '₹' . number_format($price);
                    }
                }
            ?>
                <div class="col-md-4">
                    <div class="cf-row-card h-100 d-flex flex-column justify-content-between p-4">
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <?php if (has_post_thumbnail()) : ?>
                                    <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'medium')); ?>" alt="<?php the_title_attribute(); ?>" class="rounded-3 shadow-sm" style="width:55px; height:55px; object-fit:cover;">
                                <?php else : ?>
                                    <div class="cf-avatar bg-success text-white" style="width:48px; height:48px; font-size:1.1rem; border-radius:0.75rem;">
                                        <i class="bi bi-car-front-fill"></i>
                                    </div>
                                <?php endif; ?>
                                <span class="badge bg-success bg-opacity-10 text-success fw-bold px-3 py-2 rounded-pill fs-6 border border-success border-opacity-25">
                                    <?php echo esc_html($price_formatted); ?>
                                </span>
                            </div>

                            <h3 class="h5 fw-bold mb-2">
                                <a href="<?php the_permalink(); ?>" class="text-decoration-none text-dark"><?php the_title(); ?></a>
                            </h3>

                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <?php if ($year) : ?>
                                    <span class="badge bg-light text-secondary border"><i class="bi bi-calendar3 me-1"></i><?php echo esc_html($year); ?></span>
                                <?php endif; ?>

                                <?php if (!empty($fuel_terms) && !is_wp_error($fuel_terms)) : ?>
                                    <span class="badge bg-light text-secondary border"><i class="bi bi-fuel-pump me-1"></i><?php echo esc_html($fuel_terms[0]->name); ?></span>
                                <?php endif; ?>

                                <?php if ($trans) : ?>
                                    <span class="badge bg-light text-secondary border"><i class="bi bi-gear-wide-connected me-1"></i><?php echo esc_html(ucfirst($trans)); ?></span>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($dealer_obj)) : 
                                $dealer_id = is_array($dealer_obj) ? $dealer_obj[0]->ID : (is_object($dealer_obj) ? $dealer_obj->ID : $dealer_obj);
                            ?>
                                <div class="small text-secondary mb-2">
                                    <i class="bi bi-building me-1 text-primary"></i> Offered by <strong><?php echo esc_html(get_the_title($dealer_id)); ?></strong>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="pt-3 border-top d-flex align-items-center justify-content-between">
                            <span class="small text-muted"><i class="bi bi-shield-check text-success me-1"></i>Verified Dealer</span>
                            <a href="<?php the_permalink(); ?>" class="btn btn-sm btn-success rounded-pill px-3">View Vehicle</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
    </section>

</div>

<?php get_footer(); ?>
