<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<?php if (!empty($image_html)) : ?>
    <span class="dnetor-testimonial-avatar">
        <?php echo wp_kses_post($image_html); ?>
    </span>
<?php endif; ?>
