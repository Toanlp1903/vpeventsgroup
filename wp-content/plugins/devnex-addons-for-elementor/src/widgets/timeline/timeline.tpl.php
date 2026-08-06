<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Icons_Manager;
use Elementor\Plugin;

$wraper_class = "dnetor-timeline";
$style = !empty($settings['style']) ? $settings['style'] : '01';
$wraper_class .= " dnetor-timline-style-" . $style;
if (!empty($settings['dot_position'])) {
    $wraper_class .= " dnetor-timeline-dot-position-" . $settings['dot_position'];
}
if (!empty($settings['line_type'])) {
    $wraper_class .= " dnetor-timeline-type-" . $settings['line_type'];
}

$this->add_render_attribute("dnetor_time_line_wrap", "class", $wraper_class);
?>

<div <?php $this->print_render_attribute_string("dnetor_time_line_wrap") ?>>
    <?php foreach ($settings['content_list'] as $item) : ?>
        <?php
        $is_use_icon_node = false;
        if (!empty($item['use_node_icon']) && !empty($item['node_icon']) && !empty($item['node_icon']['value'])) {
            $is_use_icon_node = true;
        }
        ?>
        <div class="timeline-item">
            <?php if ($is_use_icon_node) : ?>
                <div class="timeline-icon-node dnetor-icons"><?php Icons_Manager::render_icon($item['node_icon']); ?></div>
            <?php else : ?>
                <div class="timeline-dot"><span class="time-line-dot-cricle"></span></div>
            <?php endif; ?>

            <?php if ($style == '02'): ?>
                <?php if (!empty($item['time'])) : ?>
                    <div class="timeline-time"><?php echo esc_html($item['time']); ?></div>
                <?php endif; ?>
            <?php endif; ?>

            <div class="timeline-card <?php echo !empty($item['to_left']) ? 'item-left' : 'item-right' ?>">
                <?php if (!empty($settings['timeline_triangle'])): ?>
                    <div class="timeline-triangle"></div>
                <?php endif; ?>

                <?php if ($style != '02'): ?>
                    <?php if (!empty($item['time'])) : ?>
                        <div class="timeline-time"><?php echo esc_html($item['time']); ?></div>
                    <?php endif; ?>
                <?php endif; ?>

                <?php if (!empty($item['title'])) : ?>
                    <p class="timeline-title"><?php echo esc_html($item['title']); ?></p>
                <?php endif; ?>

                <?php if ($item['content_type'] != 'template') : ?>
                    <?php if (!empty($item['content'])) : ?>
                        <div class="timeline-content">
                            <?php echo $this->parse_text_editor($item['content']); ?>
                        </div>
                    <?php endif; ?>
                <?php elseif ($item['content_type'] == 'template') : ?>
                    <div class="timeline-content">
                        <?php if (!empty($item['content_template'])) {
                            echo Plugin::$instance->frontend->get_builder_content_for_display($item['content_template']);
                        }
                        ?>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    <?php endforeach; ?>
    <div class="timeline-line"></div>
</div>