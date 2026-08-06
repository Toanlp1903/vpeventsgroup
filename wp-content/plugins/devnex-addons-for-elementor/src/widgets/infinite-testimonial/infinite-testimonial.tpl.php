<?php
if (!defined('ABSPATH')) {
    exit;
}
/**
 * View template for Testimonial widget
 *
 * @package DEVNEX\Templates
 */

use Elementor\Group_Control_Image_Size;


$container_class = ["dnetor-infinite-testimonial slider-wrapper"];

$layout = "";
if (!empty($settings['layout'])) {
    $layout = $settings['layout'];
    array_push($container_class, 'dnetor-infinite-testimonial-' . $layout);
}

$container_class[] = "slide-transition-right-to-left";
if (!empty($settings['transition_type']) && $settings['transition_type'] == 'left_to_right') {
    $container_class[] = "slide-transition-left-to-right";
}

$quote_icon_html = "";
if (!empty($settings['quote_icon_show']) && !empty($settings['quote_icon'])) {
    $quote_icon_html =  Group_Control_Image_Size::get_attachment_image_html($settings, 'avatar_size', 'quote_icon');
}

if (!empty($settings['blur_effect'])) {
    $container_class[] = 'slide-blur-effect';
}

$this->add_render_attribute('testimonial_container', 'class', $container_class);

?>
<div <?php $this->print_render_attribute_string("testimonial_container") ?>>
    <div class="slider-items">
        <?php foreach ($settings['slide_content'] as $index => $item) :
            $image_html = '';
            if (!empty($item['avatar'])) {
                $image_html =  Group_Control_Image_Size::get_attachment_image_html($item, 'avatar_size', 'avatar');
            }

            $html_rating = [];
            if (!empty($item['rating'])) {
                $rating = absint($item['rating']);

                for ($i = 1; $i <= 5; $i++) {
                    $html_rating[] = ($i <= $rating) ?  '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>';
                }
            }
        ?>
            <?php dnetor_get_template("layout/testimonial/infinite/" . $layout . ".php", [
                'item' => $item,
                "element" => $this,
                "settings" => $settings,
                "html_rating" => $html_rating,
                "image_html" => $image_html,
                "quote_icon_html" => $quote_icon_html,
            ]);
            ?>

        <?php endforeach; ?>
    </div>

    <div class="slider-items">
        <?php foreach ($settings['slide_content'] as $index => $item) :
            $image_html = '';
            if (!empty($item['avatar'])) {
                $image_html =  Group_Control_Image_Size::get_attachment_image_html($item, 'avatar_size', 'avatar');
            }

            $html_rating = [];
            if (!empty($item['rating'])) {
                $rating = absint($item['rating']);

                for ($i = 1; $i <= 5; $i++) {
                    $html_rating[] = ($i <= $rating) ?  '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>';
                }
            }
        ?>
            <?php dnetor_get_template("layout/testimonial/infinite/" . $layout . ".php", [
                "item" => $item,
                "element" => $this,
                "settings" => $settings,
                "html_rating" => $html_rating,
                "image_html" => $image_html,
                "quote_icon_html" => $quote_icon_html,
            ]);
            ?>

        <?php endforeach; ?>
    </div>
</div>