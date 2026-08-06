<?php
if (!defined('ABSPATH')) {
    exit;
}
/**
 * View template for Animated Headline widget
 *
 * @package DEVNEX\Templates
 * @var $settings
 */

$wrapper_class = array('dnetor-animated-headline');
if (!empty($settings['style'])) {
    $wrapper_class[] = 'style-' . $settings['style'];
}
$this->add_render_attribute('wrapper_class', 'class', $wrapper_class);
?>
<?php printf('<%1s %2s>', esc_html($settings['text_tag']), wp_kses_post($this->get_render_attribute_string('wrapper_class'))); ?>
<span class="dnetor-animated-headline-before">
        <?php echo esc_html($settings['text_before']) ?>
    </span>
<span class="dnetor-text-animated-inner">
        <span class="dnetor-text-animated"><?php echo esc_html($settings['text_animated']) ?></span>
        <span class="dnetor-svg">
            <?php if ($settings['style'] === '01'): ?>
                <svg viewBox="0 0 220 13"  xmlns="http://www.w3.org/2000/svg">
                    <path d="M1 10.5096C62.0848 0.456318 141.103 -2.24089 219 11"/>
                </svg>
            <?php endif; ?>
            <?php if ($settings['style'] === '02'): ?>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 480 150">
                    <path d="M1.65186 148.981C1.65186 148.981 73.8781 98.5943 206.859 93.0135C339.841 87.4327 489.874 134.065 489.874 134.065"/>
                </svg>
            <?php endif; ?>
            <?php if ($settings['style'] === '03'): ?>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 480 150">
                    <path d='M14.4,111.6c0,0,202.9-33.7,471.2,0c0,0-194-8.9-397.3,24.7c0,0,141.9-5.9,309.2,0'/>
                </svg>
            <?php endif; ?>
            <?php if ($settings['style'] === '04'): ?>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 480 150">
                    <path d='M15.2 133.3H485'/>
                </svg>
            <?php endif; ?>
        </span>
    </span>
<span class="dnetor-animated-headline-after">
        <?php echo esc_html($settings['text_after']) ?>
    </span>
<?php printf('</%1s>', esc_html($settings['text_tag'])); ?>
