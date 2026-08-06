<?php
if (!defined('ABSPATH')) {
	exit;
}
/**
 * View template for Progress widget
 *
 * @package DEVNEX\Templates
 */

$progress_dnetor_classes = array(
	'dnetor-progress',
	'dnetor-progress-layout-' . $settings['layout'],
);
$this->add_render_attribute('progress_item', 'class', 'progress');
$this->add_render_attribute('progress_wrapper', 'class', $progress_dnetor_classes);
?>

<div <?php $this->print_render_attribute_string('progress_wrapper'); ?>>
	<?php foreach ($settings['bar_multiple'] as $index => $item) : ?>
		<?php
		$progress_items_classes = $this->get_repeater_setting_key('progress_item', 'bar_multiple', $index);

		$progress_classes = array(
			'progress-bar'
		);
		if (!empty($settings['type'])) {
			$progress_classes[] = $settings['type'];
		}

		if ($item['label_switcher'] === 'yes') {
			$progress_classes[] = 'elementor-repeater-item-' . $item['_id'];
		}
		$progressbar_settings = [
			'progress_value' => $item['multiple_bar_value'],
			'speed'          => $item['bar_speed'],
		];
		$this->add_render_attribute($progress_items_classes, array(
			'class'         => $progress_classes,
			'role'          => 'progressbar',
			'aria-valuemin' => 0,
			'aria-valuemax' => 100,
			'aria-valuenow' => $item['multiple_bar_value'],
			'data-settings' => wp_json_encode($progressbar_settings),
		));

		?>
		<div class="dnetor-progress-content">
			<?php if (!empty($item['item_label'])) : ?>
				<span class="dnetor-progress-label"><?php echo esc_html($item['item_label']); ?></span>
			<?php endif; ?>
			<div <?php $this->print_render_attribute_string('progress_item'); ?>>
				<div <?php $this->print_render_attribute_string($progress_items_classes); ?>>
					<?php if (!empty($item['item_label']) || !empty($item['multiple_bar_value'])) : ?>
						<?php if (!empty($item['multiple_bar_value']) && $settings['display_value'] == "yes") : ?>
							<span class="dnetor-progress-value"><?php echo esc_html($item['multiple_bar_value']) . '%'; ?></span>
						<?php endif; ?>
					<?php endif; ?>
				</div>
			</div>
		</div>
	<?php endforeach; ?>
</div>