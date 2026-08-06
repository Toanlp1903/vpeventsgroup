<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Group_Control_Image_Size;
use Elementor\Icons_Manager;

/**
 * View template for Image Box widget
 *
 * @package DEVNEX\Templates
 */

$wrapper_class = array('dnetor-image-box elementor-grid');
$item_class = array('dnetor-image-box-item elementor-grid-item');
$image_wrapper_class = array('dnetor-image');
$image_class = array('image');

$this->add_render_attribute('wrapper_class', 'class', $wrapper_class);
?>

<div <?php $this->print_render_attribute_string('wrapper_class'); ?>>
    <?php foreach ($settings['items'] as $item) {
        $image_tag = $btn_tag = 'span';
        $item_id = $item['_id'];
        $item_key = 'item_' . $item_id;
        $image_html = '';

        if (!empty($item['image'])) {
            $image_html =  Group_Control_Image_Size::get_attachment_image_html($item, 'thumbnail', 'image');
        }

        if (!empty($settings['hover_effect'])) {
            $item_class[] = 'dnetor-effect-' . $settings['hover_effect'];
        }


        $is_hover_box = false;
        if (!empty($settings['hover_box']) && $settings['hover_box'] == 'yes' && !empty($item['link']['url'])) {
            $this->add_link_attributes("item_class{$item_key}", $item['link']);
            $is_hover_box = true;
        }

        if (!empty($item['link']['url']) && empty($is_hover_box)) {
            $this->add_link_attributes("image{$item_key}", $item['link']);
            $this->add_link_attributes("title{$item_key}", $item['link']);
            $image_tag = $btn_tag = 'a';
        }

        $this->add_render_attribute("item_class{$item_key}", 'class', $item_class);
        $this->add_render_attribute("image_wrapper{$item_key}", 'class', $image_wrapper_class);
        $this->add_render_attribute("image{$item_key}", 'class', $image_class);
    ?>
        <?php if ($is_hover_box) : ?>
            <a <?php $this->print_render_attribute_string("item_class{$item_key}"); ?>>
            <?php else : ?>
                <div <?php $this->print_render_attribute_string("item_class{$item_key}"); ?>>
                <?php endif; ?>

                <div class="dnetor-image-box-wrapper">
                    <?php if (!empty($image_html)) : ?>
                        <div <?php $this->print_render_attribute_string("image_wrapper{$item_key}") ?>>
                            <?php printf('<%1$s %2$s>%3$s</%1$s>', esc_html($image_tag), wp_kses_post($this->get_render_attribute_string("image{$item_key}")), wp_kses_post($image_html)); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($item['title_text']) || !empty($item['description_text'])) : ?>
                        <div class="dnetor-image-box-content">
                            <?php if (!empty($item['title_text'])) {
                                printf('<%1$s class="%5$s"><%2$s %3$s>%4$s</%2$s></%1$s>', esc_html($settings['title_tag']), esc_html($image_tag), wp_kses_post($this->get_render_attribute_string("title{$item_key}")), esc_html($item['title_text']), 'dnetor-image-box-title');
                            } ?>

                            <?php if (!empty($item['description_text']) && ($settings['des_position'] === '')) : ?>
                                <div class="dnetor-image-box-description"><?php echo wp_kses_post($item['description_text']); ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if (!empty($item['description_text']) && ($settings['des_position'] === 'full')) : ?>
                    <div class="dnetor-image-box-description"><?php echo wp_kses_post($item['description_text']); ?></div>
                <?php endif; ?>

                <?php register_repeater_tpl_button($this, $settings, $item, !$is_hover_box); ?>
                <?php if ($is_hover_box) : ?>
            </a>
        <?php else : ?>
</div>
<?php endif; ?>

<?php } ?>
</div>