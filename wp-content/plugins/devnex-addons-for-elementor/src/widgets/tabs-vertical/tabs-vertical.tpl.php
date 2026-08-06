<?php
if (!defined('ABSPATH')) {
	exit;
}

use Elementor\Plugin;
use Elementor\Group_Control_Image_Size;
use Elementor\Icons_Manager;

$dnetor_tabs_wrapper_class  = "dnetor-tabs";

if (!empty($settings['tab_type'])) {

	$dnetor_tabs_wrapper_class .= " dnetor-tabs-" . $settings['tab_type'];
}

$dnetor_tabs_nav_icon_class = 'dnetor-tabs-nav-icon dnetor-icons';
$dnetor_tabs_nav_title_class = 'dnetor-tabs-nav-title';

// setting attributes for dnetor_tabs_nav
$this->add_render_attribute("dnetor_tabs_nav_icon", "class", $dnetor_tabs_nav_icon_class);
$this->add_render_attribute("dnetor_tabs_nav_title", "class", $dnetor_tabs_nav_title_class);
$this->add_render_attribute("dnetor_tabs_wrapper", "class", $dnetor_tabs_wrapper_class);
$tabCount = count($settings['tab_items']);
?>

<div <?php $this->print_render_attribute_string("dnetor_tabs_wrapper") ?>>
	<div class="dnetor-tabs-header">
		<ul class="dnetor-tabs-list" role="tablist">
			<?php foreach ($settings['tab_items'] as $index => $item) : ?>
				<?php
				$dnetor_tabs_nav_item = $this->get_repeater_setting_key('dnetor_tabs_nav_item', 'tab_items', $index);

				$tab_item_class = "dnetor-tabs-nav-item";
				if ($index == 0) {
					$tab_item_class .= " dnetor-tabs-active";
				}
				$this->add_render_attribute($dnetor_tabs_nav_item, array(
					'class' =>  $tab_item_class,
					'data-tab_id' => "dnetor-tabs-panel-" . $index,
				));
				?>

				<li <?php $this->print_render_attribute_string($dnetor_tabs_nav_item); ?>>
					<?php if (!empty($settings["title_icon_show"]) && $settings["title_icon_show"] == 'yes') : ?>
						<span <?php $this->print_render_attribute_string("dnetor_tabs_nav_icon") ?>>
							<?php
							if (!empty($item['title_image']['url'])) {
								echo wp_kses_post(Group_Control_Image_Size::get_attachment_image_html($item, 'thumbnail', 'title_image'));
							} elseif (!empty($item['title_icon'])) {
								Icons_Manager::render_icon($item['title_icon']);
							}
							?>
						</span>
					<?php endif; ?>

					<span <?php $this->print_render_attribute_string("dnetor_tabs_nav_title") ?>>
						<?php echo esc_html($item['title']); ?>
					</span>
				</li>
				<?php if ($settings['tab_type'] == 'type_4' && ($index <= $tabCount - 2) && !empty($settings['border_image'])) : ?>
					<li class="border-image">
						<?php echo wp_kses_post(Group_Control_Image_Size::get_attachment_image_html($settings, 'thumbnail', 'border_image')) ?>
					</li>
				<?php endif ?>
			<?php endforeach; ?>
		</ul>
	</div>
	<div class="dnetor-tabs-panels">
		<?php foreach ($settings['tab_items'] as $index => $item) : ?>
			<?php
			$dnetor_tabs_panel_item = $this->get_repeater_setting_key('dnetor_tabs_panel_item', 'tab_items', $index);
			$this->add_render_attribute("dnetor_tabs_panel_item", "class", "dnetor-tabs-panel");
			$this->add_render_attribute("dnetor_tabs_panel_item", "id", "dnetor-tabs-panel-" . $index);

			$this->add_render_attribute($dnetor_tabs_panel_item, array(
				'class' => "dnetor-tabs-panel",
				'id' => "dnetor-tabs-panel-" . $index,
			));

			if ($index != 0) {
				$this->add_render_attribute($dnetor_tabs_panel_item, "hidden");
			}
			?>
			<div <?php $this->print_render_attribute_string($dnetor_tabs_panel_item) ?>>
				<?php if ($item['content_type'] == 'content') : ?>
					<?php echo wp_kses_post($this->parse_text_editor($item['content'])); ?>
				<?php elseif ($item['content_type'] == 'template') :
					if (!empty($item['content_template'])) {
						echo Plugin::$instance->frontend->get_builder_content_for_display($item['content_template']);
					}
				endif; ?>
			</div>
		<?php endforeach; ?>
	</div>
</div>