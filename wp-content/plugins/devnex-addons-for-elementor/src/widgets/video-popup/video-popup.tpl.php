<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Icons_Manager;
use Elementor\Embed;

/**
 * View template for Video Popup Widget
 *
 * @package DEVNEX\Templates
 */

$video_url = $settings[$settings['video_type'] . '_url'];

if ('hosted' === $settings['video_type']) {
    $lightbox_url = $this->get_hosted_video_url($settings);
    $lightbox_options['videoParams'] = $this->get_hosted_params($settings);
} else {
    $embed_params = $this->get_embed_params($settings);
    $embed_options = $this->get_embed_options($settings);
    $lightbox_url = Embed::get_embed_url($video_url, $embed_params, $embed_options);
}

$lightbox_options = [
    'type' => 'video',
    'videoType' => $settings['video_type'],
    'url' => $lightbox_url,
    'modalOptions' => [
        'id' => 'elementor-lightbox-' . $this->get_id(),
    ],
];

$wrapper = [
    'dnetor-btn',
    'dnetor-btn-video-popup',
    'elementor-clickable',
    "btn-{$settings['button_shape']}",
    $settings['button_type'] !== '' ? "btn-{$settings['button_type']}" : null,
    $settings['hover_animation'] ? "elementor-animation-{$settings['hover_animation']}" : null,
    (!empty($settings['icon']) && !empty($settings['icon']['value'])) ? "btn-icon-{$settings['icon_align']}" : null,
];

$wrapper = array_filter($wrapper);
$this->add_render_attribute('wrapper', [
    'data-elementor-open-lightbox' => 'yes',
    'data-elementor-lightbox' => wp_json_encode($lightbox_options),
]);

if (!empty($settings['button_effect']) && $settings['button_effect'] == 'yes') {
    array_push($wrapper, "btn-ripple-effect");
}

if ($settings['button_shape'] === 'circle' && empty($settings['button_text'])) {
    array_push($wrapper, "btn-not-text");
}

$this->add_render_attribute('wrapper', 'class', implode(' ', $wrapper));
$this->add_render_attribute('text', 'class', ' dnetor-btn-text');
?>
<div class="dnetor-popup-video">
    <button <?php $this->print_render_attribute_string('wrapper'); ?>>
        <span class="dnetor-btn-icon dnetor-icons">
            <?php
            if (!empty($settings['icon']) && !empty($settings['icon']['value']) && ($settings['icon_align'] === 'left')) {
                Icons_Manager::render_icon($settings['icon'], ['aria-hidden' => 'true']);
            }
            if (!empty($settings['button_text'])) { ?>
                <span <?php $this->print_render_attribute_string('text'); ?>><?php echo esc_html($settings['button_text']); ?></span>
            <?php }
            if (!empty($settings['icon']) && !empty($settings['icon']['value']) && ($settings['icon_align'] === 'right')) {
                Icons_Manager::render_icon($settings['icon'], ['aria-hidden' => 'true']);
            }
            ?>
        </span>

    </button>
</div>