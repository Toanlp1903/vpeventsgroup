<?php
if (!defined('ABSPATH')) {
    exit;
}
/**
 * View template for Icon List widget
 *
 * @package DEVNEX\Templates
 */

use Elementor\Icons_Manager;

$icon_tag = 'span';
$icon_link = 'a';
$icon_list_class = array(
    'dnetor-icon-list',
    $settings['view'],
);


$this->add_render_attribute('icon_list', 'class', $icon_list_class);
?>
<ul <?php $this->print_render_attribute_string('icon_list'); ?>>
    <?php foreach ($settings['list_item'] as $index => $item) { ?>
        <?php
        $icon_list_text = $this->get_repeater_setting_key('list-text', 'list_item', $index);
        $link_icon_list = $this->get_repeater_setting_key('link-list', 'list_item', $index);
        $badge_item = $this->get_repeater_setting_key('badge_item', 'list_item', $index);
        $icon_list_item_key = $this->get_repeater_setting_key('icon_list_item', 'list_item', $index);
        $icon_list_item = array(
            'dnetor-icon-list-item',
            'dnetor-icons',
            'elementor-repeater-item-' . $item['_id'],
        );

        if (!empty($item['link']['url'])) {
            $this->add_link_attributes($link_icon_list, $item['link']);
        }
        $this->add_render_attribute($icon_list_text, 'class', 'dnetor-title');
        $this->add_render_attribute($link_icon_list, 'class', 'dnetor-icon-list-link');
        $this->add_render_attribute($badge_item, 'class', 'dnetor-icon-list-badge');
        $this->add_render_attribute($icon_list_item_key, 'class', $icon_list_item);
        ?>
        <li <?php $this->print_render_attribute_string($icon_list_item_key); ?>>
            <?php if (!empty($item['link']['url'])) : ?>
                <?php printf('<%1$s %2$s>', esc_attr($icon_link), wp_kses_post($this->get_render_attribute_string($link_icon_list))); ?>
            <?php endif; ?>

            <?php if (!empty($item['list_icon']['value'])) : ?>
                <?php Icons_Manager::render_icon($item['list_icon']); ?>
            <?php endif; ?>
            <?php if (!empty($item['title'])) :
                printf('<%1$s %2$s>', $icon_tag, wp_kses_post($this->get_render_attribute_string($icon_list_text)));
                echo wp_kses_post($item['title']);
                printf('</%1$s>', esc_html($icon_tag));
            endif; ?>

            <?php if ($item['enable_badge'] === 'yes' & !empty($item['badge_text'])) : ?>
                <span <?php $this->print_render_attribute_string($badge_item) ?>>
                    <?php echo wp_kses_post($item['badge_text']); ?>
                </span>
            <?php endif; ?>

            <?php if (!empty($item['link']['url'])) : ?>
                <?php printf('</%1$s>', esc_attr($icon_link)); ?>
            <?php endif; ?>
        </li>
    <?php } ?>
</ul>