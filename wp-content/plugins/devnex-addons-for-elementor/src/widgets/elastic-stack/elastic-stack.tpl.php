<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Group_Control_Image_Size;

/**
 * View template for Image Box widget
 *
 * @package DEVNEX\Templates
 */

$items = $settings['items'];
$this->add_render_attribute('wrapper', 'class', 'dne-elastic-stack');
$this->add_render_attribute('wrapper', 'id', 'elastic-stack-wrapper-' . $this->get_id());
if (empty($items) || count($items) <= 0) {
    return;
}
?>
<div <?php $this->print_render_attribute_string('wrapper'); ?>>
    <div id="elastic-stack-<?php echo esc_attr($this->get_id()) ?>" class="elastic-stack">
        <?php
        foreach ($items as $key => $item) {
            $item_key = 'item_' . $item['_id'];

            $wrapper_btn = [
                'dnetor-btn',
                'dnetor-elastic-stack-btn',
            ];
            $this->add_render_attribute("button_wrapper{$item_key}", 'class', implode(' ', $wrapper_btn));
            $this->add_render_attribute("button_text{$item_key}", 'class', 'dnetor-btn-text');
        ?>
            <div class="grid-item">
                <div class="grid-item-inner">
                    <div class="dnetor-elastic-stack-content">
                        <?php if (!empty($item['title'])) : ?>
                            <div class="dnetor-elastic-stack-title"><?php echo wp_kses_post($item['title']); ?></div>
                        <?php endif; ?>

                        <?php if (!empty($item['description'])) : ?>
                            <div class="dnetor-elastic-stack-description"><?php echo wp_kses_post($item['description']); ?></div>
                        <?php endif; ?>
                        <?php if (!empty($item['button_text'])) : ?>
                            <a <?php $this->print_render_attribute_string("button_wrapper{$item_key}"); ?>>
                                <?php
                                if (!empty($item['button_text'])) : ?>
                                    <span <?php $this->print_render_attribute_string("button_text{$item_key}"); ?>><?php echo esc_html($item['button_text']); ?></span>
                                <?php
                                endif;
                                ?>
                            </a>
                        <?php endif; ?>
                    </div>
                    <div class="dnetor-elastic-stack-thumbnail">
                        <?php if (!empty($item['image'])) : ?>
                            <?php echo wp_kses_post(Group_Control_Image_Size::get_attachment_image_html($item, 'image_size', 'image')); ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
    <div class="elastic-stack-button dnetor-elastic-stack-next">
        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" fill="#000000" height="800px" width="800px" viewBox="0 0 330 330" xml:space="preserve">
            <path id="XMLID_222_" d="M250.606,154.389l-150-149.996c-5.857-5.858-15.355-5.858-21.213,0.001 c-5.857,5.858-5.857,15.355,0.001,21.213l139.393,139.39L79.393,304.394c-5.857,5.858-5.857,15.355,0.001,21.213 C82.322,328.536,86.161,330,90,330s7.678-1.464,10.607-4.394l149.999-150.004c2.814-2.813,4.394-6.628,4.394-10.606 C255,161.018,253.42,157.202,250.606,154.389z"></path>
        </svg>
    </div>
    <div class="elastic-stack-button dnetor-elastic-stack-prev">
        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" fill="#000000" height="800px" width="800px" viewBox="0 0 330 330" xml:space="preserve">
            <path id="XMLID_92_" d="M111.213,165.004L250.607,25.607c5.858-5.858,5.858-15.355,0-21.213c-5.858-5.858-15.355-5.858-21.213,0.001 l-150,150.004C76.58,157.211,75,161.026,75,165.004c0,3.979,1.581,7.794,4.394,10.607l150,149.996 C232.322,328.536,236.161,330,240,330s7.678-1.464,10.607-4.394c5.858-5.858,5.858-15.355,0-21.213L111.213,165.004z"></path>
        </svg>
    </div>
</div>