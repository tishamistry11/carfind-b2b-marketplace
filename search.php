<?php
/**
 * Search Results Template for CarFind Custom Theme
 */

get_header(); ?>

<!-- 1. HERO HEADER SECTION -->
<header class="cf-hero-full py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-primary bg-opacity-25 text-white mb-2 px-3 py-2 rounded-pill">
                    <i class="bi bi-search me-1"></i> Global Search Results
                </span>
                <h1 class="cf-hero-title mb-2">
                    Search Results for: <span class="text-warning">"<?php echo get_search_query(); ?>"</span>
                </h1>
                <p class="lead text-light text-opacity-75 mb-0">
                    Found <strong><?php echo $wp_query->found_posts; ?></strong> matching items across dealers, vehicles, and pages.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <div class="bg-white bg-opacity-10 p-3 rounded-4 backdrop-blur d-inline-block text-start">
                    <div class="text-white-50 small">Matched Results</div>
                    <div class="h3 mb-0 fw-bold text-white"><?php echo $wp_query->found_posts; ?> Items</div>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="container pb-5">

    <!-- 2. SEARCH BAR & FILTERS -->
    <section class="cf-filter-bar mb-4">
        <form method="GET" action="<?php echo esc_url(home_url('/')); ?>" class="row g-3 align-items-end">
            <div class="col-md-9">
                <label class="form-label small fw-bold text-secondary mb-1"><i class="bi bi-search me-1"></i> Search Keyword</label>
                <input type="text" name="s" class="form-control form-control-lg" placeholder="Type vehicle model, dealer name, city, or service..." value="<?php echo get_search_query(); ?>" required>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary btn-lg rounded-pill w-100 fw-bold">
                    <i class="bi bi-search me-1"></i> Search Again
                </button>
            </div>
        </form>
    </section>

    <!-- 3. SEARCH RESULTS LISTING (FULL WIDTH ROWS) -->
    <main>
        <?php if (have_posts()) : ?>
            <div class="d-flex flex-column gap-3">
                <?php while (have_posts()) : the_post();
                    $post_type = get_post_type();
                    
                    // Customize badge by post type
                    $badge_label = 'Post';
                    $badge_color = 'bg-secondary';
                    $icon_class  = 'bi-file-text';

                    if ($post_type === 'car') {
                        $badge_label = 'Vehicle Listing';
                        $badge_color = 'bg-success';
                        $icon_class  = 'bi-car-front';
                    } elseif ($post_type === 'dealer') {
                        $badge_label = 'Dealer Profile';
                        $badge_color = 'bg-primary';
                        $icon_class  = 'bi-building';
                    }
                ?>
                    <article class="cf-row-card">
                        <div class="row align-items-center g-3">
                            
                            <!-- Icon / Type -->
                            <div class="col-auto">
                                <div class="cf-avatar bg-dark text-white">
                                    <i class="bi <?php echo $icon_class; ?>"></i>
                                </div>
                            </div>

                            <!-- Result Content -->
                            <div class="col-md">
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    <span class="badge <?php echo $badge_color; ?> bg-opacity-25 text-dark small px-2 py-1">
                                        <?php echo esc_html($badge_label); ?>
                                    </span>
                                    <h2 class="h5 fw-bold mb-0">
                                        <a href="<?php the_permalink(); ?>" class="text-decoration-none text-dark">
                                            <?php the_title(); ?>
                                        </a>
                                    </h2>
                                </div>

                                <p class="text-secondary small mb-2">
                                    <?php echo wp_trim_words(get_the_excerpt() ?: get_the_content(), 22); ?>
                                </p>

                                <?php if ($post_type === 'car') : 
                                    $price = get_field('car_price');
                                    $fuel  = get_the_terms(get_the_ID(), 'fuel_type');
                                    $loc   = get_the_terms(get_the_ID(), 'car_location');
                                ?>
                                    <div class="d-flex flex-wrap gap-2 small">
                                        <?php if ($price) : ?><span class="fw-bold text-success">Price: ₹<?php echo number_format($price / 100000, 2); ?> Lakhs</span><?php endif; ?>
                                        <?php if (!empty($fuel)) : ?><span class="cf-metric-pill py-0 px-2 small"><?php echo $fuel[0]->name; ?></span><?php endif; ?>
                                        <?php if (!empty($loc)) : ?><span class="cf-metric-pill py-0 px-2 small"><i class="bi bi-geo-alt text-danger"></i> <?php echo $loc[0]->name; ?></span><?php endif; ?>
                                    </div>
                                <?php elseif ($post_type === 'dealer') : 
                                    $tagline = get_field('company_tagline');
                                    $rating  = get_field('overall_rating');
                                    $loc     = get_the_terms(get_the_ID(), 'car_location');
                                ?>
                                    <div class="d-flex flex-wrap gap-2 small">
                                        <?php if ($rating) : ?><span class="cf-rating-box small"><i class="bi bi-star-fill me-1"></i><?php echo $rating; ?></span><?php endif; ?>
                                        <?php if (!empty($loc)) : ?><span class="cf-metric-pill py-0 px-2 small"><i class="bi bi-geo-alt text-danger"></i> <?php echo esc_html(implode(', ', wp_list_pluck($loc, 'name'))); ?></span><?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Right CTA -->
                            <div class="col-md-3 text-md-end border-start-md pt-3 pt-md-0">
                                <a href="<?php the_permalink(); ?>" class="btn btn-outline-primary rounded-pill fw-semibold w-100">
                                    View Result <i class="bi bi-arrow-right ms-1"></i>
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
            <!-- FALLBACK DEMO MATCHES (CLUTCH.CO STYLE) -->
            <div class="card border-0 bg-primary bg-opacity-10 rounded-4 p-4 mb-4">
                <div class="d-flex align-items-center">
                    <i class="bi bi-lightbulb-fill text-warning fs-3 me-3"></i>
                    <div>
                        <h5 class="fw-bold mb-1 text-dark">AI Directory Recommendations</h5>
                        <p class="mb-0 small text-secondary">The AI Assistant above is processing your request. Below are top available vehicle fleets & verified dealers from our directory:</p>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-column gap-3">
                <?php
                $fallback_query = new WP_Query(array(
                    'post_type'      => array('car', 'dealer'),
                    'posts_per_page' => 6,
                ));
                if ($fallback_query->have_posts()) :
                    while ($fallback_query->have_posts()) : $fallback_query->the_post();
                        $post_type = get_post_type();
                        $badge_label = ($post_type === 'car') ? 'Vehicle Listing' : 'Dealer Profile';
                        $badge_color = ($post_type === 'car') ? 'bg-success' : 'bg-primary';
                        $icon_class  = ($post_type === 'car') ? 'bi-car-front' : 'bi-building';
                ?>
                        <article class="cf-row-card">
                            <div class="row align-items-center g-3">
                                <div class="col-auto">
                                    <div class="cf-avatar bg-dark text-white">
                                        <i class="bi <?php echo $icon_class; ?>"></i>
                                    </div>
                                </div>
                                <div class="col-md">
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                        <span class="badge <?php echo $badge_color; ?> bg-opacity-25 text-dark small px-2 py-1">
                                            <?php echo esc_html($badge_label); ?>
                                        </span>
                                        <h2 class="h5 fw-bold mb-0">
                                            <a href="<?php the_permalink(); ?>" class="text-decoration-none text-dark">
                                                <?php the_title(); ?>
                                            </a>
                                        </h2>
                                    </div>
                                    <p class="text-secondary small mb-2">
                                        <?php echo wp_trim_words(get_the_excerpt() ?: get_the_content(), 22); ?>
                                    </p>
                                </div>
                                <div class="col-md-3 text-md-end">
                                    <a href="<?php the_permalink(); ?>" class="btn btn-outline-primary rounded-pill fw-semibold w-100">
                                        View Listing <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                <?php 
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>
            </div>
        <?php endif; ?>
    </main>

</div>

<?php get_footer(); ?>
