<?php
if (!defined('ABSPATH')) {
  exit;
}

$pagination_class = ["swiper-pagination"];

$element->add_render_attribute('pagination', 'class', $pagination_class);
$element->add_render_attribute('pagination', 'id', "custom-pagination-" . esc_attr($elementId));

?>
<div <?php $element->print_render_attribute_string("pagination") ?>></div>