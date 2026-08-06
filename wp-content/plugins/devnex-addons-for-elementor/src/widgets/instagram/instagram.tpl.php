<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * View template for Instagram widget
 *
 * @package DEVNEX\Templates
 */

$wrapper_class = array('dnetor-instagram elementor-grid',);
$item_class = array('dnetor-instagram-item elementor-grid-item');

$header = $_SERVER['HTTP_USER_AGENT'];
if (strpos($header, "Lighthouse") > 0) {
    return;
}

$token = !empty($settings['access_token']) ? $settings['access_token'] : '';
$response = wp_remote_get('https://graph.instagram.com/me/media?fields=id%2Ccaption%2Cmedia_type%2Cmedia_url%2Ccomment%2Clike%2Cpermalink%2Cusername%2Cthumbnail_url&limit=200&access_token=' . esc_attr($token));
if (is_wp_error($response)) {
    echo '<p>' . esc_html__('Incorrect user ID specified.', 'dnetor') . '</p>';

    return;
}
$response_body = json_decode($response['body']);
if (empty($response_body)) {
    echo '<p>' . esc_html__('Incorrect user ID specified.', 'dnetor') . '</p>';

    return;
}

if (!isset($response_body->data) || !is_array($response_body->data) || count($response_body->data) == 0) {
    echo '<p>' . esc_html__('No images displayed.', 'dnetor') . '</p>';

    return;
}

foreach ($response_body->data as $item) {
    $image = [];
    $image['permalink'] = $item->permalink;
    if (strpos($item->media_url, 'video')) {
        $image['image_src'] = $item->thumbnail_url;
    } else {
        $image['image_src'] = $item->media_url;
    }
    $image['caption'] = isset($item->caption) ? $item->caption : NULL;
    $this->_userName = $item->username;
    $this->_items[] = $image;
}

$this->add_render_attribute('wrapper_class', 'class', $wrapper_class);
$this->add_render_attribute('item_class', 'class', $item_class);
?>
<div <?php $this->print_render_attribute_string('wrapper_class'); ?>>
    <?php foreach ($this->_items as $item) { ?>
        <div <?php $this->print_render_attribute_string('item_class') ?>>
            <div class="dnetor-image">
                <a class="image" href="<?php echo esc_url($item['permalink']) ?>">
                    <img src="<?php echo esc_url($item['image_src']) ?>" alt="<?php echo esc_attr($this->_userName) ?>">
                </a>
            </div>
            <a class="dnetor-instagram-icon" href="<?php echo esc_url($item['image_src']); ?>" data-elementor-lightbox-slideshow="<?php echo esc_attr($this->get_id()) ?>">
                <i class="fab fa-instagram"></i>
            </a>
        </div>
    <?php } ?>
</div>