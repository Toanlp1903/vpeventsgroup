<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Plugin;

/**
 * View template for Countdown widget
 *
 * @package DEVNEX\Templates
 */

$showTime = [
    'show_days'    => $settings['show_days'],
    'show_hours'   => $settings['show_hours'],
    'show_minutes' => $settings['show_minutes']
];

$wrapperClass = [
    'dnetor-countdown',
    'dnetor-countdown-' . $settings['layout'],
];

$dueDate = $settings['due_date'];
$string = $this->getStrftime($settings);
$now = gmdate("Y-m-d H:i:s");
$gmt = get_gmt_from_date($dueDate . ':00');
$startDateGmt = get_gmt_from_date($now);
$startDate = strtotime($startDateGmt);
$dueDate = strtotime($gmt);
$remindTime = $dueDate - $startDate;
$secondLoop = 0;

if ($settings['expire_actions'] === 'loop') {
    $secondLoop = $this->getEvergreenInterval($settings['loop_hours'], $settings['loop_minutes']);
    if ($remindTime < 0) {
        $countLoop = ceil(($startDate - $dueDate) / $secondLoop);
        $remindTime += $secondLoop * $countLoop;
    }
    $this->add_render_attribute('wrapperAttr', 'data-loop', $secondLoop);
}

$remindTime = $remindTime < 0 ? 0 : $remindTime;
$actions = false;

if (!Plugin::instance()->editor->is_edit_mode()) {
    $actions = $this->getActions($settings);
}

$actions = $this->getActions($settings);

if ($actions) {
    $this->add_render_attribute('wrapperAttr', 'data-expire-actions', wp_json_encode($actions));
}

if ($settings['show_separate_digits'] == 'yes') {
    $wrapperClass[] = 'dnetor-countdown-timer-separate';
}
if ($settings['show_separate'] == 'yes') {
    $wrapperClass[] = 'dnetor-countdown-show-separate';
}

$this->add_render_attribute('wrapperAttr', [
    'class'             => $wrapperClass,
    'data-date'         => $remindTime,
    'data-show-setting' => wp_json_encode($showTime),
    'data-id'           => $this->get_id()
]);
?>
<div <?php $this->print_render_attribute_string('wrapperAttr'); ?>>
    <?php echo wp_kses_post($string); ?>
</div>
<?php if (
    $actions && is_array($actions) && 'message' == $actions['type']
    && !empty($settings['message_after_expire'])
) { ?>
    <div class="dnetor-countdown-expire-message">
        <?php echo esc_html($settings['message_after_expire']); ?>
    </div>
<?php } ?>