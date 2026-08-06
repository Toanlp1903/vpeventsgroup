<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * View template for Counter widget
 *
 * @package DEVNEX\Templates
 */

$this->add_render_attribute('counter', [
    'class' => 'dnetor-counter-number',
    'data-duration' => $settings['duration'],
    'data-to-value' => $settings['ending_number'],
    'data-from-value' => $settings['starting_number'],
]);

if (!empty($settings['thousand_separator'])) {
    $delimiter = empty($settings['thousand_separator_char']) ? ',' : $settings['thousand_separator_char'];
    $this->add_render_attribute('counter', 'data-delimiter', $delimiter);
}

$view = 'layout_01';

if (!empty($settings['view'])) {
    $view = $settings['view'];
}
?>
<div class="dnetor-counter dnetor-counter-<?php echo esc_attr($view); ?>">
    <div class="dnetor-counter-number-wrapper">
        <span class="dnetor-counter-prefix"><?php $this->print_unescaped_setting('prefix'); ?></span>
        <span <?php $this->print_render_attribute_string('counter'); ?>><?php $this->print_unescaped_setting('starting_number'); ?></span>
        <span class="dnetor-counter-suffix"><?php $this->print_unescaped_setting('suffix'); ?></span>
    </div>
    <?php if ($settings['title']) : ?>
        <div class="dnetor-counter-title"><?php $this->print_unescaped_setting('title'); ?></div>
    <?php endif; ?>
</div>