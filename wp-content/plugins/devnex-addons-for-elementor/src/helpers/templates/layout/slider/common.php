<?php if (!empty($settings['pagination']) || !empty($settings['pagination_tablet']) || !empty($settings['pagination_mobile'])) : ?>
    <?php dnetor_get_template("layout/slider/pagination.php", [
        'element' => $element,
        'settings' => $settings,
        'elementId' => $elementId,
    ]);
    ?>
<?php endif; ?>

<?php if (!empty($settings['navigation']) || !empty($settings['navigation_tablet']) || !empty($settings['navigation_mobile'])) : ?>
    <?php dnetor_get_template("layout/slider/navigation.php", [
        'element' => $element,
        'settings' => $settings,
        'elementId' => $elementId,
    ]);
    ?>
<?php endif; ?>

<?php if (!empty($settings['scrollbar']) || !empty($settings['scrollbar_tablet']) || !empty($settings['scrollbar_mobile'])) : ?>
    <div class="swiper-scrollbar" id="custom-scrollbar-<?php echo esc_attr($elementId); ?>"></div>
<?php endif; ?>