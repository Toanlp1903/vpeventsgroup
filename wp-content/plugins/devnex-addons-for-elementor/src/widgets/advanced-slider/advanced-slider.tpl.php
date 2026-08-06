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
$container_class = render_swiper_class($settings, ["dnetor-advanced-slider", "swiper-container"]);
$elementId = $this->get_id();
$this->add_render_attribute('slider_container', 'class', $container_class);
$this->add_render_attribute('swiper_container', 'id', "swiper-" . $elementId);
$this->add_render_attribute('swiper_container', 'data-swiper_id', $elementId);
$this->add_render_attribute('swiper_container', 'data-options', wp_json_encode($options));
$this->add_render_attribute('swiper_container', 'class', $swiper_class);

?>

<div <?php $this->print_render_attribute_string("slider_container") ?>>
    <div <?php $this->print_render_attribute_string("swiper_container") ?>>
        <div class="swiper-wrapper">
            <?php foreach ($settings['slide_content'] as $index => $item) :
                $item_id = $item['_id'];

                $item_class =  array('swiper-slide', 'dnetor-slider-item', 'elementor-repeater-item-' . $item_id);

                $item_key = $this->get_repeater_setting_key('advanced_item', 'slide_content', $index);

                $this->add_render_attribute($item_key, 'class', $item_class);
            ?>
                <div <?php $this->print_render_attribute_string($item_key) ?>>
                    <div class="slide-bg-wrap">
                        <div class="slide-bg"></div>
                    </div>
                    <div class="container">
                        <div class="content-wrap">
                            <div class="slider-content">
                                <?php if (!empty($item['title_text'])) : ?>
                                    <h2 class="slider-title">
                                        <?php echo wp_kses_post($item['title_text']); ?>
                                    </h2>
                                <?php endif; ?>
                                <?php if (!empty($item['description_text'])) : ?>
                                    <p class="slider-description">
                                        <?php echo wp_kses_post($item['description_text']); ?>
                                    </p>
                                <?php endif; ?>

                                <?php register_repeater_tpl_button($this, $settings, $item); ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <?php dnetor_get_template("layout/slider/common.php", [
        'element' => $this,
        'settings' => $settings,
        'elementId' => $elementId,
    ]); ?>

</div>