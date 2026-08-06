<?php
if (!defined('ABSPATH')) {
    exit;
}
$category = get_the_category();
?>
<?php if (!empty($category) && $settings['enable_cate'] === 'yes') : ?>
    <div class="entry-categories">
        <ul class="post-categories cat-label">
            <?php foreach ($category as $cat) : ?>
                <li>
                    <a href="<?php echo esc_url(get_category_link($cat) ); ?>">
                        <?php echo esc_html($cat->name); ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
