<?php
if (!defined('ABSPATH')) {
    exit;
} ?>

<?php if (get_the_title()) : ?>
    <h2 class="dnetor-post-title">
        <a href="<?php the_permalink(); ?>"><?php esc_html(the_title()); ?></a>
    </h2>
<?php endif; ?>