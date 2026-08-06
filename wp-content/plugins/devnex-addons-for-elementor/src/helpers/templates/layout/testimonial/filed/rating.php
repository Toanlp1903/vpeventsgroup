<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<?php if (!empty($html_rating)) : ?>
    <div class="dnetor-testimonial-rating">
        <?php foreach ($html_rating as $rating) : ?>
            <span><?php echo wp_kses_post($rating); ?></span>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
