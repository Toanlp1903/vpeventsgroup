<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Group_Control_Image_Size;

/**
 * View template for Team Member widget
 *
 * @package DEVNEX\Templates
 */

$team_member_tag = 'span';
$wrapper_class = array('dnetor-team-member');
$item_class = array('dnetor-team-member-item');
$image_wrapper_class = array('dnetor-image');
$image_class = array('image');
$name_class = array('dnetor-team-member-name');
$position_class = array('dnetor-team-member-pos');
$des_class = array('dnetor-team-member-des');
$content_class = array('dnetor-team-member-content');

if (!empty($settings['layout'])) {
    array_push($wrapper_class, 'dnetor-team-member-' . $settings['layout']);
}

$is_slider = false;
if ($settings['enable_slider'] === 'yes') {
    array_push($wrapper_class, 'swiper-container');
    $wrapper_class = render_swiper_class($settings, $wrapper_class);
    array_push($item_class, 'swiper-slide');
    $is_slider = true;

    $options = config_swiper_attributes($settings);
    $this->add_render_attribute('swiper_container', 'id', "swiper-" . $this->get_id());
    $this->add_render_attribute('swiper_container', 'data-swiper_id', $this->get_id());
    $this->add_render_attribute('swiper_container', 'data-options', wp_json_encode($options));
    $this->add_render_attribute('swiper_container', 'class', ["swiper dne-swiper"]);
} else {
    array_push($wrapper_class, 'elementor-grid');
    array_push($item_class, 'elementor-grid-item');
}

$this->add_render_attribute('wrapper_class', 'class', $wrapper_class);
?>

<?php if ($is_slider) : ?>
    <div <?php $this->print_render_attribute_string("wrapper_class") ?>>
        <div <?php $this->print_render_attribute_string("swiper_container") ?>>
            <div class="swiper-wrapper">
            <?php else : ?>
                <div <?php $this->print_render_attribute_string('wrapper_class'); ?>>
                <?php endif; ?>

                <?php foreach ($settings['items'] as $item) {
                    $item_id = $item['_id'];
                    $item_key = 'item_' . $item_id;
                    $image_html = $social_html = "";
                    $toggle_icon = null;
                    $name = isset($item['name']) ? $item['name'] : '';
                    $position = isset($item['position']) ? $item['position'] : '';
                    $description = isset($item['description']) ? $item['description'] : '';
                    $social_list = !empty($item['social_list']) ? $item['social_list'] : '';
                    $progressBar = !empty($item["bar_multiple"]) ? $item['bar_multiple'] : [];
                    $progressBarTitle = !empty($item["progress_bar_title"]) ? $item['progress_bar_title'] : "";

                    if (!empty($item['image'])) {
                        $image_html =  Group_Control_Image_Size::get_attachment_image_html($item, 'thumbnail', 'image');
                        $image_src = $item['image']['url'];;
                    }

                    if (!empty($settings['hover_effect'])) {
                        $item_class[] = 'dnetor-effect-' . $settings['hover_effect'];
                    }

                    if (!empty($item['link']['url'])) {
                        $this->add_link_attributes("image{$item_key}", $item['link']);
                        $this->add_link_attributes("name_link{$item_key}", $item['link']);
                        $team_member_tag = 'a';
                    }
                    $social_items = [];
                    if ($item['show_social'] == 'yes') {
                        if (!empty($item['social_items'])) {
                            $social_items = $item['social_items'];
                            if (!empty($item['toggle_icon'])) {
                                $toggle_icon = $item['toggle_icon'];
                            }
                        }
                    }

                    $this->add_render_attribute('item_class', 'class', $item_class);
                    $this->add_render_attribute("image_wrapper{$item_key}", 'class', $image_wrapper_class);
                    $this->add_render_attribute("image{$item_key}", 'class', $image_class);
                    $this->add_render_attribute("name{$item_key}", 'class', $name_class);
                    $this->add_render_attribute("position{$item_key}", 'class', $position_class);
                    $this->add_render_attribute("des{$item_key}", 'class', $des_class);
                    $this->add_render_attribute("content{$item_key}", 'class', $content_class);
                ?>
                    <?php dnetor_get_template("layout/team-member/" . $settings['layout'] . ".php", [
                        'element' => $this,
                        'item_key' => $item_key,
                        "image_html" => $image_html,
                        "image_src" => $image_src,
                        "team_member_tag" => $team_member_tag,
                        "name" => $name,
                        "position" => $position,
                        "description" => $description,
                        "social_items" => $social_items,
                        "toggle_icon" => $toggle_icon,
                        "progress_bar" => $progressBar,
                        "progress_bar_title" => $progressBarTitle,
                        'is_slider' => $is_slider,
                    ]);
                    ?>
                <?php } ?>

                <?php if ($is_slider) : ?>
                </div>
            </div>
            <?php dnetor_get_template("layout/slider/common.php", [
                        'element' => $this,
                        'settings' => $settings,
                        'elementId' => $this->get_id(),
                    ]); ?>
        </div>
    <?php else : ?>
    </div>
<?php endif; ?>