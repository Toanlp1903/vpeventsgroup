<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Group_Control_Image_Size;
use Elementor\Icons_Manager;

/**
 * View template for Image Box widget
 *
 * @package DEVNEX\Templates
 */

$wrapper_class = array('dnetor-infinite-image-box dnetor-image-box slider-wrapper slide-transition-right-to-left');

if (!empty($settings['transition_type']) && $settings['transition_type'] == 'left_to_right') {
    $wrapper_class[] = "slide-transition-left-to-right";
}

if (!empty($settings['blur_effect'])) {
    $wrapper_class[] = 'slide-blur-effect';
}

$this->add_render_attribute('wrapper_class', 'class', $wrapper_class);
?>

<div <?php $this->print_render_attribute_string('wrapper_class'); ?>>
    <?php dnetor_get_template("layout/infinite-image-box/slide_items.php", [
        "element" => $this,
        "settings" => $settings,
        "version" => 1,
    ]); ?>
    <?php dnetor_get_template("layout/infinite-image-box/slide_items.php", [
        "element" => $this,
        "settings" => $settings,
        "version" => 2,
    ]); ?>

</div>