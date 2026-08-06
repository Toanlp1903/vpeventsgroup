<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Icons_Manager;
use Elementor\Plugin;

/**
 * View template for Accordion widget
 *
 * @package DEVNEX\Templates
 */

$id_int = substr($this->get_id_int(), 0, 3);
$this->add_render_attribute('dnetor-accordion', 'class', 'dnetor-accordion');
$this->add_render_attribute('dnetor-accordion', 'id', 'dnetor-accordion-' . esc_attr($this->get_id()));

if (!empty($settings['type'])) {
    $this->add_render_attribute('dnetor-accordion', 'data-type', esc_attr($settings['type']));
}
if (!empty($settings['toggle_speed'])) {
    $this->add_render_attribute('dnetor-accordion', 'data-toogle-speed', esc_attr($settings['toggle_speed']));
}

?>
<div <?php $this->print_render_attribute_string('dnetor-accordion'); ?>>
    <?php foreach ($settings['tabs'] as $index => $item) {
        $count = $index + 1;
        $title_setting_key = $this->get_repeater_setting_key('title', 'dnetor_accordion_tab', $index);
        $content_setting_key = $this->get_repeater_setting_key('content', 'dnetor_accordion_tab', $index);
        $title_class = ['elementor-tab-title', 'dnetor-accordion-header', 'dnetor-icons'];
        $content_class = ['dnetor-accordion-content'];
        $icon_migrated = isset($item['__fa4_migrated']['title_icon_closed']);
        $icon_is_new = empty($item['title_icon']);
        $item_id = 'dnetor-accordion-' . $this->get_id() . '-' . $item['_id'];

        $item_setting_key =  $this->get_repeater_setting_key('item', 'dnetor_accordion_tab', $index);
        $item_class  = ["dnetor-accordion-item"];

        if ($item['default_active'] == 'yes') {
            $title_class[] = 'active-default';
        }

        $this->add_render_attribute($item_setting_key, ["class" => $item_class]);

        $this->add_render_attribute($title_setting_key, [
            'id' => $item_id,
            'class' => $title_class,
            'tabindex' => 0,
            'data-tab' => $count,
            'aria-controls' => 'elementor-tab-content-' . $id_int . $count,
        ]);

        $this->add_render_attribute($content_setting_key, [
            'id' => 'elementor-tab-content-' . $id_int . $count,
            'class' => $content_class,
            'data-tab' => $count,
            'aria-labelledby' => $item_id,
        ]);

    ?>
        <div <?php $this->print_render_attribute_string($item_setting_key)  ?>>
            <div <?php $this->print_render_attribute_string($title_setting_key) ?>>
                <?php printf('<%1$s class="%2$s">%3$s</%1$s>', esc_html($settings['title_tag']), 'dnetor-accordion-title', esc_html($item['tab_title']));
                if ($settings['item_icon_show'] === 'yes') {
                    if ($icon_is_new || $icon_migrated) {
                        if ('svg' === $settings['title_icon_closed']['library']) {
                            echo '<span class="accordion-icon dnetor-svg dnetor-accordion-icon-closed">';
                            Icons_Manager::render_icon($settings['title_icon_closed']);
                            echo '</span>';
                        } else {
                            echo '<span class="accordion-icon dnetor-accordion-icon-closed">';
                            Icons_Manager::render_icon($settings['title_icon_closed'], ['aria-hidden' => 'true']);
                            echo '</span>';
                        }

                        if ('svg' === $settings['title_icon_opened']['library']) {
                            echo '<span class="accordion-icon dnetor-svg dnetor-accordion-icon-opened">';
                            Icons_Manager::render_icon($settings['title_icon_opened']);
                            echo '</span>';
                        } else {
                            echo '<span class="accordion-icon dnetor-accordion-icon-opened">';
                            Icons_Manager::render_icon($settings['title_icon_opened'], ['aria-hidden' => 'true']);
                            echo '</span>';
                        }
                    } else {
                        echo '<span class="accordion-icon dnetor-accordion-icon-closed"><i class="' . (!empty($settings['title_icon_closed']) ? esc_attr($settings['title_icon_closed']) : 'fas fa-plus') . '"></i></span>';
                        echo '<span class="accordion-icon dnetor-accordion-icon-opened"><i class="' . (!empty($settings['title_icon_opened']) ? esc_attr($settings['title_icon_opened']) : ' fa fa-minus ') . ' "></i></span>';
                    }
                }
                echo '</div>';
                ?>
                <div <?php $this->print_render_attribute_string($content_setting_key) ?>>
                <?php
                if ($item['content_type'] == 'content') {
                    echo wp_kses_post($this->parse_text_editor($item['content']));
                } elseif ($item['content_type'] == 'template') {
                    if (!empty($item['templates'])) {
                        echo Plugin::$instance->frontend->get_builder_content($item['templates'], true);
                    }
                }
                echo '</div>
    </div>';
            }
            echo '</div>';
