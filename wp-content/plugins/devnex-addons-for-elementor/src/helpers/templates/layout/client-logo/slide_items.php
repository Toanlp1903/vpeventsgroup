<?php
if (!defined('ABSPATH')) {
  exit;
}

use Elementor\Icons_Manager;
use Elementor\Group_Control_Image_Size;

$logo_tag = 'span';
$item_class = array('dnetor-client-logo-item');
$logo_class = array('image');

if (!empty($settings['slide_effect']) && $settings['slide_effect'] == 'yes') {
  $item_class[] = 'slider-item slider-item-wrap';
} else {
  $item_class[] = 'elementor-grid-item';
}
?>

<?php if (!empty($settings['slide_effect']) && $settings['slide_effect'] == 'yes') : ?>
  <div class="slider-items">
  <?php endif; ?>

  <?php foreach ($settings['items'] as $item) {
    $item_key = 'item_' . $version . "_" .  $item['_id'];
    $logo_html = '';

    if (!empty($item['logo'])) {
      $logo_setting = array('image' => $item['logo'], 'image_size' =>  'full');
      $logo_html =  Group_Control_Image_Size::get_attachment_image_html($logo_setting);
    }

    if (!empty($settings['effect'])) {
      $item_class[] = 'dnetor-client-logo-effect-' . $settings['effect'];
    }

    if (!empty($item['link']['url'])) {
      $element->add_link_attributes("logo{$item_key}", $item['link']);
      $logo_tag = 'a';
    }

    $icon_class = [
      'slider-item',
      'slider-separator-icon',
      'dnetor-icons'
    ];

    $element->add_render_attribute("item_class{$item_key}", 'class', $item_class);
    $element->add_render_attribute("separator_icon{$item_key}", 'class', $icon_class);
    $element->add_render_attribute("logo{$item_key}", 'class', $logo_class);
  ?>
    <div <?php $element->print_render_attribute_string("item_class{$item_key}"); ?>>
      <?php if (!empty($logo_html)) : ?>
        <?php printf('<%1$s %2$s>%3$s</%1$s>', esc_html($logo_tag), wp_kses_post($element->get_render_attribute_string("logo{$item_key}")), wp_kses_post($logo_html)); ?>
      <?php endif; ?>
    </div>

    <?php if (!empty($settings['separator_icon']) && !empty($settings['separator_icon']['value'])) :  ?>
      <div <?php $element->print_render_attribute_string('separator_icon' . $item_key) ?>>
        <?php Icons_Manager::render_icon($settings['separator_icon']); ?>
      </div>
    <?php endif; ?>
  <?php } ?>

  <?php if (!empty($settings['slide_effect']) && $settings['slide_effect'] == 'yes') : ?>
  </div>
<?php endif; ?>