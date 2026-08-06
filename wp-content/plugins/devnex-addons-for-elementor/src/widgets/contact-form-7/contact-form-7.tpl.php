<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * View template for Contact Form 7 widget
 *
 * @package DEVNEX\Templates
 */

if (!function_exists('wpcf7')) {
    return;
}

$wrapper_class = [
    'dnetor-contact-form-7',
    'dnetor-contact-form-' . esc_attr($this->get_id()),
];

$this->add_render_attribute('contact-form', 'class', $wrapper_class);

if (!empty($settings['contact_form_select'])) : ?>
    <div class="dnetor-contact-form-7-wrapper">
        <div <?php $this->print_render_attribute_string('contact-form'); ?>>
            <?php echo do_shortcode('[contact-form-7 id="' . $settings['contact_form_select'] . '"]'); ?>
        </div>
    </div>
<?php endif;
