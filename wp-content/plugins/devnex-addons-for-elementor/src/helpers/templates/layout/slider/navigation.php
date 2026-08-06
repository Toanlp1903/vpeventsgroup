<?php
if (!defined('ABSPATH')) {
  exit;
}

use Elementor\Icons_Manager;

$navigation_class = ["custom-navigation dnetor-icons"];

$navigationType = "type1";
if (!empty($settings['navigation_type'])) {

  $navigationType = $settings['navigation_type'];
  $navigation_class[] = "navigation-" . $settings['navigation_type'];
} else {
  $navigation_class[] = "navigation-type1";
}

$navigation_class_next = $navigation_class_prev = $navigation_class;
$navigation_class_next[] = "custom-navigation-next";
$navigation_class_prev[] = "custom-navigation-prev";
$element->add_render_attribute('navigation_next', 'class', $navigation_class_next);
$element->add_render_attribute('navigation_next', 'id', "custom-navigation-next-" . esc_attr($elementId));

$element->add_render_attribute('navigation_prev', 'class', $navigation_class_prev);
$element->add_render_attribute('navigation_prev', 'id', "custom-navigation-prev-" . esc_attr($elementId));
?>

<?php if ($navigationType == "type1") : ?>
  <div <?php $element->print_render_attribute_string("navigation_next") ?>>
    <?php if (!empty($settings['navigation_next_icon'])) : ?>
      <?php
      Icons_Manager::render_icon($settings['navigation_next_icon']);
      ?>
    <?php else : ?>
      <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" fill="#000000" height="800px" width="800px" id="Layer_1" viewBox="0 0 330 330" xml:space="preserve">
        <path id="XMLID_222_" d="M250.606,154.389l-150-149.996c-5.857-5.858-15.355-5.858-21.213,0.001 c-5.857,5.858-5.857,15.355,0.001,21.213l139.393,139.39L79.393,304.394c-5.857,5.858-5.857,15.355,0.001,21.213 C82.322,328.536,86.161,330,90,330s7.678-1.464,10.607-4.394l149.999-150.004c2.814-2.813,4.394-6.628,4.394-10.606 C255,161.018,253.42,157.202,250.606,154.389z"></path>
      </svg>
    <?php endif; ?>
  </div>

  <div <?php $element->print_render_attribute_string("navigation_prev") ?>>
    <?php if (!empty($settings['navigation_previuos_icon'])) : ?>
      <?php
      Icons_Manager::render_icon($settings['navigation_previuos_icon']);
      ?>
    <?php else : ?>
      <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" fill="#000000" height="800px" width="800px" id="Layer_1" viewBox="0 0 330 330" xml:space="preserve">
        <path id="XMLID_92_" d="M111.213,165.004L250.607,25.607c5.858-5.858,5.858-15.355,0-21.213c-5.858-5.858-15.355-5.858-21.213,0.001 l-150,150.004C76.58,157.211,75,161.026,75,165.004c0,3.979,1.581,7.794,4.394,10.607l150,149.996 C232.322,328.536,236.161,330,240,330s7.678-1.464,10.607-4.394c5.858-5.858,5.858-15.355,0-21.213L111.213,165.004z"></path>
      </svg>
    <?php endif; ?>
  </div>
<?php else : ?>
  <div class="dnetor-swiper-navigation-wrap">
    <div <?php $element->print_render_attribute_string("navigation_prev") ?>>
      <?php if (!empty($settings['navigation_previuos_icon'])) : ?>
        <span class="navigation_icon navigation_previuos_icon">
          <?php
          Icons_Manager::render_icon($settings['navigation_previuos_icon']);
          ?>
        </span>
      <?php endif; ?>

      <?php if (!empty($settings['navigation_previuos_text'])) : ?>
        <span class="navigation_text navigation_text_next">
          <?php echo esc_html($settings['navigation_previuos_text']); ?>
        </span>
      <?php endif; ?>
    </div>
    <span class="swiper-navigation-dot"></span>

    <div <?php $element->print_render_attribute_string("navigation_next") ?>>
      <?php if (!empty($settings['navigation_next_text'])) : ?>
        <span class="navigation_text navigation_text_next">
          <?php echo esc_html($settings['navigation_next_text']); ?>
        </span>
      <?php endif; ?>
      <?php if (!empty($settings['navigation_next_icon'])) : ?>
        <span class="navigation_icon navigation_next_icon">
          <?php
          Icons_Manager::render_icon($settings['navigation_next_icon']);
          ?>
        </span>
      <?php endif; ?>
    </div>
  </div>
<?php endif; ?>