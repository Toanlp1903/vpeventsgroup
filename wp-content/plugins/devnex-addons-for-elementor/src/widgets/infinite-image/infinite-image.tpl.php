<?php
if (!defined('ABSPATH')) {
    exit;
}
/**
 * View template for Image Slider widget
 *
 * @package DEVNEX\Templates
 */

use Elementor\Group_Control_Image_Size;


$container_class = render_swiper_class($settings, ["dnetor-infinite-image slider-wrapper"]);

$container_class[] = "slide-transition-right-to-left";
if (!empty($settings['transition_type']) && $settings['transition_type'] == 'left_to_right') {
    $container_class[] = "slide-transition-left-to-right";
}

if (!empty($settings['blur_effect'])) {
    $container_class[] = 'slide-blur-effect';
}

$this->add_render_attribute('slider_container', 'class', $container_class);
?>

<div <?php $this->print_render_attribute_string("slider_container") ?>>
    <?php dnetor_get_template("layout/infinite-image/slide_items.php", [
        "element" => $this,
        "settings" => $settings,
        "version" => 1,
    ]); ?>
    <?php dnetor_get_template("layout/infinite-image/slide_items.php", [
        "element" => $this,
        "settings" => $settings,
        "version" => 2,
    ]); ?>
</div>