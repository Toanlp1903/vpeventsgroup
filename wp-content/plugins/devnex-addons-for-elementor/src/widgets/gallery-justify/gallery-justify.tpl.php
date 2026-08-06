<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * View template for Gallery Justify Widget
 *
 * @package DEVNEX\Templates
 */


use Elementor\Group_Control_Image_Size;

$wrapper_class = ['dnetor-gallery', 'dnetor-gallery-justify'];
$item_class = ['dnetor-gallery-item'];
$image_attr = ['class' => 'dnetor-image'];
$image_settings = ['image_size' => $settings['thumbnail_size'], 'image_custom_dimension' => $settings['thumbnail_custom_dimension']];
$this->add_render_attribute('wrapper', 'class', $wrapper_class);

$setting_gallery = array();
if (!empty($settings['height_row']['size'])) {
    $setting_gallery['rowHeight'] = $settings['height_row']['size'];
}
if (!empty($settings['max_row'])) {
    $setting_gallery['maxRowsCount'] = $settings['max_row'];
}
if (!empty($settings['last_row'])) {
    $setting_gallery['lastRow'] = $settings['last_row'];
}
if (!empty($settings['item_margin']['size'])) {
    $setting_gallery['margins'] = $settings['item_margin']['size'];
}
if (!empty($setting_gallery)) {
    $this->add_render_attribute('wrapper', 'data-setting-gallery', wp_json_encode($setting_gallery));
}
?>
<div <?php $this->print_render_attribute_string('wrapper') ?>>
    <?php foreach ($settings['gallery'] as $i => $item) :
        $image_settings['image'] = $item;
        $item_setting_key = $this->get_repeater_setting_key('gallery_class', 'gallery', $i);
        $image_setting_key = $this->get_repeater_setting_key('image_class', 'gallery', $i);
        $caption = '';
        $image_post = get_post($item['id']);

        if ($image_post && $settings['display_caption'] && $image_post->post_type == 'attachment') {
            $caption = get_post_field('post_excerpt', $item['id']);
        }

        if (!empty($settings['hover_effect'])) {
            $item_class[] = 'dnetor-effect-' . $settings['hover_effect'];
        }

        if ($settings['gallery_lightbox'] === 'yes') {
            $image_attr['data-elementor-lightbox-slideshow'] = $this->get_id();
            $image_attr['href'] = $item['url'];
        } else {
            $image_attr['href'] = '#';
        }

        $this->add_render_attribute($item_setting_key, 'class', $item_class);
        $this->add_render_attribute($image_setting_key, $image_attr);
    ?>
        <div <?php $this->print_render_attribute_string($item_setting_key) ?>>
            <a <?php $this->print_render_attribute_string($image_setting_key) ?>>
                <?php Group_Control_Image_Size::print_attachment_image_html($image_settings); ?>
            </a>
        </div>
    <?php endforeach; ?>
</div>