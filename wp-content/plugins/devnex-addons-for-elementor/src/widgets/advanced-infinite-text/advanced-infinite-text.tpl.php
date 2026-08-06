<?php
if (!defined('ABSPATH')) {
    exit;
}
/**
 * View template for Testimonial widget
 *
 * @package DEVNEX\Templates
 */

$container_class = ["dnetor-advanced-infinite-text slider-wrapper"];

$container_class[] = "slide-transition-right-to-left";
if (!empty($settings['transition_type']) && $settings['transition_type'] == 'left_to_right') {
    $container_class[] = "slide-transition-left-to-right";
}

if (!empty($settings['blur_effect'])) {
    $container_class[] = 'slide-blur-effect';
}

$this->add_render_attribute('container', 'class', $container_class);
?>
<div <?php $this->print_render_attribute_string("container") ?>>
    <?php dnetor_get_template("layout/advanced-infinite-text/slide_items.php", [
        "element" => $this,
        "settings" => $settings,
        "version" => 1,
    ]); ?>
    <?php dnetor_get_template("layout/advanced-infinite-text/slide_items.php", [
        "element" => $this,
        "settings" => $settings,
        "version" => 2,
    ]); ?>
</div>