<?php if (have_rows('help_repeater')) : ?>
<section class="block help">
    <div class="content group-help">
        <?php while (have_rows('help_repeater')) : the_row(); 
            $thumbnail = get_sub_field('card_thumbnail');
            $title = get_sub_field('card_title');
            $text = get_sub_field('card_text');
            $link = get_sub_field('card_link');
            $link_label = get_sub_field('card_link_label');
        ?>
            <div class="card"> 
                <?php if ($thumbnail): ?>
                    <img src="<?php echo esc_url($thumbnail['url']); ?>" alt="<?php echo esc_attr($thumbnail['alt']); ?>" class="card__image">
                <?php endif; ?>
                <div class="card__content">
                        <?php if ($title): ?>
                        <h3 class="card__title"><?php echo esc_html($title); ?></h3>
                    <?php endif; ?>

                    <?php if ($text): ?>
                        <div class="card__text"><?php echo $text; ?></div>
                    <?php endif; ?>

                    <?php if ($link): ?>
                        <a class="card__link" href="<?php echo esc_url($link); ?>">
                            <?php echo esc_html($link_label); ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-right" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708"/>
                            </svg>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</section>
<?php endif; ?>