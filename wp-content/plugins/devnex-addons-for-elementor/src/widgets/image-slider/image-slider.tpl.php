<?php
if (!defined('ABSPATH')) {
    exit;
}
/**
 * View template for Image Slider widget
 *
 * @package DEVNEX\Templates
 */

use Elementor\Group_Control_Image_Size;

$swiper_class = ["swiper dne-swiper"];
$options = config_swiper_attributes($settings);
$container_class = render_swiper_class($settings, ["dnetor-image-slider", "swiper-container"]);

$this->add_render_attribute('slider_container', 'class', $container_class);
$this->add_render_attribute('swiper_container', 'id', "swiper-" . $this->get_id());
$this->add_render_attribute('swiper_container', 'data-swiper_id', $this->get_id());
$this->add_render_attribute('swiper_container', 'data-options', wp_json_encode($options));
$this->add_render_attribute('swiper_container', 'class', $swiper_class);
?>

<div <?php $this->print_render_attribute_string("slider_container") ?>>
    <div <?php $this->print_render_attribute_string("swiper_container") ?>>
        <div class="swiper-wrapper">
            <?php foreach ($settings['slide_content'] as $index => $item) :
                $image_tag = 'span';
                $image_html = '';
                $item_id = $item['_id'];
                $item_key = 'item_' . $item_id;
                $item_class =  array('swiper-slide', 'dnetor-slider-item');

                if (!empty($settings['hover_effect'])) {
                    $item_class[] = 'dnetor-effect-' . $settings['hover_effect'];
                }
                if (!empty($item['image'])) {
                    $image_html =  Group_Control_Image_Size::get_attachment_image_html($item, 'image_size', 'image');
                }
                if (!empty($item['image_link']['url'])) {
                    $this->add_link_attributes("image{$item_key}", $item['image_link']);
                    $image_tag = 'a';
                }
                $this->add_render_attribute("image{$item_key}", 'class', 'dnetor-image');
                $this->add_render_attribute("item{$item_key}", 'class', $item_class);
            ?>
                <div <?php $this->print_render_attribute_string("item{$item_key}") ?>>
                    <div class="dnetor-slider-image">
                        <?php printf('<%1$s %2$s>%3$s</%1$s>', esc_html($image_tag), wp_kses_post($this->get_render_attribute_string("image{$item_key}")), wp_kses_post($image_html)); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
    <?php dnetor_get_template("layout/slider/common.php", [
        'element' => $this,
        'settings' => $settings,
        'elementId' => $this->get_id(),
    ]); ?>
</div>