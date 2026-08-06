<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Group_Control_Image_Size;
use Elementor\Icons_Manager;

/**
 * View template for Flip Box widget
 *
 * @package DEVNEX\Templates
 */

$wrapper_class = [
    'dnetor-flip-box',
    'dnetor-flip-effect-' . $settings['flip_effect'],
    'direction-' . $settings['flip_direction'],
];
$this->add_render_attribute('flip_box_wrapper', 'class', $wrapper_class);

$front_class = [
    'dnetor-flip-box-front',
    $settings['alignment_front'],
];
if (!empty($settings['view_front'])) {
    $front_class[] = 'elementor-view-' . $settings['view_front'];
}
if (!empty($settings['shape_front'])) {
    $front_class[] = 'elementor-shape-' . $settings['shape_front'];
}
$this->add_render_attribute('dnetor_front', 'class', $front_class);

$back_class = [
    'dnetor-flip-box-back',
    $settings['alignment_back'],
];
if (!empty($settings['view_back'])) {
    $back_class[] = 'elementor-view-' . $settings['view_back'];
}
if (!empty($settings['shape_back'])) {
    $back_class[] = 'elementor-shape-' . $settings['shape_back'];
}
$this->add_render_attribute('dnetor_back', 'class', $back_class);

if ($settings['flip_box_3d'] === 'yes') {
    $this->add_render_attribute('flip_box_wrapper', 'class', 'dnetor-flip-3d');
}

$this->add_render_attribute('dnetor_flip_content', 'class', ['dnetor-flip-content']);

$this->add_render_attribute('dnetor_link', 'class', 'dnetor-link');
if (!empty($settings['link']['url'])) {
    $this->add_link_attributes('dnetor_link', $settings['link']);
}

$title_class_front = ['dnetor-flip-box-title'];
if (!empty($settings['title_class_front'])) {
    $title_class_front[] = $settings['title_class_front'];
}

$desc_class_front = ['dnetor-flip-box-description'];
if (!empty($settings['desc_class_front'])) {
    $desc_class_front[] = $settings['desc_class_front'];
}

$title_class_back = ['dnetor-flip-box-title'];
if (!empty($settings['title_class_back'])) {
    $title_class_back[] = $settings['title_class_back'];
}

$desc_class_back = ['dnetor-flip-box-description'];
if (!empty($settings['desc_class_back'])) {
    $desc_class_back[] = $settings['desc_class_back'];
}
?>
<div <?php $this->print_render_attribute_string('flip_box_wrapper') ?>>
    <div <?php $this->print_render_attribute_string('dnetor_front') ?>>
        <div <?php $this->print_render_attribute_string('dnetor_flip_content') ?>>
            <?php if ('image' === $settings['flip_box_graphic'] && !empty($settings['image_front']['url'])) : ?>
                <div class="dnetor-flip-box-image">
                    <?php Group_Control_Image_Size::print_attachment_image_html($settings, 'image_front_size', 'image_front'); ?>
                </div>
            <?php endif; ?>
            <?php if ('icon' === $settings['flip_box_graphic'] && !empty($settings['icon_front']['value'])) : ?>
                <div class="dnetor-flip-box-icon">
                    <div class="elementor-icon">
                        <?php Icons_Manager::render_icon($settings['icon_front']); ?>
                    </div>
                </div>
            <?php endif; ?>
            <?php if (!empty($settings['title_front'])) {
                $this->add_render_attribute('title_tag_front_attr', 'class', $title_class_front);
                printf('<%1$s %2$s>', esc_html($settings['title_tag_front']), wp_kses_post($this->get_render_attribute_string('title_tag_front_attr')));
                echo esc_html($settings['title_front']);
                printf('</%1$s>', esc_html($settings['title_tag_front']));
            } ?>
            <?php if (!empty($settings['description_front'])) : ?>
                <?php $this->add_render_attribute('desc_tag_front_attr', 'class', $desc_class_front); ?>
                <div <?php $this->print_render_attribute_string('desc_tag_front_attr') ?>><?php echo esc_html($settings['description_front']) ?></div>
            <?php endif; ?>
        </div>
    </div>
    <div <?php $this->print_render_attribute_string('dnetor_back') ?>>
        <div <?php $this->print_render_attribute_string('dnetor_flip_content') ?>>
            <?php if ('image' === $settings['flip_box_graphic_back'] && !empty($settings['image_back']['url'])) : ?>
                <div class="dnetor-flip-box-image">
                    <?php Group_Control_Image_Size::print_attachment_image_html($settings, 'image_back_size', 'image_back'); ?>
                </div>
            <?php endif; ?>
            <?php if ('icon' === $settings['flip_box_graphic_back'] && !empty($settings['icon_back']['value'])) : ?>
                <div class="dnetor-flip-box-icon">
                    <div class="elementor-icon">
                        <?php Icons_Manager::render_icon($settings['icon_back']); ?>
                    </div>
                </div>
            <?php endif; ?>
            <?php if (!empty($settings['title_back'])) {
                $this->add_render_attribute('title_tag_back_attr', 'class', $title_class_back);
                printf('<%1$s %2$s>', esc_html($settings['title_tag_back']), wp_kses_post($this->get_render_attribute_string('title_tag_back_attr')));
                echo '<a ' . wp_kses_post($this->get_render_attribute_string('dnetor_link')) . '>';
                echo esc_html($settings['title_back']);
                echo '</a>';
                printf('</%1$s>', esc_html($settings['title_tag_back']));
            } ?>
            <?php if (!empty($settings['description_back'])) : ?>
                <?php $this->add_render_attribute('desc_tag_back_attr', 'class', $desc_class_back); ?>
                <div <?php $this->print_render_attribute_string('desc_tag_back_attr') ?>><?php echo esc_html($settings['description_back']) ?></div>
            <?php endif; ?>
        </div>
    </div>
</div>