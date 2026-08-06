<?php if (!defined('ABSPATH')) {
    exit;
} ?>

<div class="swiper-slide dnetor-testimonial-item">
    <div class="dnetor-testimonial-info">
        <div class="dnetor-testimonial-info-detail">
            <?php dnetor_get_template("layout/testimonial/filed/author.php", array(
                'item' => $item,
            )); ?>
            <?php dnetor_get_template("layout/testimonial/filed/job.php", array(
                'item' => $item,
            )); ?>
        </div>
    </div>
    <?php dnetor_get_template("layout/testimonial/filed/quote.php", array(
        'quote_icon_html' => $quote_icon_html,
    )); ?>

    <?php dnetor_get_template("layout/testimonial/filed/content.php", array(
        'item' => $item,
    )); ?>

    <?php dnetor_get_template("layout/testimonial/filed/rating.php", array(
        'html_rating' => $html_rating,
    )); ?>
</div>