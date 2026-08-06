<?php
if (!defined('ABSPATH')) {
    exit;
}
/**
 * View template for Site  Logo widget
 *
 * @package DEVNEX\Templates
 */

$logo_url = $logo_width = $logo_height = '';
$title = get_bloginfo('name', 'display');
$logo_customize = get_theme_mod('custom_logo');

if ($logo_customize) {
    $logo_data = wp_get_attachment_image_src($logo_customize, 'full');
    if ($logo_data && is_array($logo_data) && !empty($logo_data[0])) {
        $logo_url = $logo_data[0];
        $logo_width = $logo_data[1];
        $logo_height = $logo_data[2];
    }
}

$logo_info = apply_filters('dnetor_modify_logo_info','');
if (!empty($logo_info['url'])) {
    $logo_url = $logo_info['url'];
    $logo_width = $logo_info['width'];
    $logo_height = $logo_info['height'];
}

$link = '#';
if ($settings['link'] === 'custom'){
    if(!empty($settings['custom_link']['url'])){
        $link = $settings['custom_link']['url'];
    }
} elseif ($settings['link'] === 'site'){
    $link = home_url('/');
}
?>
<?php if (!empty($logo_url)) : ?>
    <?php if ($settings['link'] !== 'none') : ?>
        <a href="<?php echo esc_url($link); ?>" title="<?php echo esc_attr($title); ?>">
            <img class="site-logo" src="<?php echo esc_url($logo_url); ?>"
                 alt="<?php echo esc_attr__('logo', 'dnetor') ?>"
                 height="<?php echo esc_attr($logo_height);?>" width="<?php echo esc_attr($logo_width);?>"/>
        </a>
    <?php else : ?>
        <span class="site-logo">
            <img class="site-logo" src="<?php echo esc_url($logo_url); ?>"
                 alt="<?php echo esc_attr__('logo', 'dnetor') ?>"
                 height="<?php echo esc_attr($logo_height);?>" width="<?php echo esc_attr($logo_width);?>"/>
        </span>
    <?php endif; ?>
<?php endif; ?>

