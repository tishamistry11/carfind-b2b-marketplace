<?php
/**
 * The template for displaying Single Car Detail Page (Vehicle Listing)
 */

get_header(); ?>

<?php while (have_posts()) : the_post();
    $car_id         = get_the_ID();
    $price          = get_field('car_price');
    $year           = get_field('model_year');
    $mileage        = get_field('mileage');
    $vin            = get_field('vin_number');
    $trans          = get_field('transmission_type');
    $stock          = get_field('stock_status');
    $dealer_obj     = get_field('associated_dealer');

    $fuel_terms     = get_the_terms($car_id, 'fuel_type');
    $body_terms     = get_the_terms($car_id, 'body_type');
    $location_terms = get_the_terms($car_id, 'car_location');
    $feature_terms  = get_the_terms($car_id, 'car_feature');
    $brand_terms    = get_the_terms($car_id, 'car_brand');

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

<!-- 1. FULL WIDTH VEHICLE HERO HEADER -->
<header class="cf-hero-full py-5">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-md-8">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <?php if (!empty($body_terms)) : ?>
                        <span class="badge bg-secondary bg-opacity-25 text-white px-3 py-1 rounded-pill">
                            <?php echo esc_html($body_terms[0]->name); ?>
                        </span>
                    <?php endif; ?>

                    <?php if (!empty($brand_terms)) : ?>
                        <span class="badge bg-primary bg-opacity-25 text-white px-3 py-1 rounded-pill">
                            <?php echo esc_html($brand_terms[0]->name); ?>
                        </span>
                    <?php endif; ?>
                </div>

                <h1 class="cf-hero-title mb-3 text-white"><?php the_title(); ?></h1>

                <!-- Specs Pills -->
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <?php if ($year) : ?>
                        <span class="badge bg-white bg-opacity-10 text-white px-3 py-2 rounded-3"><i class="bi bi-calendar3 me-1"></i> Year: <?php echo esc_html($year); ?></span>
                    <?php endif; ?>

                    <?php if (!empty($fuel_terms)) : ?>
                        <span class="badge bg-white bg-opacity-10 text-white px-3 py-2 rounded-3"><i class="bi bi-fuel-pump text-danger me-1"></i> Fuel: <?php echo esc_html($fuel_terms[0]->name); ?></span>
                    <?php endif; ?>

                    <?php if ($trans) : ?>
                        <span class="badge bg-white bg-opacity-10 text-white px-3 py-2 rounded-3"><i class="bi bi-gear-wide-connected text-primary me-1"></i> <?php echo esc_html(ucfirst($trans)); ?></span>
                    <?php endif; ?>

                    <?php if (!empty($location_terms)) : ?>
                        <span class="badge bg-white bg-opacity-10 text-white px-3 py-2 rounded-3"><i class="bi bi-geo-alt-fill text-danger me-1"></i> <?php echo esc_html($location_terms[0]->name); ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Price Box -->
            <div class="col-md-4 text-md-end">
                <div class="bg-white bg-opacity-10 p-4 rounded-4 backdrop-blur d-inline-block text-start text-md-end w-100">
                    <span class="text-white-50 small d-block mb-1">Dealer Price (Ex-Showroom)</span>
                    <div class="display-6 fw-bold text-success mb-2"><?php echo esc_html($price_formatted); ?></div>
                    <a href="#inquiry-box" class="btn btn-success btn-lg rounded-pill fw-bold w-100 shadow">
                        <i class="bi bi-envelope-fill me-1"></i> Request Quote
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="container pb-5">
    <div class="row g-4">

        <!-- MAIN DETAILS CONTENT -->
        <main class="col-lg-8">

            <!-- VEHICLE FEATURED PHOTO GALLERY SECTION -->
            <?php if (has_post_thumbnail()) : ?>
                <div class="cf-row-card p-0 overflow-hidden mb-4 border-0 shadow-sm position-relative">
                    <div class="ratio ratio-16x9 bg-dark">
                        <?php the_post_thumbnail('full', ['class' => 'w-100 h-100 object-fit-cover rounded-top-3', 'alt' => get_the_title()]); ?>
                    </div>
                    <div class="p-3 bg-dark bg-opacity-90 text-white d-flex align-items-center justify-content-between border-top border-secondary border-opacity-25">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-camera-fill text-primary fs-5"></i>
                            <span class="fw-semibold">Vehicle Showcase Photo</span>
                        </div>
                        <span class="badge bg-primary bg-opacity-25 text-primary border border-primary border-opacity-50 px-3 py-2 rounded-pill">
                            <i class="bi bi-patch-check-fill me-1"></i> Verified HD Vehicle Image
                        </span>
                    </div>
                </div>
            <?php endif; ?>

            <!-- DESCRIPTION -->
            <div class="cf-row-card p-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-card-text text-primary me-2"></i>Vehicle Overview</h5>
                <div class="content-text leading-relaxed">
                    <?php the_content(); ?>
                </div>
            </div>

            <!-- SPECIFICATIONS TABLE -->
            <div class="cf-row-card p-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-list-check text-primary me-2"></i>Key Vehicle Specifications</h5>
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0 align-middle">
                        <tbody>
                            <tr>
                                <th style="width:35%;" class="text-secondary fw-semibold">Model Year</th>
                                <td class="fw-bold text-dark"><?php echo esc_html($year ?: 'N/A'); ?></td>
                            </tr>
                            <tr>
                                <th class="text-secondary fw-semibold">Fuel Type</th>
                                <td class="fw-bold text-dark"><?php echo esc_html(!empty($fuel_terms) ? $fuel_terms[0]->name : 'N/A'); ?></td>
                            </tr>
                            <tr>
                                <th class="text-secondary fw-semibold">Transmission</th>
                                <td class="fw-bold text-dark"><?php echo esc_html(ucfirst($trans ?: 'N/A')); ?></td>
                            </tr>
                            <tr>
                                <th class="text-secondary fw-semibold">Odometer / Mileage</th>
                                <td class="fw-bold text-dark"><?php echo esc_html($mileage ? number_format($mileage) . ' km' : 'N/A'); ?></td>
                            </tr>
                            <tr>
                                <th class="text-secondary fw-semibold">VIN Number</th>
                                <td class="fw-bold text-dark"><code><?php echo esc_html($vin ?: 'N/A'); ?></code></td>
                            </tr>
                            <tr>
                                <th class="text-secondary fw-semibold">Availability Status</th>
                                <td>
                                    <span class="badge bg-success-subtle text-success border border-success fw-bold px-3 py-1 rounded-pill">
                                        <?php echo esc_html(ucwords(str_replace('_', ' ', $stock ?: 'In Stock'))); ?>
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- INCLUDED FEATURES -->
            <?php if (!empty($feature_terms) && !is_wp_error($feature_terms)) : ?>
                <div class="cf-row-card p-4 mb-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-star-fill text-warning me-2"></i>Included Features & Equipment</h5>
                    <div class="row g-2">
                        <?php foreach ($feature_terms as $ft) : ?>
                            <div class="col-6 col-sm-4">
                                <div class="p-2 border rounded-3 bg-light d-flex align-items-center gap-2 small fw-semibold">
                                    <i class="bi bi-check-circle-fill text-success"></i>
                                    <span><?php echo esc_html($ft->name); ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- LINKED DEALER PROFILE CARD -->
            <?php if ($dealer_obj) :
                $dealer_id       = is_object($dealer_obj) ? $dealer_obj->ID : $dealer_obj;
                $dealer_name     = get_the_title($dealer_id);
                $dealer_link     = get_permalink($dealer_id);
                $dealer_tagline  = get_field('company_tagline', $dealer_id);
                $dealer_rating   = get_field('overall_rating', $dealer_id);
                $dealer_reviews  = get_field('review_count', $dealer_id);
                $dealer_verified = get_field('is_verified', $dealer_id);
                $dealer_logo     = get_field('company_logo', $dealer_id);
                $dealer_phone    = get_field('contact_phone', $dealer_id);
            ?>
                <div class="cf-row-card p-4 border-primary border-opacity-50 shadow-sm">
                    <span class="text-muted small d-block mb-2">Vehicle Listed & Sold By Dealer:</span>
                    <div class="row align-items-center g-3">
                        <div class="col-auto">
                            <?php if (!empty($dealer_logo) && isset($dealer_logo['url'])) : ?>
                                <img src="<?php echo esc_url($dealer_logo['url']); ?>" alt="<?php echo esc_attr($dealer_name); ?>" class="rounded-3" style="width:60px; height:60px; object-fit:cover;">
                            <?php else : ?>
                                <div class="cf-avatar" style="width:60px; height:60px; font-size:1.5rem;">
                                    <?php echo esc_html(substr($dealer_name, 0, 1)); ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="col">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <h4 class="h5 fw-bold mb-0">
                                    <a href="<?php echo esc_url($dealer_link); ?>" class="text-dark text-decoration-none"><?php echo esc_html($dealer_name); ?></a>
                                </h4>
                                <?php if ($dealer_verified) : ?>
                                    <span class="cf-badge-verified"><i class="bi bi-patch-check-fill"></i> Verified</span>
                                <?php endif; ?>
                            </div>
                            <p class="text-secondary small mb-2"><?php echo esc_html($dealer_tagline); ?></p>
                            <?php if ($dealer_rating) : ?>
                                <div class="cf-rating-box small">
                                    <i class="bi bi-star-fill me-1"></i><?php echo esc_html($dealer_rating); ?> (<?php echo esc_html($dealer_reviews); ?> reviews)
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-3 text-md-end">
                            <a href="<?php echo esc_url($dealer_link); ?>" class="btn btn-outline-primary rounded-pill btn-sm w-100 mb-2">View Dealer Profile</a>
                            <?php if ($dealer_phone) : ?>
                                <a href="tel:<?php echo esc_attr($dealer_phone); ?>" class="btn btn-primary rounded-pill btn-sm w-100 fw-semibold"><i class="bi bi-telephone-fill me-1"></i> Call Dealer</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

        </main>

        <!-- RIGHT INQUIRY SIDEBAR -->
        <aside class="col-lg-4">
            <div id="inquiry-box" class="cf-row-card p-4 sticky-top" style="top: 6rem; z-index: 10;">
                <h5 class="fw-bold mb-2"><i class="bi bi-tag-fill text-success me-2"></i>Request Price Quote</h5>
                <p class="text-secondary small mb-3">Submit your business inquiry to receive exact pricing & delivery details.</p>

                <?php echo do_shortcode('[contact-form-7 id="c7fac70" title="Vehicle Quote Form"]'); ?>
            </div>
        </aside>

    </div>
</div>

<?php endwhile; ?>

<?php get_footer(); ?>
