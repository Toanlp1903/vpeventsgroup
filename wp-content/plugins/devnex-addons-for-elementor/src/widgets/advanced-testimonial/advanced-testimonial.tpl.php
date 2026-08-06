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


$swiper_class = ["dne-swiper swiper"];
$options = config_advanced_swiper_testimonial();
$container_class = render_swiper_class($settings, ["dnetor-advanced-testimonial", "swiper-container"]);

$layout = "";
if (!empty($settings['layout'])) {
    $layout = $settings['layout'];
    array_push($container_class, 'dnetor-testimonial-' . $layout);
}

$this->add_render_attribute('swiper_container', 'id', "swiper-" . $this->get_id());
$this->add_render_attribute('swiper_container', 'data-swiper_id', $this->get_id());

$quote_icon_html = "";
if (!empty($settings['quote_icon_show']) && !empty($settings['quote_icon'])) {
    $quote_icon_html =  Group_Control_Image_Size::get_attachment_image_html($settings, 'avatar_size', 'quote_icon');
}

$this->add_render_attribute('testimonial_container', 'class', $container_class);

$this->add_render_attribute('swiper_container', 'data-options', wp_json_encode($options));
$this->add_render_attribute('swiper_container', 'class', $swiper_class);
?>
<div <?php $this->print_render_attribute_string("testimonial_container") ?>>
    <div class="avatar-swiper swiper">
        <div class="swiper-wrapper">
            <?php foreach ($settings['slide_content'] as $index => $item) :
                $item_key = 'item_' . $item['_id'];
                $this->add_render_attribute($item_key, 'class', 'swiper-slide ' . $item_key);

                $avatar_html = '';
                if (!empty($item['avatar'])) {
                    $avatar_html =  Group_Control_Image_Size::get_attachment_image_html($item, 'avatar_size', 'avatar');
                }
            ?>
                <div <?php $this->print_render_attribute_string($item_key); ?>>
                    <div class="dnetor-testimonial-avatar">
                        <?php echo wp_kses_post($avatar_html) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div <?php $this->print_render_attribute_string("swiper_container") ?>>
        <div class="swiper-wrapper slider-items">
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
                <?php dnetor_get_template("layout/testimonial/advanced/" . $layout . ".php", [
                    'item' => $item,
                    "html_rating" => $html_rating,
                    "image_html" => $image_html,
                    "quote_icon_html" => $quote_icon_html,
                ]);
                ?>

            <?php endforeach; ?>
        </div>
    </div>
</div>