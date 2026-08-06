<?php
if (!defined('ABSPATH')) {
	exit;
}

use Elementor\Plugin;

$wrapper_class  = array("dnetor-toggle-switch ");

if (!empty($settings['layout'])) {
	array_push($wrapper_class, 'dnetor-toggle-switch-' . $settings['layout']);
}

$this->add_render_attribute('wrapper_class', 'class', $wrapper_class);
?>

<div <?php $this->print_render_attribute_string('wrapper_class'); ?>>
	<?php dnetor_get_template("layout/toggle/" . $settings['layout'] . ".php", [
		'settings' => $settings,
	]);
	?>
    <?php if (!empty($settings["description"])) : ?>
        <div class="dnetor-toggle-description">
            <?php echo esc_html($settings['description']);?>
        </div>
    <?php endif; ?>
	<div class="dnetor-toggle-body">
		<div class="dnetor-toggle-content dnetor-toggle-content-first">
			<div class="dnetor-toggle-content-data">
				<?php if (!empty($settings["first_type"]) && $settings['first_type'] == 'content') : ?>
					<?php echo wp_kses_post($this->parse_text_editor($settings['first_content'])); ?>
				<?php elseif ($settings['first_type'] == 'template') :
					if (!empty($settings['first_template'])) {
						echo Plugin::$instance->frontend->get_builder_content_for_display($settings['first_template']);
					}
				endif; ?>
			</div>
		</div>
		<div class="dnetor-toggle-content dnetor-toggle-content-last" hidden>
			<div class="dnetor-toggle-content-data">
				<?php if (!empty($settings["last_type"]) && $settings['last_type'] == 'content') : ?>
					<?php echo wp_kses_post($this->parse_text_editor($settings['last_content'])); ?>
				<?php elseif ($settings['last_type'] == 'template') :
					if (!empty($settings['last_template'])) {
						echo Plugin::$instance->frontend->get_builder_content_for_display($settings['last_template']);
					}
				endif; ?>
			</div>
		</div>
	</div>
</div>