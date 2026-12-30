<?php
/**
 * The template for displaying Single Dealer Profile Page (Clutch.co Style)
 */

get_header(); ?>

<?php while (have_posts()) : the_post();
    $dealer_id    = get_the_ID();
    $tagline      = get_field('company_tagline');
    $min_order    = get_field('min_order_price');
    $hourly_rate  = get_field('hourly_rate');
    $employees    = get_field('employee_count');
    $is_verified  = get_field('is_verified');
    $rating       = get_field('overall_rating');
    $reviews      = get_field('review_count');
    $phone        = get_field('contact_phone');
    $email        = get_field('contact_email');
    $website      = get_field('website_url');
    $logo         = get_field('company_logo');
    $terms        = get_the_terms($dealer_id, 'car_location');

    $min_order_label = get_field_object('min_order_price')['choices'][$min_order] ?? $min_order;
    $rate_label      = get_field_object('hourly_rate')['choices'][$hourly_rate] ?? $hourly_rate;
    $emp_label       = get_field_object('employee_count')['choices'][$employees] ?? $employees;
?>

<!-- 1. FULL WIDTH DEALER HERO HEADER -->
<header class="cf-hero-full py-5">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-auto">
                <?php if (!empty($logo) && isset($logo['url'])) : ?>
                    <img src="<?php echo esc_url($logo['url']); ?>" alt="<?php the_title_attribute(); ?>" class="rounded-4 bg-white p-2 shadow" style="width:100px; height:100px; object-fit:cover;">
                <?php else : ?>
                    <div class="cf-avatar shadow" style="width:100px; height:100px; font-size:2.5rem; border-radius:1rem;">
                        <?php echo esc_html(substr(get_the_title(), 0, 1)); ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="col-md">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <h1 class="cf-hero-title mb-0 text-white"><?php the_title(); ?></h1>
                    <?php if ($is_verified) : ?>
                        <span class="cf-badge-verified">
                            <i class="bi bi-patch-check-fill"></i> Verified Leader
                        </span>
                    <?php endif; ?>
                </div>

                <?php if ($tagline) : ?>
                    <p class="lead text-light text-opacity-75 mb-3"><?php echo esc_html($tagline); ?></p>
                <?php endif; ?>

                <div class="d-flex flex-wrap align-items-center gap-4 text-white-50 small">
                    <?php if ($rating) : ?>
                        <div class="cf-rating-box">
                            <i class="bi bi-star-fill me-1"></i><?php echo esc_html($rating); ?> 
                            <span class="text-muted fw-normal ms-1">(<?php echo esc_html($reviews); ?> reviews)</span>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($terms) && !is_wp_error($terms)) : ?>
                        <div>
                            <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                            <span class="text-white"><?php echo esc_html(implode(', ', wp_list_pluck($terms, 'name'))); ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if ($website) : ?>
                        <div>
                            <i class="bi bi-globe me-1"></i>
                            <a href="<?php echo esc_url($website); ?>" target="_blank" class="text-white text-decoration-none hover-primary"><?php echo esc_html(preg_replace('#^https?://#', '', $website)); ?></a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-3 text-lg-end">
                <?php if ($phone) : ?>
                    <a href="tel:<?php echo esc_attr($phone); ?>" class="btn btn-primary btn-lg rounded-pill fw-bold w-100 mb-2 shadow">
                        <i class="bi bi-telephone-fill me-1"></i> Contact Dealer
                    </a>
                <?php else : ?>
                    <a href="#inquiry-form" class="btn btn-primary btn-lg rounded-pill fw-bold w-100 mb-2 shadow">
                        <i class="bi bi-envelope-fill me-1"></i> Request Quote
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>

<div class="container pb-5">
    <div class="row g-4">

        <!-- MAIN DETAILS CONTENT -->
        <main class="col-lg-8">
            
            <!-- METRICS SUMMARY BAR -->
            <div class="cf-row-card p-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-info-circle text-primary me-2"></i>Business Metrics Overview</h5>
                <div class="row g-3">
                    <div class="col-6 col-sm-4">
                        <div class="p-3 bg-light rounded-3">
                            <span class="text-muted small d-block mb-1">Min Order Size</span>
                            <strong class="text-dark fs-6"><?php echo esc_html($min_order_label ?: 'N/A'); ?></strong>
                        </div>
                    </div>

                    <div class="col-6 col-sm-4">
                        <div class="p-3 bg-light rounded-3">
                            <span class="text-muted small d-block mb-1">Pricing Tier</span>
                            <strong class="text-dark fs-6"><?php echo esc_html($rate_label ?: 'N/A'); ?></strong>
                        </div>
                    </div>

                    <div class="col-6 col-sm-4">
                        <div class="p-3 bg-light rounded-3">
                            <span class="text-muted small d-block mb-1">Company Size</span>
                            <strong class="text-dark fs-6"><?php echo esc_html($emp_label ?: 'N/A'); ?></strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ABOUT COMPANY -->
            <div class="cf-row-card p-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-building text-primary me-2"></i>About <?php the_title(); ?></h5>
                <div class="content-text leading-relaxed">
                    <?php the_content(); ?>
                </div>
            </div>

            <!-- ACTIVE CAR INVENTORY LISTINGS -->
            <div class="cf-row-card p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-car-front text-success me-2"></i>Active Vehicle Inventory</h5>
                
                <?php
                $car_args = array(
                    'post_type'      => 'car',
                    'posts_per_page' => -1,
                    'meta_query'     => array(
                        array(
                            'key'     => 'associated_dealer',
                            'value'   => $dealer_id,
                            'compare' => '='
                        )
                    )
                );
                $cars_query = new WP_Query($car_args);
                ?>

                <?php if ($cars_query->have_posts()) : ?>
                    <div class="d-flex flex-column gap-3">
                        <?php while ($cars_query->have_posts()) : $cars_query->the_post();
                            $car_price = get_field('car_price');
                            $car_year  = get_field('model_year');
                            $car_fuel  = get_the_terms(get_the_ID(), 'fuel_type');
                            
                            $price_formatted = 'Contact Dealer';
                            if ($car_price >= 10000000) {
                                $price_formatted = '₹' . number_format($car_price / 10000000, 2) . ' Cr';
                            } elseif ($car_price >= 100000) {
                                $price_formatted = '₹' . number_format($car_price / 100000, 2) . ' Lakhs';
                            } elseif ($car_price > 0) {
                                $price_formatted = '₹' . number_format($car_price);
                            }
                        ?>
                            <div class="p-3 border rounded-3 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 hover-primary">
                                <div>
                                    <h6 class="fw-bold mb-1">
                                        <a href="<?php the_permalink(); ?>" class="text-dark text-decoration-none"><?php the_title(); ?></a>
                                    </h6>
                                    <div class="d-flex flex-wrap gap-2 small text-muted">
                                        <?php if ($car_year) : ?><span><i class="bi bi-calendar3"></i> <?php echo $car_year; ?></span><?php endif; ?>
                                        <?php if (!empty($car_fuel)) : ?><span><i class="bi bi-fuel-pump text-danger"></i> <?php echo $car_fuel[0]->name; ?></span><?php endif; ?>
                                    </div>
                                </div>
                                <div class="text-sm-end">
                                    <div class="fw-bold text-success fs-6 mb-1"><?php echo $price_formatted; ?></div>
                                    <a href="<?php the_permalink(); ?>" class="btn btn-sm btn-outline-primary rounded-pill">View Listing</a>
                                </div>
                            </div>
                        <?php endwhile; wp_reset_postdata(); ?>
                    </div>
                <?php else : ?>
                    <p class="text-muted mb-0">No active inventory listings currently published for this dealer.</p>
                <?php endif; ?>

            </div>

        </main>

        <!-- RIGHT INQUIRY SIDEBAR -->
        <aside class="col-lg-4">
            <div id="inquiry-form" class="cf-row-card p-4 sticky-top" style="top: 6rem; z-index: 10;">
                <h5 class="fw-bold mb-3"><i class="bi bi-envelope-paper text-primary me-2"></i>Send Direct Inquiry</h5>
                <?php echo do_shortcode('[contact-form-7 id="c81bb49" title="Dealer Direct Inquiry Form"]'); ?>
            </div>
        </aside>

    </div>
</div>

<?php endwhile; ?>

<?php get_footer(); ?>
