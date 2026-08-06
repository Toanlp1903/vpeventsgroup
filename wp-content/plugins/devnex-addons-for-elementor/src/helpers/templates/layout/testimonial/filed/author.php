<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<?php if (!empty($item['author_name'])) : ?>
    <h4 class="dnetor-testimonial-author-name">
        <?php echo esc_html($item['author_name']) ?>
    </h4>
<?php endif; ?>
