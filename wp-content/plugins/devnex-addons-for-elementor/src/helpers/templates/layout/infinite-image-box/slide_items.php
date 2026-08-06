<?php
if (!defined('ABSPATH')) {
  exit;
}

use Elementor\Icons_Manager;
use Elementor\Group_Control_Image_Size;

$image_tag = 'span';
?>
<div class="slider-items">
  <?php foreach ($settings['items'] as $item) {
    $item_id = $item['_id'];
    $item_key = 'item_' . $version . "_" . $item_id;
    $image_html = '';

    $item_class = array('dnetor-image-box-item slider-item-wrap slider-item');
    $image_wrapper_class = array('dnetor-image');
    $image_class = array('image');

    if (!empty($item['image'])) {
      $image_html =  Group_Control_Image_Size::get_attachment_image_html($item, 'thumbnail', 'image');
    }

    if (!empty($settings['hover_effect'])) {
      $item_class[] = 'dnetor-effect-' . $settings['hover_effect'];
    }

    if (!empty($item['link']['url'])) {
      $element->add_link_attributes("image{$item_key}", $item['link']);
      $element->add_link_attributes("title{$item_key}", $item['link']);
      $image_tag = 'a';
    }

    $icon_class = [
      'slider-item',
      'slider-separator-icon',
      'dnetor-icons'
    ];

    $element->add_render_attribute("item_class{$item_key}", 'class', $item_class);
    $element->add_render_attribute("image_wrapper{$item_key}", 'class', $image_wrapper_class);
    $element->add_render_attribute("image{$item_key}", 'class', $image_class);
    $element->add_render_attribute("separator_icon{$item_key}", 'class', $icon_class);

  ?>
    <div <?php $element->print_render_attribute_string("item_class{$item_key}"); ?>>
      <div class="dnetor-image-box-wrapper">
        <?php if (!empty($image_html)) : ?>
          <div <?php $element->print_render_attribute_string("image_wrapper{$item_key}") ?>>
            <?php printf('<%1$s %2$s>%3$s</%1$s>', esc_html($image_tag), wp_kses_post($element->get_render_attribute_string("image{$item_key}")), wp_kses_post($image_html)); ?>
          </div>
        <?php endif; ?>

        <?php if (!empty($item['title_text']) || !empty($item['description_text'])) : ?>
          <div class="dnetor-image-box-content">
            <?php if (!empty($item['title_text'])) {
              printf('<%1$s class="%5$s"><%2$s %3$s>%4$s</%2$s></%1$s>', esc_html($settings['title_tag']), esc_html($image_tag), wp_kses_post($element->get_render_attribute_string("title{$item_key}")), esc_html($item['title_text']), 'dnetor-image-box-title');
            } ?>

            <?php if (!empty($item['description_text'])) : ?>
              <div class="dnetor-image-box-description"><?php echo wp_kses_post($item['description_text']); ?></div>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
    <?php if (!empty($settings['separator_icon']) && !empty($settings['separator_icon']['value'])) :  ?>
      <div <?php $element->print_render_attribute_string('separator_icon' . $item_key) ?>>
        <?php Icons_Manager::render_icon($settings['separator_icon']); ?>
      </div>
    <?php endif; ?>
  <?php } ?>

</div>