<?php
if (!defined('ABSPATH')) {
    exit;
} ?>

<?php dnetor_get_template("layout/post/filed/thumbnail.php"); ?>
<div class="dnetor-post-content">
    <?php dnetor_get_template("layout/post/filed/cate.php", array(
        'settings' => $settings,
    )); ?>
    <?php dnetor_get_template("layout/post/filed/title.php"); ?>
    <?php dnetor_get_template("layout/post/filed/excerpt.php", array(
        'settings' => $settings,
    )); ?>
    <div class="dnetor-post-meta">
        <?php dnetor_get_template("layout/post/filed/author.php"); ?>
        <?php dnetor_get_template("layout/post/filed/date.php"); ?>
    </div>
    <?php dnetor_get_template("layout/post/filed/button.php", array(
        'settings' => $settings,
    )); ?>
</div>