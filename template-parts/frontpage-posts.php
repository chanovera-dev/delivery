<article class="post">
    <div class="post--content">
        <div class="post--date"><?= get_the_date(); ?></div>
        <a href="<?php the_permalink(); ?>" class="post--permalink">
            <?php the_title( '<h3 class="post--title">', '</h3>' ); ?>
        </a>
    </div>
</article>