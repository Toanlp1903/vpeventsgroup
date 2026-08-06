<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Icons_Manager;

$icon_class = [
    'slider-item',
    'slider-separator-icon',
    'dnetor-icons'
];

$element->add_render_attribute("separator_icon", 'class', $icon_class);
?>

<div class="dnetor-testimonial-item slider-item slider-item-wrap">
    <div class="layout-2-top">
        <div class="dnetor-testimonial-info">
            <?php dnetor_get_template("layout/testimonial/filed/avatar.php", array(
                'image_html' => $image_html,
            )); ?>
            <?php dnetor_get_template("layout/testimonial/filed/author.php", array(
                'item' => $item,
            )); ?>
            <?php dnetor_get_template("layout/testimonial/filed/job.php", array(
                'item' => $item,
            )); ?>
        </div>
        <?php dnetor_get_template("layout/testimonial/filed/quote.php", array(
            'quote_icon_html' => $quote_icon_html,
        )); ?>
    </div>
    <?php dnetor_get_template("layout/testimonial/filed/content.php", array(
        'item' => $item,
    )); ?>
    <?php dnetor_get_template("layout/testimonial/filed/rating.php", array(
        'html_rating' => $html_rating,
    )); ?>
</div>

<?php if (!empty($settings['separator_icon']) && !empty($settings['separator_icon']['value'])) :  ?>
    <div <?php $element->print_render_attribute_string('separator_icon') ?>>
        <?php Icons_Manager::render_icon($settings['separator_icon']); ?>
    </div>
<?php endif; ?>