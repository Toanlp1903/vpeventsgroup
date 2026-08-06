<?php
if (!defined('ABSPATH')) {
    exit;
}
/**
 * View template for Post Grid widget
 *
 * @package DEVNEX\Templates
 */

$wrapper_class = array('dnetor-post-grid elementor-grid');
if(!empty($settings['layout'])){
    $wrapper_class[] = $settings['layout'];
}
$item_class = array('dnetor-post-grid-item elementor-grid-item');
$this->add_render_attribute('wrapper_class', 'class', $wrapper_class);
$query = dnetor_post_wp_query($settings);
?>
<div <?php $this->print_render_attribute_string('wrapper_class'); ?>>
    <?php
    if ($query->have_posts()) :
        while ($query->have_posts()) : $query->the_post();
            $item_id = get_the_ID();
            $item_key = 'item_' . $item_id;
            $this->add_render_attribute("item_class{$item_key}", 'class', $item_class);
            ?>
            <article <?php $this->print_render_attribute_string("item_class{$item_key}"); ?>>
                <?php dnetor_get_template("layout/post/" . $settings['layout'] . ".php", [
                    'settings' => $settings,
                ]); ?>
            </article>
        <?php
        endwhile;
    else :
        ?>
        <p class="no-posts-found"><?php esc_html_e('No posts found!', 'dnetor') ?></p>
    <?php
    endif;
    wp_reset_postdata();
    ?>
</div>

