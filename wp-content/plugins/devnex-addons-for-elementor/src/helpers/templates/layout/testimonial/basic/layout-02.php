<?php
if (!defined('ABSPATH')) {
    exit;
} ?>
<div class="swiper-slide dnetor-testimonial-item">
    <?php dnetor_get_template("layout/testimonial/filed/rating.php", array(
        'html_rating' => $html_rating,
    )); ?>
    <?php dnetor_get_template("layout/testimonial/filed/content.php", array(
        'item' => $item,
    )); ?>
    <div class="dnetor-testimonial-info">
        <?php if (!empty($image_html)) : ?>
            <div class="dnetor-testimonial-avatar">
                <?php echo wp_kses_post($image_html); ?>
                <?php dnetor_get_template("layout/testimonial/filed/quote.php", array(
                    'quote_icon_html' => $quote_icon_html,
                )); ?>
            </div>
        <?php endif; ?>
        <div class="dnetor-testimonial-info-detail">
            <?php dnetor_get_template("layout/testimonial/filed/author.php", array(
                'item' => $item,
            )); ?>
            <?php dnetor_get_template("layout/testimonial/filed/job.php", array(
                'item' => $item,
            )); ?>
        </div>

    </div>
</div>