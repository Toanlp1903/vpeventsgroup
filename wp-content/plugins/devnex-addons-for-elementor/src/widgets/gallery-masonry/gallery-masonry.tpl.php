<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * View template for Gallery Masonry Widget
 *
 * @package DEVNEX\Templates
 */


use Elementor\Group_Control_Image_Size;

$wrapper_class = ['dnetor-gallery', 'dnetor-gallery-masonry'];
$item_class = ['dnetor-gallery-item'];
$image_attr = ['class' => 'dnetor-image'];
$image_settings = ['image_size' => $settings['thumbnail_size'], 'image_custom_dimension' => $settings['thumbnail_custom_dimension']];


if (!empty($settings['gallery_columns_mobile'])) {
    if ($settings['gallery_columns_mobile'] != '5') {
        $columns_mobile  = 12 / intval($settings['gallery_columns_mobile']);
        $item_class[]    = 'col-' . $columns_mobile;
    } elseif ($settings['gallery_columns_mobile'] == '5') {
        $item_class[] = 'dnetor-col-5';
    }
}
if (!empty($settings['gallery_columns_tablet'])) {
    if ($settings['gallery_columns_tablet'] != '5') {
        $columns_tablet = 12 / intval($settings['gallery_columns_tablet']);
        $item_class[]   = 'col-md-' . $columns_tablet;
    } elseif ($settings['gallery_columns_tablet'] == '5') {
        $item_class[] = 'dnetor-col-md-5';
    }
}

if (!empty($settings['gallery_columns'])) {
    if ($settings['gallery_columns'] != '5') {
        $columns      = 12 / intval($settings['gallery_columns']);
        $item_class[] = 'col-lg-' . $columns;
    } elseif ($settings['gallery_columns'] == '5') {
        $item_class[] = 'dnetor-col-lg-5';
    }
}

$this->add_render_attribute('wrapper', 'class', $wrapper_class);
?>
<div <?php $this->print_render_attribute_string('wrapper') ?>>
    <div class="row dnetor-masonry-inner">
        <?php foreach ($settings['gallery'] as $i => $item) :
            $image_settings['image'] = $item;
            $item_setting_key = $this->get_repeater_setting_key('gallery_class', 'gallery', $i);
            $image_setting_key = $this->get_repeater_setting_key('image_class', 'gallery', $i);
            $caption = '';
            $image_post = get_post($item['id']);

            if ($image_post && $settings['display_caption'] && $image_post->post_type == 'attachment') {
                $caption = get_post_field('post_excerpt', $item['id']);
            }

            if (!empty($settings['hover_effect'])) {
                $item_class[] = 'dnetor-effect-' . $settings['hover_effect'];
            }

            if ($settings['gallery_lightbox'] === 'yes') {
                $image_attr['data-elementor-lightbox-slideshow'] = $this->get_id();
                $image_attr['href'] = $item['url'];
            } else {
                $image_attr['href'] = '#';
            }

            $this->add_render_attribute($item_setting_key, 'class', $item_class);
            $this->add_render_attribute($image_setting_key, $image_attr);
        ?>
            <div <?php $this->print_render_attribute_string($item_setting_key) ?>>
                <a <?php $this->print_render_attribute_string($image_setting_key) ?>>
                    <?php Group_Control_Image_Size::print_attachment_image_html($image_settings); ?>
                </a>
                <?php if (!empty($caption) && $settings['display_caption'] === 'show') : ?>
                    <figcaption class="dnetor-gallery-caption">
                        <?php echo esc_html($caption) ?>
                    </figcaption>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>