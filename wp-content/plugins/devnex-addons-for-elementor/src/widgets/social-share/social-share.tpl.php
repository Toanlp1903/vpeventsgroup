<?php
if (!defined('ABSPATH')) {
    exit;
}
/**
 * View template for Social Share widget
 *
 * @package DEVNEX\Templates
 */

use Elementor\Icons_Manager;

$social_share_classes = array(
    'dnetor-social-share',
    'dnetor-social-icons',
    'dnetor-social-' . $settings['shape'],
);

$social_animation = '';
if (!empty($settings['hover_animation'])) {
    $social_animation = 'elementor-animation-' . $settings['hover_animation'];
}
$this->add_render_attribute('social_share', 'class', $social_share_classes);
?>

<ul <?php $this->print_render_attribute_string('social_share') ?>>
    <?php foreach ($settings['icon_list'] as $index => $item) : ?>

        <?php
        $social_classes = array('dnetor-social-' . $item['title'], 'elementor-repeater-item-' . $item['_id'], 'dnetor-icons');
        $social_items_classes = $this->get_repeater_setting_key('social_attr', 'icon_list', $index);

        if (!empty($social_animation)) {
            $social_classes[] = $social_animation;
        }

        $this->add_render_attribute($social_items_classes, array(
            'class'       => $social_classes,
            'data-social' => $item['media'],
            'title' => $item['title'],
        ));
        ?>
        <li <?php $this->print_render_attribute_string($social_items_classes); ?>>
            <?php Icons_Manager::render_icon($item['social_icon']); ?>
            <?php if ($settings['shape'] === 'text') : ?>
                <span class="dnetor-text-social"><?php echo esc_html($item['title']); ?></span>
            <?php endif; ?>
        </li>
    <?php endforeach; ?>
</ul>