<?php
if (!defined('ABSPATH')) {
    exit;
}
/**
 * View template for Testimonial widget
 *
 * @package DEVNEX\Templates
 */

$container_class = ["dnetor-radial-progress layout-{$settings['layout']}"];

if (!empty($settings['progress_delay'])) {
    $this->add_render_attribute("container", "data-delay", $settings['progress_delay'] ?? 0);
}
if (!empty($settings['progress_speed'])) {
    $this->add_render_attribute("container", "data-speed", $settings['progress_speed'] ?? 1000);
}

$this->add_render_attribute('container', 'class', $container_class);
?>
<div <?php $this->print_render_attribute_string("container") ?>>
    <div class="radial-progress-inner">
        <div class="dnetor-radial-progress-text">
            <div class="dnetor-progress-number"><?php echo esc_html($settings["progress_number"]) ?></div>
            <?php if($settings['layout'] === '01') : ?>
                <div class="dnetor-progress-text"><?php echo esc_html($settings["progress_text"]) ?></div>
            <?php endif; ?>
        </div>
        <svg viewBox="0 0 36 36" class="radial-progress-svg blue">
            <path class="radial-progress-circle-bg" d="M18 2.0845
            a 15.9155 15.9155 0 0 1 0 31.831
            a 15.9155 15.9155 0 0 1 0 -31.831" />
            <path class="radial-progress-circle" stroke-dasharray="<?php echo esc_attr($settings["progress_number"]) ?>, 100" d="M18 2.0845
            a 15.9155 15.9155 0 0 1 0 31.831
            a 15.9155 15.9155 0 0 1 0 -31.831" />
        </svg>
    </div>
    <?php if($settings['layout'] === '02') : ?>
        <div class="dnetor-progress-text"><?php echo esc_html($settings["progress_text"]) ?></div>
    <?php endif; ?>
</div>