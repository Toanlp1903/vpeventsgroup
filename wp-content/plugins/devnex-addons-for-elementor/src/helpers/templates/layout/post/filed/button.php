<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<?php if ($settings['enable_button'] === 'yes') : ?>
    <a title="<?php the_title_attribute(); ?>" class="dnetor-btn btn-link btn-icon-right btn-read-more"
       href="<?php the_permalink(); ?>"
       aria-label="<?php echo esc_attr__('Read More', 'dnetor'); ?>"><?php echo esc_attr__('Read More', 'dnetor'); ?>
        <i class="far fa-arrow-right" aria-hidden="true"></i></a>
<?php endif; ?>