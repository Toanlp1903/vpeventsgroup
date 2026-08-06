<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<?php if (!empty($quote_icon_html)) : ?>
    <div class="dnetor-testimonial-quote">
        <?php echo wp_kses_post($quote_icon_html); ?>
    </div>
<?php endif; ?>
