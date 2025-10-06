<?php
/**
 * Template name: Servicios
 */
get_header(); ?>
<div id="main" class="site-main" role="main">
    <article class="page" id="<?php the_ID(); ?>">
        <header class="block">
            <?php
                if ( has_post_thumbnail() ) {
                    echo get_the_post_thumbnail( null, 'full', [ 'class' => 'thumbnail background-hero', 'alt'   => get_the_title(), 'loading' => 'lazy', 'data-speed' => '0.25' ] );
                }
            ?>
            <div class="content minus-width">
                <?php
                    the_title( '<h1 class="page-title">', '</h1>' );
                    if( $subtitle = get_field( 'services_subtitle' ) ) :
                        echo '<h2 class="subtitle">' . esc_html__( $subtitle ) . '</h2>';
                    endif;
                ?>
            </div>
            <div class="content minus-width second-title-section">
                <?php
                    if( $second_title = get_field( 'services_second_title' ) ) :
                        echo '<h2 class="title">' . esc_html__( $second_title ) . '</h2>';
                    endif;

                    if( $second_subtitle = get_field( 'services_second_subtitle' ) ) :
                        echo '<h3 class="subtitle">' . esc_html__( $second_subtitle ) . '</h3>';
                    endif;
                ?>
            </div>
        </header>
        <?php
            $template_parts = [
                'slideshow-services',
                'group-services',
                'slideshow-cards-services',
                'slideshow-testimonials',
                'services-help'
            ];

            foreach ($template_parts as $part) {
                get_template_part('templates/' . $part);
            }
        ?>
    </article>
</div>
<?php get_footer(); ?>