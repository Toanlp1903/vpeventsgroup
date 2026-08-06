<?php
if (!defined('ABSPATH')) {
  exit;
}

use Elementor\Icons_Manager;

?>

<div class="slider-items">
  <?php foreach ($settings['items'] as $index => $item) : ?>
    <?php

    $item_id = $item['_id'];
    $item_key = 'item_' . $version . "_" . $item_id;

    $item_class = [
      'slider-item',
      'slider-text-item-' . $item['_id']
    ];

    $icon_class = [
      'slider-item',
      'slider-separator-icon',
      'dnetor-icons'
    ];

    $element->add_render_attribute("wrapper_{$item_key}", 'class', $item_class);
    $element->add_render_attribute('icon', 'class', $icon_class);
    ?>

    <div <?php $element->print_render_attribute_string("wrapper_{$item_key}") ?>><?php echo esc_html($item['text']) ?></div>
    <?php if (!empty($settings['separator_icon']) && !empty($settings['separator_icon']['value'])) :  ?>
      <div <?php $element->print_render_attribute_string("icon") ?>>
        <?php Icons_Manager::render_icon($settings['separator_icon']); ?>
      </div>
    <?php endif; ?>

  <?php endforeach; ?>
</div>