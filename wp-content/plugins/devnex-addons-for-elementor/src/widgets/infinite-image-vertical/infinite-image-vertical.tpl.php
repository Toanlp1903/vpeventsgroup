<?php
if (!defined('ABSPATH')) {
    exit;
}
/**
 * View template for Image Slider widget
 *
 * @package DEVNEX\Templates
 */


$container_class = render_swiper_class($settings, ["dnetor-infinite-image-vertical slide-vertical-wrapper"]);

if (!empty($settings['blur_effect'])) {
    $container_class[] = 'slide-blur-effect';
}

$container_class[] = "slide-transition-bottom-to-top";
if (!empty($settings['transition_type']) && $settings['transition_type'] == 'top_to_bottom') {
    $container_class[] = "slide-transition-top-to-bottom";
}

$this->add_render_attribute('slider_container', 'class', $container_class);
?>

<div <?php $this->print_render_attribute_string("slider_container") ?>>
    <div class="slider-items">
        <?php dnetor_get_template("layout/infinite-image-vertical/slide_items.php", [
            "element" => $this,
            "settings" => $settings,
            "version" => 1,
        ]); ?>
    </div>
    <div class="slider-items">
        <?php dnetor_get_template("layout/infinite-image-vertical/slide_items.php", [
            "element" => $this,
            "settings" => $settings,
            "version" => 2,
        ]); ?>
    </div>
</div>