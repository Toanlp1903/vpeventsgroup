<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * View template for Pricing Table widget
 *
 * @package DEVNEX\Templates
 */

$wrapper_class = array(
    'dnetor-pricing-table',
    'dnetor-layout-' . $settings['layout'],
);

if ($settings['enable_featured'] === 'yes' && !empty($settings['featured_text'])) {
    $wrapper_class[] = 'dnetor-featured-' . $settings['featured_layout'];
}

$this->add_render_attribute('wrapper_class', 'class', $wrapper_class);
?>
<div <?php $this->print_render_attribute_string('wrapper_class'); ?>>
    <?php dnetor_get_template("layout/pricing/layout-" . $settings['layout'] . ".php", [
        'element' => $this,
        "settings" => $settings,
    ]);
    ?>
</div>