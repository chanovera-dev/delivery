<article class="post">
    <header class="post--header">
        <?php
            if ( ! has_post_thumbnail() == false ) {
                if ( has_post_thumbnail() ) {
                    $permalink = get_permalink();
                    $thumbnail = get_the_post_thumbnail( null, 'media', ['class' => 'thumbnail', 'alt'   => get_the_title(), 'loading' => 'lazy']);
                    echo "<a href='$permalink'>$thumbnail</a>";
                }
            }
        ?>
    </header><!-- .archive-post--header -->
    <div class="post--content">
        <?php the_category(); ?>
        <?php the_title( '<h3 class="post--title">', '</h3>' ); ?>
        <a href="<?php the_permalink(); ?>" class="btn read-more">
            <?php esc_html_e( 'Descubrir', 'delivery' ); ?>
        </a>
    </div><!-- .archive-post--content -->
</article><!-- .archive-post -->