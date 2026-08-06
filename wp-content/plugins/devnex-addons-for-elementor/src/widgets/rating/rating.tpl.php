<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Icons_Manager;

/**
 * View template for Image widget
 *
 * @package DEVNEX\Templates
 */


$container_class = render_swiper_class($settings, ["dnetor-rating", "dnetor-icons"]);

$this->add_render_attribute('wrapper_container', 'class', $container_class);

$icon = $this->get_settings_for_display('rating_icon');
$rating_scale = $this->get_rating_scale();

?>
<div <?php $this->print_render_attribute_string("wrapper_container") ?>>
    <?php
    for ($index = 1; $index <= $rating_scale; $index++) {
        $this->add_render_attribute('icon_marked_' . $index, [
            'class' => 'dnetor-icon-wrapper dnetor-icon-marked',
        ]);

        $icon_marked_width = $this->get_icon_marked_width($index);

        if ('100%' !== $icon_marked_width) {
            $this->add_render_attribute('icon_marked_' . $index, [
                'style' => '--dnetor-rating-icon-marked-width: ' . $icon_marked_width . ';',
            ]);
        }
    ?>
        <div class="dnetor-icon-item">
            <div <?php $this->print_render_attribute_string('icon_marked_' . $index); ?>>
                <?php echo Icons_Manager::try_get_icon_html($icon, ['aria-hidden' => 'true']);
                ?>
            </div>
            <div class="dnetor-icon-wrapper dnetor-icon-unmarked">
                <?php echo Icons_Manager::try_get_icon_html($icon, ['aria-hidden' => 'true']);
                ?>
            </div>
        </div>
    <?php
    }
    ?>
</div>