<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * View template for Heading widget
 *
 * @package DEVNEX\Templates
 */

use Elementor\Utils;

$wrapper_class = array('dnetor-heading');
$title_class = array('dnetor-heading-title');
$description_class = array('dnetor-heading-description');
$heading_subtitle_class = array('dnetor-heading-subtitle');

$divider_html = '';
if ($settings['heading_divider_enable'] !== '') {
    $divider_html = '<div class="dnetor-heading-divider"></div>';
    $wrapper_class[] = 'dnetor-heading-divider-' . $settings['heading_divider_position'];
}

$this->add_render_attribute('heading_wrapper_attr', 'class', $wrapper_class);
$this->add_render_attribute('heading_title_attr', 'class', $title_class);
$this->add_render_attribute('heading_subtitle_attr', 'class', $heading_subtitle_class);
$this->add_render_attribute('heading_description_attr', 'class', $description_class);

printf('<div %1s>', wp_kses_post($this->get_render_attribute_string('heading_wrapper_attr')));

if ($settings['heading_sub_title_text'] !== '') {
    printf('<%1$s %2$s >%3$s</%1$s>', esc_html(Utils::validate_html_tag($settings['heading_sub_title_tag'])), wp_kses_post($this->get_render_attribute_string('heading_subtitle_attr')), wp_kses_post($settings['heading_sub_title_text']));
}

if ($settings['heading_divider_position'] === 'before') {
    echo wp_kses_post($divider_html);
}

if (!empty($settings['heading_title'])) {
    printf('<%1$s %2$s>', esc_html(Utils::validate_html_tag($settings['heading_title_tag'])), wp_kses_post($this->get_render_attribute_string('heading_title_attr')));

    if (!empty($settings['heading_title_link']['url'])) {
        $this->add_link_attributes('heading_url_attr', $settings['heading_title_link']);

        printf('<a %1$s>%2$s</a>', wp_kses_post($this->get_render_attribute_string('heading_url_attr')), wp_kses_post($settings['heading_title']));
    } else {
        printf('%1$s', wp_kses_post($settings['heading_title']));
    }
    printf('</%1$s>', esc_html(Utils::validate_html_tag($settings['heading_title_tag'])));
}
if ($settings['heading_divider_position'] === 'after') {
    echo wp_kses_post($divider_html);
}

if ($settings['heading_description'] !== '') {
    printf('<div %1$s>%2$s</div>', wp_kses_post($this->get_render_attribute_string('heading_description_attr')), wp_kses_post($settings['heading_description']));
}

echo '</div>';
