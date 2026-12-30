<?php
/**
 * Default Page Template for CarFind Theme
 */

get_header(); ?>

<?php while (have_posts()) : the_post(); ?>
    <!-- PAGE HERO HEADER -->
    <header class="cf-hero-full py-5 text-center text-md-start">
        <div class="container">
            <h1 class="cf-hero-title mb-2 text-white"><?php the_title(); ?></h1>
            <p class="lead text-light text-opacity-75 mb-0">CarFind B2B Automotive Directory & Marketplace</p>
        </div>
    </header>

    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <article class="cf-row-card p-4 p-md-5 shadow-sm">
                    <div class="content-text leading-relaxed">
                        <?php the_content(); ?>
                    </div>
                </article>
            </div>
        </div>
    </div>
<?php endwhile; ?>

<?php get_footer(); ?>
