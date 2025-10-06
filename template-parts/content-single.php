<div id="main" class="site-main" role="main">
    <article <?php post_class(); ?> id="<?php the_ID(); ?>">
        <header class="block">
            <?php
                if ( has_post_thumbnail() ) {
                    echo get_the_post_thumbnail( null, 'full', [ 'class' => 'thumbnail background-hero', 'alt'   => get_the_title(), 'loading' => 'lazy', 'data-speed' => '0.25' ] );
                }
            ?>
            <div class="content">
                <?php
                    the_title( '<h1 class="page-title">', '</h1>' );
                ?>
                <div class="date category">
                    <?php
                        echo get_the_date();
                    ?>
                </div>
            </div>
        </header>
        <section class="block">
            <div class="content is-layout-constrained">
                <?php the_content(); ?>
            </div>
        </section>
        <section class="content content-tags">
            <?php
                $tags = get_the_tags();
                if ( $tags ) {
                    echo '<ul class="tags">';
                    foreach ( $tags as $tag ) {
                        echo '<li><a href="' . esc_url( get_tag_link( $tag->term_id ) ) . '">' . esc_html( $tag->name ) . '</a></li>';
                    }
                    echo '</ul>';
                }
            ?>
        </section>
        <section class="block container--posts">
            <?php

                $categories = wp_get_post_categories(get_the_ID());
                $tags = wp_get_post_tags(get_the_ID());
                $args = array(
                    'post_type'      => 'post',
                    'posts_per_page' => 4,
                    'post__not_in'   => array(get_the_ID()),
                    'orderby'        => 'rand',
                    'tax_query'      => array(
                        'relation' => 'OR',
                        array(
                            'taxonomy' => 'category',
                            'field'    => 'term_id',
                            'terms'    => $categories,
                        ),
                        array(
                            'taxonomy' => 'post_tag',
                            'field'    => 'term_id',
                            'terms'    => wp_list_pluck($tags, 'term_id'),
                        ),
                    ),
                );

                $related_posts = new WP_Query($args);

                if ($related_posts->have_posts()) :
            
            ?>

            <div class="content related-posts--title">
                <h2><?php echo esc_html_e( 'Contenido relacionado', 'delivery' ); ?></h2>
            </div>
            
            <div class="content related-posts--list">
                <?php 
                    while ($related_posts->have_posts()) : $related_posts->the_post();
                        get_template_part( 'template-parts/content', 'archive' );
                    endwhile;
                ?>
            </div>
            
            <?php
                wp_reset_postdata();
                endif;
            ?>

            </section>
        <section class="block">
            <?php if ( comments_open() ) : ?>
                <div class="content content-comments">
                    <?php comments_template(); ?>
                </div>
            <?php endif; ?>
        </section>
    </article>
</div>