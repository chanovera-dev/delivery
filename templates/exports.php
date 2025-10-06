<?php
/**
 * Template name: Exportaciones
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
                    if( $subtitle = get_field( 'exports_subtitle' ) ) :
                        echo '<h2 class="subtitle">' . esc_html__( $subtitle ) . '</h2>';
                    endif;
                ?>
            </div>
        </header>
        <section class="block about-exports">
            <div class="content">
                <div>
                    <h3>Nuestra misión de exportación</h3>
                    <p>Desde 1997, Yabba Express ha sido pionera en mensajería, ofreciendo soluciones para el envío de alimentos y medicamentos a Estados Unidos y Canadá, superando las limitaciones de otras empresas.</p>
                </div>
                <div>
                    <h3>Compromiso con nuestros clientes</h3>
                    <p>Nos especializamos en entender las necesidades de nuestros clientes, brindando un servicio confiable y eficiente para el envío de productos esenciales, garantizando que sus seres queridos reciban lo que necesitan sin restricciones.</p>
                </div>
            </div>
        </section>
        <section class="block container--posts">
            <div class="content">
                <?php
                    // Query personalizada para post type 'export'
                    $args = array(
                        'post_type'      => 'export',
                        'post_status'    => 'publish',
                        'posts_per_page' => 10, // Puedes ajustar el número
                        'paged'          => get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1,
                        'orderby'        => 'date',
                        'order'          => 'DESC',
                    );

                    $export_query = new WP_Query( $args );

                    if ( $export_query->have_posts() ) {

                        while ( $export_query->have_posts() ) {
                            $export_query->the_post();
                            get_template_part( 'template-parts/content', 'archive' );
                        }

                        the_posts_pagination( array(
                            'mid_size'  => 2,
                            'prev_text' => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-left" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0"/></svg> Anterior',
                            'next_text' => 'Siguiente <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-right" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708"/></svg>',
                        ) );

                    } else {

                        echo '<p>' . esc_html__( 'No se han encontrado artículos', 'delivery' ) . '</p>';

                    }

                    wp_reset_postdata();
                ?>
            </div>
        </section>
    </article>
</div>
<?php get_footer(); ?>