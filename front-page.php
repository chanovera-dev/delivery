<?php
/**
 * The template for displaying the front page
 *
 * This is the template that displays the front page by default.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Delivery
 * @since 1.0.0
 */
get_header(); ?>

<main id="main" class="site-main" role="main">
    <?php
        $directory = get_template_directory() . '/templates';

        $sections = [
            'frontpage/quote-generator',
            'frontpage/tracking',
            'frontpage/hero' => have_rows( 'hero_repeater' ),
            'frontpage/posts' => ! empty( get_posts() ),
            'frontpage/gallery' => have_rows( 'gallery_repeater' ),
            'slideshow-cards-services' => have_rows( 'cards_services_repeater' ),
            'frontpage/supply-chain' => have_rows( 'supply_chain_repeater' ),
            'frontpage/about-us' => have_rows( 'about_us_repeater' ),
            'slideshow-testimonials' => have_rows( 'testimonials_repeater' ),
        ];

        foreach ( $sections as $section => $condition ) {
            if ( is_int( $section ) ) {
                $section   = $condition;
                $condition = true;
            }

            if ( $condition && file_exists( "$directory/$section.php" ) ) {
                include "$directory/$section.php";
            }
        }
    ?>
</main>

<?php get_footer(); ?>