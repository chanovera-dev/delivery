<article class="post">
    <header class="post--header">
        <?php
            if ( has_post_thumbnail() ) {
                echo get_the_post_thumbnail( null, 'media', [ 'class' => 'thumbnail', 'alt'   => get_the_title(), 'loading' => 'lazy' ] );
            }
        ?>
    </header>
    <div class="post--content">
        <a href="<?php the_permalink(); ?>" class="post--permalink">
            <?php the_title( '<h3 class="post--title">', '</h3>' ); ?>
        </a>
    </div>
</article>