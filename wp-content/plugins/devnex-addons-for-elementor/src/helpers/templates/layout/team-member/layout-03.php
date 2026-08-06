<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Icons_Manager;

?>
<div <?php $element->print_render_attribute_string('item_class'); ?>>
    <?php if (!empty($social_items)) : ?>
        <div class="dnetor-team-member-icon-wrap">
            <span class="dnetor-team-member-toggle-icon dnetor-team-member-icon dnetor-icons">
                <?php Icons_Manager::render_icon($toggle_icon, ['aria-hidden' => 'true', 'class' => 'dnetor-icon-element']); ?>
            </span>
            <div class="dnetor-team-member-social">
                <?php foreach ($social_items as $item) : ?>
                    <?php if (!empty($item['social_link']['url'])) : ?>
                        <a href="<?php echo esc_url($item['social_link']['url']); ?>">
                        <?php endif; ?>

                        <span class="dnetor-team-member-icon dnetor-icons">
                            <?php Icons_Manager::render_icon($item['social_icon'], ['aria-hidden' => 'true', 'class' => 'dnetor-icon-element']); ?>
                        </span>

                        <?php if (!empty($item['social_link']['url'])) : ?>
                        </a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
    <?php if (!empty($image_html)) : ?>
        <div <?php $element->print_render_attribute_string("image_wrapper{$item_key}") ?>>
            <?php printf('<%1$s %2$s>%3$s</%1$s>', esc_html($team_member_tag), wp_kses_post($element->get_render_attribute_string("image{$item_key}")), wp_kses_post($image_html)); ?>
        </div>
    <?php endif; ?>

    <div <?php $element->print_render_attribute_string("content{$item_key}") ?>>
        <?php if (!empty($name)) : ?>
            <h4 <?php $element->print_render_attribute_string("name{$item_key}") ?>>
                <?php printf('<%1$s %2$s>%3$s</%1$s>', esc_html($team_member_tag), wp_kses_post($element->get_render_attribute_string("name_link{$item_key}")), wp_kses_post($name)); ?>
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
        <?php
        $progress_dnetor_classes = array(
            'dnetor-team-member-progress',
        );
        $element->add_render_attribute('progress_item', 'class', 'progress');
        $element->add_render_attribute('progress_wrapper', 'class', $progress_dnetor_classes);
        ?>

        <div <?php $element->print_render_attribute_string('progress_wrapper'); ?>>
            <?php if (!empty($progress_bar_title)) : ?>
                <p class="progress-title">
                    <?php echo esc_html($progress_bar_title); ?>
                </p>
            <?php endif; ?>
            <?php foreach ($progress_bar as $index => $item) : ?>
                <?php
                $progress_items_classes = 'progress_item_' . $item_key . '_' . $index;

                $progress_classes = array(
                    'progress-bar'
                );

                $progressbar_settings = [
                    'progress_value' => $item['progress_item_value'],
                    'speed' => 1000,
                ];

                $element->add_render_attribute($progress_items_classes, array(
                    'class' => $progress_classes,
                    'role' => 'progressbar',
                    'aria-valuemin' => 0,
                    'aria-valuemax' => 100,
                    'aria-valuenow' => $item['progress_item_value'],
                    'data-settings' => wp_json_encode($progressbar_settings),
                ));

                ?>
                <div class="dnetor-progress-content">
                    <div class="dnetor-progress-header">
                        <?php if (!empty($item['progress_item_label'])) : ?>
                            <span class="dnetor-progress-label"><?php echo esc_html($item['progress_item_label']); ?></span>
                        <?php endif; ?>
                        <?php if (isset($item['progress_item_value']) && $item['progress_item_value'] !== '') : ?>
                            <span class="dnetor-progress-value"><?php echo esc_html($item['progress_item_value']) . '%'; ?></span>
                        <?php endif; ?>
                    </div>
                    <div <?php $element->print_render_attribute_string('progress_item'); ?>>
                        <div <?php $element->print_render_attribute_string($progress_items_classes); ?>>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>