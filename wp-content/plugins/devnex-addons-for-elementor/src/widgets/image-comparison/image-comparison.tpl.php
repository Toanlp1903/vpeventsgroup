<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Group_Control_Image_Size;

/**
 * View template for Image Comparison widget
 *
 * @package DEVNEX\Templates
 */

$wrapper_class[] = 'dnetor-image-comparison';
if ($settings['hover_effect'] == 'yes') {
    $wrapper_class[] = 'dnetor-label-show-on-hover';
    $wrapper_class[] = 'dnetor-image-comparison-hover-animation';
}

$options = [
    'before_label' => $settings['before_title'],
    'after_label' => $settings['after_title'],
    'default_offset_pct' => $settings['start_amount'],
    'orientation' => $settings['image_comparison_direction'],
    'no_overlay' => $settings['hover_effect'] == 'yes' ? false : true,
];

$handler_move = $settings['image_comparison_handler_move'];
$options['move_slider_on_hover'] = $handler_move == 'hover' ? true : false;
$options['move_with_handle_only'] = $handler_move == 'handle' ? true : false;
$options['click_to_move'] = $handler_move == 'click' ? true : false;

$this->add_render_attribute('wrapper_class', 'class', $wrapper_class);
$this->add_render_attribute('wrapper_class', 'data-options', wp_json_encode($options));

?>
<div <?php $this->print_render_attribute_string('wrapper_class'); ?>>
    <?php
    if (!empty($settings['before_image']['url'])) {
        Group_Control_Image_Size::print_attachment_image_html($settings, 'thumbnail', 'before_image');
    }
    if (!empty($settings['after_image']['url'])) {
        Group_Control_Image_Size::print_attachment_image_html($settings, 'thumbnail', 'after_image');
    }
    ?>
</div>