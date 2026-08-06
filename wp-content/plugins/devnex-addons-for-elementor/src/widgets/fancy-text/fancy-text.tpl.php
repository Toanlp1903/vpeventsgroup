<?php
if (!defined('ABSPATH')) {
    exit;
}
/**
 * View template for Fancy Text widget
 *
 * @package DEVNEX\Templates
 */

$wrapper_class = ['dnetor-fancy-text'];
$option = [];

if (!empty($settings['animation_type'])) {
    $wrapper_class[] = 'dnetor-fancy-text-' . $settings['animation_type'];
}

if (!empty($settings['pause_time'])) {
    $option['animationDelay'] = $settings['pause_time'];
}

if (!empty($settings['animated_background'])) {
    $wrapper_class[] = 'dnetor-fancy-text-animate-bg';
}

if ($settings['animation_type'] === 'typing') {
    $data_text = $this->data_animation_text($settings);
    $this->add_render_attribute('fancy_attr', 'data-text', wp_json_encode($data_text));

    if (!empty($settings['typing_speed'])) {
        $option['typingSpeed'] = $settings['typing_speed'];
    }

    if (!empty($settings['typing_delay'])) {
        $option['typingDelay'] = $settings['typing_delay'];
    }
}

$this->add_render_attribute('fancy_attr', [
    'data-additional-options' => wp_json_encode($option),
    'class' => $wrapper_class,
]);

$tag_html = $settings['text_tag'];
$key = 0;

$fancy_text_animated_classes = ['dnetor-fancy-text-animated'];

if (!empty($settings['fancy_text_animated_class'])) {
    $fancy_text_animated_classes[] = $settings['fancy_text_animated_class'];
}

$this->add_render_attribute('fancy_text_animated_attr', 'class', $fancy_text_animated_classes);

printf('<%1$s %2$s>', esc_html($tag_html), wp_kses_post($this->get_render_attribute_string('fancy_attr')));

if (!empty($settings['text_before'])) {
    echo '<span class="dnetor-fancy-text-before">' . wp_kses_post($settings['text_before']) . '</span>';
}
?>
<span <?php $this->print_render_attribute_string('fancy_text_animated_attr') ?>>
    <?php if (isset($settings['text_animated']) && $settings['animation_type'] !== 'typing') : ?>
        <?php foreach ($settings['text_animated'] as $i => $item) :
            $key++;
            $item_setting_key = $this->get_repeater_setting_key('fancy_text_animated_item', 'text_animated', $i);
            $items_class = ['dnetor-fancy-text-item'];

            if ($key == 1) {
                $items_class[] = 'dnetor-fancy-text-show';
            }

            $this->add_render_attribute('fancy_text_item' . $key, 'class', $items_class);
        ?>
            <b <?php $this->print_render_attribute_string('fancy_text_item' . $key); ?>><?php echo esc_html($item['fancy_text_field_animated']) ?> </b>
        <?php endforeach; ?>
    <?php endif; ?>
</span>
<?php
if (!empty($settings['text_after'])) {
    echo '<span class="dnetor-fancy-text-after">' . esc_html($settings['text_after']) . '</span>';
}

printf('</%1$s>', esc_html($tag_html));
