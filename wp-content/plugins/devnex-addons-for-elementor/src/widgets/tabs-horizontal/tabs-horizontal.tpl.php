<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Plugin;
use Elementor\Icons_Manager;
use Elementor\Group_Control_Image_Size;

$dnetor_tabs_wrapper_class  = "dnetor-tabs-horizontal";
$dnetor_tabs_nav_icon_class = 'dnetor-tabs-nav-icon dnetor-icons';
$dnetor_tabs_nav_title_class = 'dnetor-tabs-nav-title';

$this->add_render_attribute("dnetor_tabs_nav_icon", "class", $dnetor_tabs_nav_icon_class);
$this->add_render_attribute("dnetor_tabs_nav_title", "class", $dnetor_tabs_nav_title_class);
$this->add_render_attribute("dnetor_tabs_wrapper", "class", $dnetor_tabs_wrapper_class);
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
                if (!empty($settings['title_align'])) {
                    $tab_item_class .= " text-align-" . $settings['title_align'];
                }
                $this->add_render_attribute($dnetor_tabs_nav_item, array(
                    'class' =>  $tab_item_class,
                    'data-tab_id' => "dnetor-tabs-panel-" . $index,
                ));
                ?>
                <li <?php $this->print_render_attribute_string($dnetor_tabs_nav_item); ?>>
                    <div class="dnetor-tabs-title">
                        <?php if (!empty($settings["title_icon_show"]) && $settings["title_icon_show"] == 'yes') : ?>
                            <span <?php $this->print_render_attribute_string("dnetor_tabs_nav_icon") ?>>
                                <?php if (!empty($item['title_icon'])) {
                                    Icons_Manager::render_icon($item['title_icon']);
                                }
                                ?>
                            </span>
                        <?php endif; ?>
                        <span <?php $this->print_render_attribute_string("dnetor_tabs_nav_title") ?>>
                            <?php echo esc_html($item['title']); ?>
                        </span>
                    </div>
                    <?php if (!empty($item["title_description"])) : ?>
                    <div class="dnetor-tabs-title-description">
                        <?php echo wp_kses_post($item['title_description']); ?>
                    </div>
                    <?php endif; ?>
                </li>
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
                <?php if ($item['content_type'] == 'content') {
                    echo wp_kses_post($this->parse_text_editor($item['content']));
                } elseif ($item['content_type'] == 'template') {
                    if (!empty($item['content_template'])) {
                        echo Plugin::$instance->frontend->get_builder_content_for_display($item['content_template']);
                    }
                } elseif ($item['content_type'] == 'image' && !empty($item['image'])) {
                    echo "<div class='dnetor-tab-image'>";
                    echo wp_kses_post(Group_Control_Image_Size::get_attachment_image_html($item, 'image_size', 'image'));
                    echo "</div>";
                }
                ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>