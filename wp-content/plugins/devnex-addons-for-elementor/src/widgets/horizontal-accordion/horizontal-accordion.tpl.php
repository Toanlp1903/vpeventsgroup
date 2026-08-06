<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Icons_Manager;
use Elementor\Plugin;
use Elementor\Group_Control_Image_Size;

/**
 * View template for Accordion widget
 *
 * @package DEVNEX\Templates
 */

$id_int = substr($this->get_id_int(), 0, 3);
$this->add_render_attribute('dnetor-horizontal-accordion', 'class', 'dnetor-horizontal-accordion');
$this->add_render_attribute('dnetor-horizontal-accordion', 'id', 'dnetor-horizontal-accordion-' . esc_attr($this->get_id()));

if (!empty($settings['type'])) {
    $this->add_render_attribute('dnetor-horizontal-accordion', 'data-type', esc_attr($settings['type']));
}
if (!empty($settings['toggle_speed'])) {
    $this->add_render_attribute('dnetor-horizontal-accordion', 'data-toogle-speed', esc_attr($settings['toggle_speed']));
}

?>
<div <?php $this->print_render_attribute_string('dnetor-horizontal-accordion'); ?>>
    <?php foreach ($settings['items'] as $index => $item) : ?>
        <?php
        $count = $index + 1;

        $item_setting_key =  $this->get_repeater_setting_key('item', 'dnetor_accordion_tab', $index);
        $item_class  = ["dnetor-horizontal-accordion-item", 'elementor-repeater-item-' . $item['_id']];


        $header_setting_key =  $this->get_repeater_setting_key('header', 'dnetor_accordion_tab', $index);
        $header_class =  ["dnetor-horizontal-accordion-header"];
        if ($index == 0) {
            $item_class[] = 'item-active';
        }

        $content_setting_key = $this->get_repeater_setting_key('content', 'dnetor_accordion_tab', $index);
        $content_class = ['dnetor-horizontal-accordion-content'];

        $this->add_render_attribute($item_setting_key, ["class" => $item_class]);
        $this->add_render_attribute($header_setting_key, ["class" => $header_class]);
        $this->add_render_attribute($content_setting_key, ["class" => $content_class]);

        ?>
        <div <?php $this->print_render_attribute_string($item_setting_key) ?>>
            <div <?php $this->print_render_attribute_string($header_setting_key) ?>>
                <a href="#" class="dnetor-horizontal-accordion-click">
                    <?php if (!empty($item['header'])) : ?>
                        <?php echo wp_kses_post($item['header']); ?>
                    <?php endif; ?>
                </a>

            </div>
            <div <?php $this->print_render_attribute_string($content_setting_key) ?>>
                <div class="dnetor-horizontal-accordion-content-inner">
                    <div class="dnetor-horizontal-accordion-thumbnail">
                        <?php if (!empty($item['image'])) : ?>
                            <?php echo wp_kses_post(Group_Control_Image_Size::get_attachment_image_html($item, 'image_size', 'image')); ?>
                        <?php endif; ?>
                    </div>
                    <div class="dnetor-horizontal-accordion-info">
                        <?php if (!empty($item['title'])) : ?>
                            <h3 class="dnetor-horizontal-accordion-title"><?php echo wp_kses_post($item['title']); ?></h3>
                        <?php endif; ?>

                        <?php if (!empty($item['description'])) : ?>
                            <div class="dnetor-horizontal-accordion-description"><?php echo wp_kses_post($item['description']); ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>