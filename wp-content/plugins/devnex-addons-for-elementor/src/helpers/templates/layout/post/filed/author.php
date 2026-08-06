<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="dnetor-post-author">
    <?php echo get_avatar(get_the_author_meta('ID'), 32); ?>
    <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>"><?php the_author(); ?></a>
</div>
