<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * View template for mailchimp widget
 *
 * @package DEVNEX\Templates
 */

if (!function_exists('mc4wp_get_forms')) {
    return;
}

$wrapper_class = array(
    'dnetor-mailchimp',
    'layout-' . $settings['layout'],
);

$form_id  = !empty($settings['form_id']) ? $settings['form_id'] : '';
if (empty($form_id)) {
    $mc_forms = mc4wp_get_forms();
    if (count($mc_forms) > 0) {
        $form_id = $mc_forms[0]->ID;
    }
}
$this->add_render_attribute('wrapper', 'class', $wrapper_class);
?>
<div <?php $this->print_render_attribute_string('wrapper') ?>>
    <?php mc4wp_show_form($form_id); ?>
</div>