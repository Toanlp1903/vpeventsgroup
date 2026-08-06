<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * View template for Gallery Metro Widget
 *
 * @package DEVNEX\Templates
 */


use Elementor\Group_Control_Image_Size;

$wrapper_class = ['dnetor-gallery', 'dnetor-gallery-metro'];
$image_attr = ['class' => 'image'];
$gallery_item  = $settings['gallery_item'];
$this->add_render_attribute('wrapper', 'class', $wrapper_class);
?>
<div <?php $this->print_render_attribute_string('wrapper') ?>>
    <?php foreach ($settings['gallery'] as $key => $item) :
        $item_class = ['dnetor-gallery-item'];
        $image_setting_key = $this->get_repeater_setting_key('image_class', 'gallery', $key);
        $caption = '';
        $image_post = get_post($item['id']);

        $item_col    = 1;
        $item_row    = 1;
        $item_row_md = $item_row;
        $item_row_sm = $item_row_md;
        $item_col_md = $item_col;
        $item_col_sm = $item_col_md;

        if ($gallery_item) {
            $item_count = count($gallery_item);
            $item_index = $settings['gallery_loop'] !== 'yes' ? $key : $key % $item_count;

            if ($item_index < $item_count) {
                if (isset($gallery_item[$item_index]['number_column_mobile']) && $gallery_item[$item_index]['number_column_mobile'] !== '') {
                    $item_col_sm  = $gallery_item[$item_index]['number_column_mobile'];
                    $item_class[] = 'dnetor-gc-sm-' . $item_col_sm;
                }
                if (isset($gallery_item[$item_index]['number_column_tablet']) && $gallery_item[$item_index]['number_column_tablet'] !== '') {
                    $item_col_md  = $gallery_item[$item_index]['number_column_tablet'];
                    $item_class[] = 'dnetor-gc-md-' . $item_col_md;
                }
                if (isset($gallery_item[$item_index]['number_column']) && $gallery_item[$item_index]['number_column'] !== '') {
                    $item_col     = $gallery_item[$item_index]['number_column'];
                    $item_class[] = 'dnetor-gc-' . $item_col;
                }
                if (isset($gallery_item[$item_index]['number_row_mobile']) && $gallery_item[$item_index]['number_row_mobile'] !== '') {
                    $item_row_sm  = $gallery_item[$item_index]['number_row_mobile'];
                    $item_class[] = 'dnetor-gr-sm-' . $item_row_sm;
                }
                if (isset($gallery_item[$item_index]['number_row_tablet']) && $gallery_item[$item_index]['number_row_tablet'] !== '') {
                    $item_row_md  = $gallery_item[$item_index]['number_row_tablet'];
                    $item_class[] = 'dnetor-gr-md-' . $item_row_md;
                }
                if (isset($gallery_item[$item_index]['number_row']) && $gallery_item[$item_index]['number_row'] !== '') {
                    $item_row     = $gallery_item[$item_index]['number_row'];
                    $item_class[] = 'dnetor-gr-' . $item_row;
                }
            }
        }

        $ratio = $settings['ratio_height'] / $settings['ratio_width'];
        $item_ratio = ($ratio * ($item_row / $item_col)) * 100 . '%';
        $item_ratio_md = ($ratio * ($item_row_md / $item_col_md)) * 100 . '%';
        $item_ratio_sm = ($ratio * ($item_row_sm / $item_col_sm)) * 100 . '%';

        $item_bg = array();
        $item_bg[] = "background-image: url('{$item['url']}');";
        $item_bg[] = '--dnetor-gallery-ratio: ' . $item_ratio . ';';
        $item_bg[] = '--dnetor-gallery-ratio-md: ' . $item_ratio_md . ';';
        $item_bg[] = '--dnetor-gallery-ratio-sm: ' . $item_ratio_sm . ';';
        $style_attr =  implode(' ', $item_bg);
        $image_attr['style'] = $style_attr;

        if ($image_post && $settings['display_caption'] && $image_post->post_type == 'attachment') {
            $caption = get_post_field('post_excerpt', $item['id']);
        }

        if ($settings['gallery_lightbox'] === 'yes') {
            $image_attr['data-elementor-lightbox-slideshow'] = $this->get_id();
            $image_attr['href'] = $item['url'];
        } else {
            $image_attr['href'] = '#';
        }

        $item_class_string = implode(' ', $item_class);
        $item_setting_key = $this->get_repeater_setting_key('gallery_grid', 'gallery_item', $key);
        $this->add_render_attribute($item_setting_key, 'class', $item_class);
        $this->add_render_attribute($image_setting_key, $image_attr);
    ?>
        <div <?php $this->print_render_attribute_string($item_setting_key) ?>>
            <a <?php $this->print_render_attribute_string($image_setting_key) ?>></a>
            <?php if (!empty($caption) && $settings['display_caption'] === 'show') : ?>
                <figcaption class="dnetor-gallery-caption">
                    <?php echo esc_html($caption) ?>
                </figcaption>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>