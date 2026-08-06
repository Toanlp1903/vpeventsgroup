<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="dnetor-post-thumbnail">
    <?php if (has_post_thumbnail()) : ?>
        <a href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
            <?php the_post_thumbnail('full', array('class' => 'attachment-full size-full wp-post-image', 'alt' => get_the_title(), 'decoding' => 'async')); ?>
        </a>
    <?php else: ?>
        <img src="<?php echo esc_url(DEVNEX_URI . 'assets/images/image-default.jpg'); ?>" alt=""/>
    <?php endif; ?>
</div>

