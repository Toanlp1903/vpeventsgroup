<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<?php if (!empty($item['client_say'])) : ?>
    <div class="dnetor-testimonial-content">
        <div class="dnetor-testimonial-client-say">
            <?php echo wp_kses_post($item['client_say']) ?>
        </div>
    </div>
<?php endif; ?>

