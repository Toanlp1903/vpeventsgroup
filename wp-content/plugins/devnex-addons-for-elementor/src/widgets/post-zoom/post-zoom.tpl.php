<?php
if (!defined('ABSPATH')) {
    exit;
}
/**
 * View template for Post Zoom widget
 *
 * @package DEVNEX\Templates
 */

$wrapper_class = array('dnetor-post-zoom column-'. $settings['posts_per_page']);
$item_class = array('dnetor-post-zoom-item');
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
                <div class="dnetor-post-thumbnail-inner">
                    <?php dnetor_get_template("layout/post/filed/cate.php", array(
                        'settings' => $settings,
                    )); ?>
                    <?php dnetor_get_template("layout/post/filed/thumbnail.php"); ?>
                </div>
                <div class="dnetor-post-content">
                    <div class="dnetor-post-meta">
                        <?php dnetor_get_template("layout/post/filed/author.php"); ?>
                        <?php dnetor_get_template("layout/post/filed/date.php"); ?>
                    </div>
                    <?php dnetor_get_template("layout/post/filed/title.php"); ?>
                    <?php dnetor_get_template("layout/post/filed/excerpt.php", array(
                        'settings' => $settings,
                    )); ?>
                </div>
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

