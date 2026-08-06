<?php
if (!defined('ABSPATH')) {
    exit;
}
/**
 * View template for Icon Box widget
 *
 * @package DEVNEX\Templates
 */

$icon_tag = 'span';
$wrapper_class = array('dnetor-icon-box elementor-grid');
$item_class = array('dnetor-icon-box-item elementor-grid-item');
$icon_wrapper_class = array('dnetor-icon-box-icon');
$icon_class = array('elementor-icon');

if (!empty($settings['hover_animation'])) {
    $icon_class[] = 'elementor-animation-' . $settings['hover_animation'];
}

$svg_draw = array();
if ($settings['icon_svg_draw'] === 'yes') {
    $svg_draw = [
        'type' => $settings['icon_svg_draw_type'],
        'duration' => $settings['icon_svg_draw_duration'],
        'play_on_hover' => $settings['icon_svg_draw_play_on_hover']
    ];
}

$this->add_render_attribute('wrapper_class', 'class', $wrapper_class);
$this->add_render_attribute('item_class', 'class', $item_class);

if (!empty($svg_draw)) {
    $this->add_render_attribute('wrapper_class', 'data-vivus', wp_json_encode($svg_draw));
}
?>

<div <?php $this->print_render_attribute_string('wrapper_class'); ?>>
    <?php foreach ($settings['items'] as $item) {
        $item_id = $item['_id'];
        $item_key = 'item_' . $item_id;
        $icon_html = '';

        if (!empty($item['selected_icon']['value'])) {
            $icon_html = $this->dnetor_get_icon($item['selected_icon'], ['aria-hidden' => 'true']);
        }

        if (!empty($item['link']['url'])) {
            $this->add_link_attributes("icon{$item_key}", $item['link']);
            $this->add_link_attributes("title{$item_key}", $item['link']);
            $icon_tag = 'a';

            if (!empty($item['show_link_in_description']) && $item['show_link_in_description'] == 'yes') {
                $this->add_link_attributes("description{$item_key}", $item['link']);
            }
        }

        $this->add_render_attribute("icon_wrapper{$item_key}", 'class', $icon_wrapper_class);
        $this->add_render_attribute("icon{$item_key}", 'class', $icon_class);
    ?>
        <div <?php $this->print_render_attribute_string('item_class'); ?>>
            <div class="dnetor-icon-box-wrapper dnetor-icons">
                <?php if (!empty($icon_html)) : ?>
                    <div <?php $this->print_render_attribute_string("icon_wrapper{$item_key}") ?>>
                        <?php printf('<%1$s %2$s>%3$s</%1$s>', esc_html($icon_tag), wp_kses_post($this->get_render_attribute_string("icon{$item_key}")), $icon_html); ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($item['title_text']) || !empty($item['description_text'])) : ?>
                    <div class="dnetor-icon-box-content">
                        <?php if (!empty($item['title_text'])) {
                            printf('<%1$s class="%5$s"><%2$s %3$s>%4$s</%2$s></%1$s>', esc_html($settings['title_tag']), esc_html($icon_tag), wp_kses_post($this->get_render_attribute_string("title{$item_key}")), esc_html($item['title_text']), 'dnetor-icon-box-title');
                        } ?>

                        <?php if (!empty($item['description_text']) && ($settings['des_position'] === '')) : ?>
                            <?php if (!empty($item['show_link_in_description']) && $item['show_link_in_description'] == 'yes') : ?>
                                <a <?php $this->print_render_attribute_string("description{$item_key}") ?>>
                                <?php endif; ?>
                                <div class="dnetor-icon-box-description"><?php echo wp_kses_post($item['description_text']); ?></div>
                                <?php if (!empty($item['show_link_in_description']) && $item['show_link_in_description'] == 'yes') : ?>
                                </a>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <?php if (!empty($item['description_text']) && ($settings['des_position'] === 'full')) : ?>
                <div class="dnetor-icon-box-description"><?php echo wp_kses_post($item['description_text']); ?></div>
            <?php endif; ?>
        </div>
    <?php } ?>
</div>