<?php
if (!defined('ABSPATH')) {
    exit;
}
/**
 * View template for Canvas Menu widget
 *
 * @package DEVNEX\Templates
 */

if(empty($settings['menu'])){
    return;
}
$args = array(
    'menu_class'      => 'menu',
    'container'       => '',
);
$this->add_render_attribute('wrapper_class', 'class', 'dnetor-canvas-menu');
$theme = wp_get_theme()->get('TextDomain');
?>
<div <?php $this->print_render_attribute_string('wrapper_class'); ?>>
    <div class="dnetor-canvas-menu-icon">
        <span class="icon-menu"></span>
    </div>
    <div class="dnetor-canvas-menu-form">
        <div class="bg-overlay"></div>
        <div class="dnetor-menu-canvas-content">
            <div class="menu-top">
                <?php do_action($theme .'_template_header_logo'); ?>
                <i class="fas fa-times"></i>
            </div>
            <?php wp_nav_menu(array_merge($args, array('menu' => $settings['menu']))); ?>
            <?php do_action($theme . '_template_header_canvas_footer'); ?>
        </div>
    </div>
</div>


