<?php
if (!defined('ABSPATH')) {
  exit;
}

use Elementor\Icons_Manager;
use Elementor\Group_Control_Image_Size;

?>
<div class="slider-items">
  <?php foreach ($settings['slide_content'] as $index => $item) :
    $item_key = 'item_' . $version . "_" . $item['_id'];
    $image_html = '';
    if (!empty($item['image'])) {
      $image_html =  Group_Control_Image_Size::get_attachment_image_html($item, 'image_size', 'image');
    }

    $item_class = array('dnetor-image-item slider-item slider-item-wrap');
    $image_wrapper_class = array('dnetor-image');

    if (!empty($settings['hover_effect'])) {
      $item_class[] = 'dnetor-effect-' . $settings['hover_effect'];
    }

    $icon_class = [
      'slider-item',
      'slider-separator-icon',
      'dnetor-icons'
    ];

    $element->add_render_attribute("item_wrapper{$item_key}", 'class', $item_class);
    $element->add_render_attribute("separator_icon{$item_key}", 'class', $icon_class);
    $element->add_render_attribute("image_wrapper{$item_key}", 'class', $image_wrapper_class);
  ?>
    <div <?php $element->print_render_attribute_string("item_wrapper{$item_key}") ?>>
      <div <?php $element->print_render_attribute_string("image_wrapper{$item_key}") ?>>
        <?php echo wp_kses_post($image_html); ?>
      </div>
    </div>
    <?php if (!empty($settings['separator_icon']) && !empty($settings['separator_icon']['value'])) :  ?>
      <div <?php $element->print_render_attribute_string('separator_icon' . $item_key) ?>>
        <?php Icons_Manager::render_icon($settings['separator_icon']); ?>
      </div>
    <?php endif; ?>
  <?php endforeach; ?>
</div>