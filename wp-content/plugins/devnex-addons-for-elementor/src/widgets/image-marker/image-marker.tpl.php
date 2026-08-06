<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Group_Control_Image_Size;
use Elementor\Icons_Manager;

/**
 * View template for Image Market widget
 *
 * @package DEVNEX\Templates
 */

$marker_tag = 'div';
$wrapper_class[] = 'dnetor-image-marker';
$this->add_render_attribute('wrapper_class', 'class', $wrapper_class);
?>

<div <?php $this->print_render_attribute_string('wrapper_class'); ?>>
    <?php
    if (!empty($settings['image']['url'])) {
        Group_Control_Image_Size::print_attachment_image_html($settings, 'image_size', 'image');
    }
    foreach ($settings['image_marker_list'] as $i => $item) :
        $marker_item = $this->get_repeater_setting_key('marker_item', 'image_marker_list', $i);
        if (!empty($item['link']['url'])) {
            $this->add_link_attributes($marker_item, $item['link']);
            $marker_tag = 'a';
        }
        $marker_classes = 'dnetor-point-item elementor-repeater-item-' . $item['_id'];

        $marker_image = $popup_image = '';
        $image_tag = 'span';
        if (!empty($item['marker_image'])) {
            $marker_image =  Group_Control_Image_Size::get_attachment_image_html($item, 'marker_thumbnail', 'marker_image');
        }
        if (!empty($item['popup_image'])) {
            $popup_image =  Group_Control_Image_Size::get_attachment_image_html($item, 'popup_thumbnail', 'popup_image');
        }

        $this->add_render_attribute($marker_item, 'class', $marker_classes);
        printf('<%1$s %2$s>', esc_html($marker_tag), wp_kses_post($this->get_render_attribute_string($marker_item)));
    ?>
        <div class="dnetor-point-tooltip">
            <div class="dnetor-point-top">
                <?php if (!empty($popup_image)) : ?>
                    <span class="image">
                        <?php echo wp_kses_post($popup_image); ?>
                    </span>
                <?php endif; ?>
                <?php if (!empty($item['marker_title'])) : ?>
                    <h4 class="title">
                        <?php echo esc_html($item['marker_title']) ?>
                    </h4>
                <?php endif; ?>
            </div>
            <p class="des"><?php echo wp_kses_post($item['marker_content']); ?></p>
        </div>
        <div class="dnetor-point-icon dnetor-icons">
            <?php if ($item['type_of_marker'] === 'icon' && !empty($item['marker_icon']['value'])) : ?>
                <?php Icons_Manager::render_icon($item['marker_icon']); ?>
            <?php endif; ?>
            <?php if ($item['type_of_marker'] === 'image' && !empty($marker_image)) : ?>
                <?php echo wp_kses_post($marker_image); ?>
            <?php endif; ?>
            <?php if ($item['type_of_marker'] === 'text' && !empty($item['marker_text'])) : ?>
                <?php echo esc_html($item['marker_text']); ?>
            <?php endif; ?>
        </div>
        <?php printf('</%1$s>', esc_html($marker_tag)); ?>
    <?php endforeach; ?>
</div>