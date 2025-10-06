<div id="main" class="site-main" role="main">
    <article class="page" id="<?php the_ID(); ?>">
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
                <?php
                    if ( function_exists('wp_breadcrumbs') ) {
                        wp_breadcrumbs();
                    }
                ?>
            </div>
        </header>
        <section class="block">
            <div class="content is-layout-constrained">
                <?php the_content(); ?>
            </div>
        </section>
    </article>
</div>