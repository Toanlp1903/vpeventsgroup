<?php if (!defined('ABSPATH')) {
    exit;
} ?>

<label class="dnetor-toggle-switch-header">
    <input type="checkbox" class="dnetor-toggle-switch-checkbox">
    <span class="dnetor-toggle-slider round"></span>
    <span class="dnetor-toggle-switch-first">
    <?php if (!empty($settings['first_heading'])) : ?>
        <?php echo esc_html($settings['first_heading']); ?>
    <?php endif; ?>
  </span>
    <span class="dnetor-toggle-switch-last">
    <?php if (!empty($settings['last_heading'])) : ?>
        <?php echo esc_html($settings['last_heading']); ?>
    <?php endif; ?>
  </span>
</label>