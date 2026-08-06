<?php
if (!defined('ABSPATH')) {
    exit;
} ?>
<?php if (get_the_excerpt() && $settings['enable_excerpt'] === 'yes') : ?>
    <div class="dnetor-post-excerpt">
        <?php echo wp_kses_post(wp_trim_words(get_the_excerpt(), $settings['excerpt_trim_words'])); ?>
    </div>
<?php endif; ?>
