<?php
/**
 * Main Index Template for CarFind Theme
 */

get_header(); ?>

<div class="container py-5">
    <?php if (have_posts()) : ?>
        <h1 class="fw-bold mb-4">Latest Updates</h1>
        <div class="row g-4">
            <?php while (have_posts()) : the_post(); ?>
                <div class="col-md-6">
                    <div class="cf-row-card p-4 h-100">
                        <h2 class="h5 fw-bold mb-2">
                            <a href="<?php the_permalink(); ?>" class="text-dark text-decoration-none"><?php the_title(); ?></a>
                        </h2>
                        <div class="text-secondary small mb-3"><?php the_excerpt(); ?></div>
                        <a href="<?php the_permalink(); ?>" class="btn btn-sm btn-outline-primary rounded-pill">Read More <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else : ?>
        <div class="cf-row-card p-5 text-center">
            <h4>No Content Found</h4>
            <p class="text-secondary">Sorry, no posts matched your criteria.</p>
        </div>
    <?php endif; ?>
</div>

<?php get_footer(); ?>
