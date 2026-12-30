<?php
/**
 * The template for displaying Dealer CPT Archive Page (Full-width Horizontal Layout)
 */

get_header(); ?>

<!-- 1. FULL WIDTH HERO HEADER SECTION -->
<header class="cf-hero-full">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-primary bg-opacity-25 text-white mb-2 px-3 py-2 rounded-pill">
                    <i class="bi bi-shield-check me-1"></i> B2B Verified Directory
                </span>
                <h1 class="cf-hero-title mb-2">Top Automotive Dealers & Fleet Partners</h1>
                <p class="lead text-light text-opacity-75 mb-0">
                    Browse verified dealers, compare business metrics, and connect with trusted automotive suppliers.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <div class="bg-white bg-opacity-10 p-3 rounded-4 backdrop-blur d-inline-block text-start">
                    <div class="text-white-50 small">Active Verified Dealers</div>
                    <div class="h3 mb-0 fw-bold text-white"><?php echo wp_count_posts('dealer')->publish; ?> Partners</div>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="container pb-5">

    <!-- 2. HORIZONTAL FILTER BAR -->
    <section class="cf-filter-bar mb-4">
        <form method="GET" action="<?php echo get_post_type_archive_link('dealer'); ?>" class="row g-3 align-items-end">
            <!-- Keyword Search -->
            <div class="col-md-5">
                <label class="form-label small fw-bold text-secondary mb-1"><i class="bi bi-search me-1"></i> Search Dealer Name</label>
                <?php $search_val = isset($_GET['dealer_search']) ? sanitize_text_field($_GET['dealer_search']) : (isset($_GET['s']) ? get_search_query() : ''); ?>
                <input type="text" name="dealer_search" class="form-control" placeholder="e.g. Apex Fleet, Gujarat Auto..." value="<?php echo esc_attr($search_val); ?>">
            </div>

            <!-- Location Filter -->
            <div class="col-md-4">
                <label class="form-label small fw-bold text-secondary mb-1"><i class="bi bi-geo-alt-fill text-danger me-1"></i> Location</label>
                <?php
                $locations = get_terms(array('taxonomy' => 'car_location', 'hide_empty' => false));
                $selected_loc = isset($_GET['location_filter']) ? sanitize_text_field($_GET['location_filter']) : '';
                ?>
                <select name="location_filter" class="form-select">
                    <option value="">All Locations</option>
                    <?php if (!empty($locations) && !is_wp_error($locations)) : ?>
                        <?php foreach ($locations as $loc) : ?>
                            <option value="<?php echo esc_attr($loc->slug); ?>" <?php selected($selected_loc, $loc->slug); ?>>
                                <?php echo esc_html($loc->name); ?> (<?php echo $loc->count; ?>)
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <!-- Buttons -->
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary rounded-pill w-100 fw-bold">
                    <i class="bi bi-funnel-fill me-1"></i> Filter Results
                </button>
                <a href="<?php echo get_post_type_archive_link('dealer'); ?>" class="btn btn-outline-secondary rounded-pill px-3" title="Reset Filters">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </form>
    </section>

    <!-- 3. DEALER LISTINGS (FULL WIDTH ROWS) -->
    <main>
        <?php if (have_posts()) : ?>
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-secondary fw-semibold">Showing <strong><?php echo $wp_query->found_posts; ?></strong> Verified Dealers</span>
            </div>

            <div class="d-flex flex-column gap-3">
                <?php while (have_posts()) : the_post(); 
                    $tagline      = get_field('company_tagline');
                    $min_order    = get_field('min_order_price');
                    $hourly_rate  = get_field('hourly_rate');
                    $employees    = get_field('employee_count');
                    $is_verified  = get_field('is_verified');
                    $rating       = get_field('overall_rating');
                    $reviews      = get_field('review_count');
                    $phone        = get_field('contact_phone');
                    $logo         = get_field('company_logo');
                    $terms        = get_the_terms(get_the_ID(), 'car_location');
                    
                    $min_order_label = get_field_object('min_order_price')['choices'][$min_order] ?? $min_order;
                    $rate_label      = get_field_object('hourly_rate')['choices'][$hourly_rate] ?? $hourly_rate;
                    $emp_label       = get_field_object('employee_count')['choices'][$employees] ?? $employees;
                ?>
                    <article class="cf-row-card">
                        <div class="row align-items-center g-3">
                            
                            <!-- Dealer Logo / Avatar -->
                            <div class="col-auto">
                                <?php if (!empty($logo) && isset($logo['url'])) : ?>
                                    <img src="<?php echo esc_url($logo['url']); ?>" alt="<?php the_title_attribute(); ?>" class="rounded-3" style="width:64px; height:64px; object-fit:cover;">
                                <?php else : ?>
                                    <div class="cf-avatar">
                                        <?php echo esc_html(substr(get_the_title(), 0, 1)); ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Content Details -->
                            <div class="col-md">
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    <h2 class="h5 fw-bold mb-0">
                                        <a href="<?php the_permalink(); ?>" class="text-decoration-none text-dark">
                                            <?php the_title(); ?>
                                        </a>
                                    </h2>
                                    <?php if ($is_verified) : ?>
                                        <span class="cf-badge-verified">
                                            <i class="bi bi-patch-check-fill"></i> Verified Leader
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <?php if ($tagline) : ?>
                                    <p class="text-secondary small mb-2"><?php echo esc_html($tagline); ?></p>
                                <?php endif; ?>

                                <!-- Rating & Location -->
                                <div class="d-flex flex-wrap align-items-center gap-3 mb-2">
                                    <?php if ($rating) : ?>
                                        <div class="cf-rating-box">
                                            <i class="bi bi-star-fill me-1"></i><?php echo esc_html($rating); ?>
                                            <span class="text-muted fw-normal ms-1">(<?php echo esc_html($reviews ?: 0); ?> reviews)</span>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (!empty($terms) && !is_wp_error($terms)) : ?>
                                        <div class="small text-secondary fw-semibold">
                                            <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                                            <?php echo esc_html(implode(', ', wp_list_pluck($terms, 'name'))); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Metric Pills -->
                                <div class="d-flex flex-wrap gap-2">
                                    <?php if ($min_order_label) : ?>
                                        <span class="cf-metric-pill"><i class="bi bi-bag-check text-primary"></i> Min: <?php echo esc_html($min_order_label); ?></span>
                                    <?php endif; ?>

                                    <?php if ($rate_label) : ?>
                                        <span class="cf-metric-pill"><i class="bi bi-currency-rupee text-success"></i> Rate: <?php echo esc_html($rate_label); ?></span>
                                    <?php endif; ?>

                                    <?php if ($emp_label) : ?>
                                        <span class="cf-metric-pill"><i class="bi bi-people text-info"></i> <?php echo esc_html($emp_label); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Right CTA Buttons -->
                            <div class="col-md-3 text-md-end border-start-md pt-3 pt-md-0">
                                <div class="d-flex flex-column gap-2">
                                    <?php if ($phone) : ?>
                                        <a href="tel:<?php echo esc_attr($phone); ?>" class="btn btn-primary rounded-pill fw-semibold">
                                            <i class="bi bi-telephone-fill me-1"></i> Contact Dealer
                                        </a>
                                    <?php else : ?>
                                        <a href="<?php the_permalink(); ?>" class="btn btn-primary rounded-pill fw-semibold">
                                            <i class="bi bi-envelope-fill me-1"></i> Request Quote
                                        </a>
                                    <?php endif; ?>

                                    <a href="<?php the_permalink(); ?>" class="btn btn-outline-secondary rounded-pill">
                                        View Profile <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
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
                <i class="bi bi-building-exclamation display-4 text-muted mb-3"></i>
                <h4>No Dealers Found</h4>
                <p class="text-secondary">Try adjusting your filter choices or search keywords.</p>
                <a href="<?php echo get_post_type_archive_link('dealer'); ?>" class="btn btn-outline-primary rounded-pill px-4">View All Dealers</a>
            </div>
        <?php endif; ?>
    </main>

</div>

<?php get_footer(); ?>
