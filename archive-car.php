<?php
/**
 * The template for displaying Car CPT Archive Page (Full-width Horizontal Layout)
 */

get_header(); ?>

<!-- 1. FULL WIDTH HERO HEADER SECTION -->
<header class="cf-hero-full">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-success bg-opacity-25 text-white mb-2 px-3 py-2 rounded-pill">
                    <i class="bi bi-car-front-fill me-1"></i> B2B Vehicle Marketplace
                </span>
                <h1 class="cf-hero-title mb-2">Commercial & Passenger Vehicles</h1>
                <p class="lead text-light text-opacity-75 mb-0">
                    Explore available EVs, SUVs, commercial vans, and trucks with verified dealer pricing.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <div class="bg-white bg-opacity-10 p-3 rounded-4 backdrop-blur d-inline-block text-start">
                    <div class="text-white-50 small">Available Vehicles</div>
                    <div class="h3 mb-0 fw-bold text-white"><?php echo wp_count_posts('car')->publish; ?> Listings</div>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="container pb-5">

    <!-- 2. HORIZONTAL FILTER BAR -->
    <section class="cf-filter-bar mb-4">
        <form method="GET" action="<?php echo get_post_type_archive_link('car'); ?>" class="row g-3 align-items-end">
            <!-- Keyword -->
            <div class="col-md-3">
                <label class="form-label small fw-bold text-secondary mb-1"><i class="bi bi-search me-1"></i> Keyword</label>
                <?php $search_val = isset($_GET['car_search']) ? sanitize_text_field($_GET['car_search']) : (isset($_GET['s']) ? get_search_query() : ''); ?>
                <input type="text" name="car_search" class="form-control" placeholder="e.g. Nexon, Thar..." value="<?php echo esc_attr($search_val); ?>">
            </div>

            <!-- Fuel Type -->
            <div class="col-md-3">
                <label class="form-label small fw-bold text-secondary mb-1"><i class="bi bi-fuel-pump text-danger me-1"></i> Fuel Type</label>
                <?php
                $fuel_terms = get_terms(array('taxonomy' => 'fuel_type', 'hide_empty' => false));
                $selected_fuel = isset($_GET['fuel_filter']) ? sanitize_text_field($_GET['fuel_filter']) : '';
                ?>
                <select name="fuel_filter" class="form-select">
                    <option value="">All Fuel Types</option>
                    <?php if (!empty($fuel_terms) && !is_wp_error($fuel_terms)) : ?>
                        <?php foreach ($fuel_terms as $ft) : ?>
                            <option value="<?php echo esc_attr($ft->slug); ?>" <?php selected($selected_fuel, $ft->slug); ?>>
                                <?php echo esc_html($ft->name); ?> (<?php echo $ft->count; ?>)
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <!-- Body Type -->
            <div class="col-md-3">
                <label class="form-label small fw-bold text-secondary mb-1"><i class="bi bi-car-front text-primary me-1"></i> Body Type</label>
                <?php
                $body_terms = get_terms(array('taxonomy' => 'body_type', 'hide_empty' => false));
                $selected_body = isset($_GET['body_filter']) ? sanitize_text_field($_GET['body_filter']) : '';
                ?>
                <select name="body_filter" class="form-select">
                    <option value="">All Body Styles</option>
                    <?php if (!empty($body_terms) && !is_wp_error($body_terms)) : ?>
                        <?php foreach ($body_terms as $bt) : ?>
                            <option value="<?php echo esc_attr($bt->slug); ?>" <?php selected($selected_body, $bt->slug); ?>>
                                <?php echo esc_html($bt->name); ?> (<?php echo $bt->count; ?>)
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <!-- Buttons -->
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-success rounded-pill w-100 fw-bold">
                    <i class="bi bi-funnel-fill me-1"></i> Filter Cars
                </button>
                <a href="<?php echo get_post_type_archive_link('car'); ?>" class="btn btn-outline-secondary rounded-pill px-3" title="Reset Filters">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </form>
    </section>

    <!-- 3. CAR LISTINGS (FULL WIDTH ROWS) -->
    <main>
        <?php if (have_posts()) : ?>
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-secondary fw-semibold">Showing <strong><?php echo $wp_query->found_posts; ?></strong> Vehicles Available</span>
            </div>

            <div class="d-flex flex-column gap-3">
                <?php while (have_posts()) : the_post();
                    $price          = get_field('car_price');
                    $year           = get_field('model_year');
                    $mileage        = get_field('mileage');
                    $trans          = get_field('transmission_type');
                    $dealer_obj     = get_field('associated_dealer');
                    
                    $fuel_terms     = get_the_terms(get_the_ID(), 'fuel_type');
                    $body_terms     = get_the_terms(get_the_ID(), 'body_type');
                    $location_terms = get_the_terms(get_the_ID(), 'car_location');
                    $feature_terms  = get_the_terms(get_the_ID(), 'car_feature');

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
                    <article class="cf-row-card">
                        <div class="row align-items-center g-3">
                            
                            <!-- Vehicle Icon Avatar / Featured Thumbnail -->
                            <div class="col-auto">
                                <?php if (has_post_thumbnail()) : ?>
                                    <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'medium')); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" class="rounded-3 shadow-sm" style="width: 80px; height: 80px; object-fit: cover;">
                                <?php else : ?>
                                    <div class="cf-avatar bg-dark text-white" style="width:80px; height:80px; font-size: 1.75rem;">
                                        <i class="bi bi-car-front"></i>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Vehicle Details -->
                            <div class="col-md">
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    <h2 class="h5 fw-bold mb-0">
                                        <a href="<?php the_permalink(); ?>" class="text-decoration-none text-dark">
                                            <?php the_title(); ?>
                                        </a>
                                    </h2>
                                    <?php if (!empty($body_terms)) : ?>
                                        <span class="badge bg-secondary bg-opacity-25 text-dark small px-2 py-1">
                                            <?php echo esc_html($body_terms[0]->name); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <p class="text-secondary small mb-2">
                                    <?php echo wp_trim_words(get_the_excerpt() ?: get_the_content(), 18); ?>
                                </p>

                                <!-- Specs Pills -->
                                <div class="d-flex flex-wrap gap-2 mb-2">
                                    <?php if ($year) : ?>
                                        <span class="cf-metric-pill"><i class="bi bi-calendar3"></i> <?php echo esc_html($year); ?></span>
                                    <?php endif; ?>

                                    <?php if (!empty($fuel_terms)) : ?>
                                        <span class="cf-metric-pill"><i class="bi bi-fuel-pump text-danger"></i> <?php echo esc_html($fuel_terms[0]->name); ?></span>
                                    <?php endif; ?>

                                    <?php if ($trans) : ?>
                                        <span class="cf-metric-pill"><i class="bi bi-gear-wide-connected text-primary"></i> <?php echo esc_html(ucfirst($trans)); ?></span>
                                    <?php endif; ?>

                                    <?php if (!empty($location_terms)) : ?>
                                        <span class="cf-metric-pill"><i class="bi bi-geo-alt text-danger"></i> <?php echo esc_html($location_terms[0]->name); ?></span>
                                    <?php endif; ?>
                                </div>

                                <!-- Features & Dealer Info -->
                                <div class="d-flex flex-wrap align-items-center gap-3">
                                    <?php if (!empty($feature_terms) && !is_wp_error($feature_terms)) : ?>
                                        <div>
                                            <?php foreach (array_slice($feature_terms, 0, 3) as $ft) : ?>
                                                <span class="badge bg-light text-dark border me-1 small">
                                                    <i class="bi bi-check-circle-fill text-success me-1"></i><?php echo esc_html($ft->name); ?>
                                                </span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>

                                    <?php if ($dealer_obj) : 
                                        $dealer_id = is_object($dealer_obj) ? $dealer_obj->ID : $dealer_obj;
                                        $dealer_name = get_the_title($dealer_id);
                                        $dealer_link = get_permalink($dealer_id);
                                        $dealer_verified = get_field('is_verified', $dealer_id);
                                    ?>
                                        <div class="small text-secondary ms-auto">
                                            <i class="bi bi-building me-1"></i> Dealer: 
                                            <a href="<?php echo esc_url($dealer_link); ?>" class="fw-semibold text-dark text-decoration-none">
                                                <?php echo esc_html($dealer_name); ?>
                                                <?php if ($dealer_verified) : ?>
                                                    <i class="bi bi-patch-check-fill text-success" title="Verified Dealer"></i>
                                                <?php endif; ?>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Right Price & CTA -->
                            <div class="col-md-3 text-md-end border-start-md pt-3 pt-md-0">
                                <div class="cf-price-tag mb-2">
                                    <?php echo esc_html($price_formatted); ?>
                                </div>
                                <a href="<?php the_permalink(); ?>" class="btn btn-outline-primary rounded-pill fw-semibold w-100">
                                    View Details & Quote <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>

                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

            <!-- Pagination -->
            <div class="mt-4 text-center">
                <?php the_posts_pagination(array(
                    'prev_text' => '<i class="bi bi-chevron-left"></i> Previous',
                    'next_text' => 'Next <i class="bi bi-chevron-right"></i>',
                    'class'     => 'pagination justify-content-center'
                )); ?>
            </div>

        <?php else : ?>
            <div class="cf-row-card p-5 text-center">
                <i class="bi bi-car-front display-4 text-muted mb-3"></i>
                <h4>No Vehicles Found</h4>
                <p class="text-secondary">Try changing your search filters or keyword.</p>
                <a href="<?php echo get_post_type_archive_link('car'); ?>" class="btn btn-outline-success rounded-pill px-4">View All Listings</a>
            </div>
        <?php endif; ?>
    </main>

</div>

<?php get_footer(); ?>
