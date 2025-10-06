<?php
/**
 * Template name: Rastreo
 */
get_header(); ?>
<div id="main" class="site-main" role="main">
    <article class="page" id="<?php the_ID(); ?>">
        <section id="rastreo" class="block">
            <?= get_the_post_thumbnail( null, 'full', [ 'class' => 'background-tracking background-parallax background-hero', 'alt' => get_the_title(), 'loading' => 'lazy' ] ); ?>
            <div class="content">
                <div class="iframe--wrapper">
                    <iframe
                        title="Widget de seguimiento de envíos"
                        src="https://postal.ninja/widget/tracker"
                        style="width: 100%; height: 300px;"
                        frameborder="0">
                    </iframe>
                </div>
            </div>
        </section>
    </article>
</div>
<?php get_footer(); ?>