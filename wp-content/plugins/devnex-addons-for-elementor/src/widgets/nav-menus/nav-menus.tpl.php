<?php
if (!defined('ABSPATH')) {
    exit;
}
/**
 * View template for Nav Menu widget
 *
 * @package DEVNEX\Templates
 */

if(empty($settings['menu'])){
    return;
}
$args = array(
    'menu_class'      => 'primary-menu menu-horizontal',
    'container'       => '',
);
$this->add_render_attribute('wrapper_class', 'class', 'dnetor-nav-menu');
?>
<div <?php $this->print_render_attribute_string('wrapper_class'); ?>>
    <div class="site-menu">
        <?php wp_nav_menu(array_merge($args, array('menu' => $settings['menu']))); ?>
    </div>
</div>


