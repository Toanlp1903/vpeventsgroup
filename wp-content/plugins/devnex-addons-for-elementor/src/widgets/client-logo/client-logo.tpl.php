<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Group_Control_Image_Size;

/**
 * View template for Client Logo widget
 *
 * @package DEVNEX\Templates
 */

$wrapper_class = array('dnetor-client-logo ');

$elementId = 'dnetor_client_logo' .  $this->get_id();

if (!empty($settings['slide_effect']) && $settings['slide_effect'] == 'yes') {
    $wrapper_class[] = 'slider-wrapper';
    if (!empty($settings['transition_type'])) {
        if ($settings['transition_type'] == 'right_to_left') {
            $wrapper_class[] = "slide-transition-right-to-left";
        } else {
            $wrapper_class[] = "slide-transition-left-to-right";
        }
    }

    if (!empty($settings['blur_effect'])) {
        $wrapper_class[] = 'slide-blur-effect';
    }
} else {
    $wrapper_class[] = 'elementor-grid';
}

$this->add_render_attribute('wrapper_class', 'class', $wrapper_class);
$this->add_render_attribute('wrapper_class', 'id', $elementId);
?>

<div <?php $this->print_render_attribute_string('wrapper_class'); ?>>

    <?php dnetor_get_template("layout/client-logo/slide_items.php", [
        "element" => $this,
        "settings" => $settings,
        "version" => 1,
    ]); ?>
    <?php if (!empty($settings['slide_effect']) && $settings['slide_effect'] == 'yes') : ?>
        <?php dnetor_get_template("layout/client-logo/slide_items.php", [
            "element" => $this,
            "settings" => $settings,
            "version" => 2,
        ]); ?>
    <?php endif; ?>
</div>