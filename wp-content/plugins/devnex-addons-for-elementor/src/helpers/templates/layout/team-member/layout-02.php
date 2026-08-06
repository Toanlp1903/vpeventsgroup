<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Icons_Manager;

?>
<div <?php $element->print_render_attribute_string('item_class'); ?>>
    <?php if (!empty($image_html)) : ?>
        <div <?php $element->print_render_attribute_string("image_wrapper{$item_key}") ?>>
            <?php printf('<%1$s %2$s>%3$s</%1$s>', esc_html($team_member_tag), wp_kses_post($element->get_render_attribute_string("image{$item_key}")), wp_kses_post($image_html)); ?>
        </div>
    <?php endif; ?>
    <?php if (!empty($social_items)) : ?>
        <div class="dnetor-team-member-icon-wrap">
            <?php if (!empty($toggle_icon)) : ?>
                <span class="dnetor-team-member-toggle-icon dnetor-team-member-icon dnetor-icons">
                    <?php Icons_Manager::render_icon($toggle_icon, ['aria-hidden' => 'true', 'class' => 'dnetor-icon-element']); ?>
                </span>
            <?php endif; ?>
            <div class="dnetor-team-member-social">
                <?php foreach ($social_items as $item) : ?>
                    <?php if (!empty($item['social_link']['url'])) : ?>
                        <a href="<?php echo esc_url($item['social_link']['url']); ?>">
                        <?php endif; ?>

                        <span class="dnetor-team-member-icon dnetor-icons elementor-repeater-item-<?php echo esc_attr($item['_id']); ?>">
                            <?php Icons_Manager::render_icon($item['social_icon'], ['aria-hidden' => 'true', 'class' => 'dnetor-icon-element']); ?>
                        </span>

                        <?php if (!empty($item['social_link']['url'])) : ?>
                        </a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
    <div <?php $element->print_render_attribute_string("content{$item_key}") ?>>
        <?php if (!empty($name)) : ?> <h4 <?php $element->print_render_attribute_string("name{$item_key}") ?>>
                <?php printf('<%1$s %2$s>%3$s</%1$s>', esc_html($team_member_tag), wp_kses_post($element->get_render_attribute_string("name_link{$item_key}")), esc_html($name)); ?>
            </h4>
        <?php endif; ?>

        <?php if (!empty($position)) : ?>
            <p <?php $element->print_render_attribute_string("position{$item_key}") ?>>
                <?php echo wp_kses_post($position); ?>
            </p>
        <?php endif; ?>

        <?php if (!empty($description)) : ?>
            <div <?php $element->print_render_attribute_string("des{$item_key}") ?>>
                <?php echo wp_kses_post($description); ?>
            </div>
        <?php endif; ?>
    </div>
</div>