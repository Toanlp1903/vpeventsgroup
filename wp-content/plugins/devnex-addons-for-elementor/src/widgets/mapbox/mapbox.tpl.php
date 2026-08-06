<?php
if (!defined('ABSPATH')) {
	exit;
}

$wrapper_classes = ['dnetor-map-box'];
$elementId = 'dnetor_map_box_' .  $this->get_id();

if (!empty($settings['marker_effect']) && $settings['marker_effect'] === 'yes') {
	array_push($wrapper_classes, 'dnetor-map-box-effect');
}

$this->add_render_attribute('wrapper', 'class', $wrapper_classes);
$this->add_render_attribute('wrapper', 'id', $elementId);

$options = [
	'scrollwheel' => $settings['zoom_mouse_wheel'] === 'yes',
	'skin'        => $settings['map_style'],
	'container' 	=> $elementId
];

if (!empty($settings['map_zoom'])) {
	$options['zoom'] = $settings['map_zoom'];
}

if (!empty($settings['map_height'])) {
	$options['map_height'] = $settings['map_height']['size'];
}

if (!empty($settings['map_height_tablet'])) {
    $options['map_height_tablet'] = $settings['map_height_tablet']['size'];
}

if (!empty($settings['map_height_mobile'])) {
    $options['map_height_mobile'] = $settings['map_height_mobile']['size'];
}

$this->add_render_attribute('wrapper', 'data-options', wp_json_encode($options));

$markers = array();

foreach ($settings['items'] as $i => $value) {
	$address     = isset($value['address']) ? ($value['address']) : '';
	$position = false;
	if (!empty($address) && strpos($address, ',') > 0) {
		$address_arr = explode(',', $address);
		$position =  array(
			'lat' => $address_arr[0],
			'lng' => $address_arr[1]
		);
	}
	$marker_html = '';
	if (!empty($value['image_marker']['id'])) {
		$marker_html =  wp_get_attachment_image($value['image_marker']['id'], 'full');
	}

	$popup_html = $this->render_popup_item($value['title'], $value['description'], $value['image']);
	$markers[] = array(
		'position' => $position,
		'marker'   => $marker_html,
		'popup'    => $popup_html
	);
}
$this->add_render_attribute('wrapper', 'data-markers', wp_json_encode($markers));
?>
<div <?php $this->print_render_attribute_string('wrapper'); ?>></div>