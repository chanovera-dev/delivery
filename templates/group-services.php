<?php if (have_rows('solutions_repeater')) : ?>
<section class="block group-services">
    <div class="content">
        <?php
        $block_title = get_field('solutions_title');
        $background_image = get_field('solutions_title_background'); // campo imagen ACF

        if ($block_title):
            $background_url = is_array($background_image) ? $background_image['url'] : $background_image;
        ?>
            <h2 class="title-section solutions"
                style="
                    <?php if ($background_url): ?>
                        background-image: url('<?php echo esc_url($background_url); ?>');
                    <?php endif; ?>
                ">
                <?php echo esc_html($block_title); ?>
            </h2>
        <?php endif; ?>
    </div>
    <div class="content group-solutions">
        <?php while (have_rows('solutions_repeater')) : the_row(); 
            $category = get_sub_field('solution_category');
            $title = get_sub_field('solution_title');
            $text = get_sub_field('solution_text');
            $link = get_sub_field('solution_link');
            $link_label = get_sub_field('solution_link_label');
        ?>
            <div class="solution">
                <?php if ($category): ?>
                    <span class="solution__category"><?php echo esc_html($category); ?></span>
                <?php endif; ?>
                
                <?php if ($title): ?>
                    <h3 class="solution__title"><?php echo esc_html($title); ?></h3>
                <?php endif; ?>

                <?php if ($text): ?>
                    <div class="solution__text"><?php echo $text; ?></div>
                <?php endif; ?>

                <?php if ($link): ?>
                    <a class="solution__link" href="<?php echo esc_url($link); ?>"><?= esc_html__($link_label); ?></a>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    </div>
</section>
<?php endif; ?>