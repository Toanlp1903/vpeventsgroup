<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Group_Control_Image_Size;

/**
 * View template for Image widget
 *
 * @package DEVNEX\Templates
 */

$wrapper_class = ['dnetor-image-wrapper'];
$image_class = ['dnetor-image'];
$image_tag = 'span';
$image_html = '';

if (!empty($settings['link']['url'])) {
    $this->add_link_attributes("image", $settings['link']);
    $image_tag = 'a';
}

if (!empty($settings['hover_effect'])) {
    $image_class[] = 'dnetor-effect-' . $settings['hover_effect'];
}

if (!empty($settings['image'])) {
    $image_html =  Group_Control_Image_Size::get_attachment_image_html($settings, 'thumbnail', 'image');
}

if (!empty($settings['motion_effect'])) {
    $image_class[] = "dnetor-image-" . $settings['motion_effect'];
}

if ($settings['motion_effect'] === 'jump') {
    $image_class[] = "dnetor-jump-postion-" . $settings['jump_postion'];
}

$this->add_render_attribute('image', 'class', $image_class);
$this->add_render_attribute('wrapper', array(
    'class' =>  $wrapper_class,
));
if(!empty($settings['type_scroll'])){
    $this->add_render_attribute('wrapper', array(
        'data-scroll' =>  $settings['type_scroll'],
    ));
}
?>
<div <?php $this->print_render_attribute_string('wrapper'); ?>>
    <?php if (!empty($image_html)) : ?>
        <?php printf('<%1$s %2$s>%3$s</%1$s>', esc_html($image_tag), wp_kses_post($this->get_render_attribute_string("image")), wp_kses_post($image_html)); ?>
    <?php endif; ?>
</div>