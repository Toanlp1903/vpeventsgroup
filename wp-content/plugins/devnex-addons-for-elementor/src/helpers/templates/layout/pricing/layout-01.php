<?php if (!defined('ABSPATH')) {
    exit;
} ?>

<div class="dnetor-pricing-table-header">
  <?php $element->render_pricing_table_featured($element); ?>
  <?php $element->render_pricing_table_type($element); ?>
  <?php $element->render_pricing_table_title($element); ?>
</div>
<div class="dnetor-pricing-table-body">
  <?php $element->render_pricing_table_price($element); ?>
  <div class="dnetor-pricing-button-checkout">
    <?php $element->render_pricing_table_button($element); ?>
  </div>
  <?php $element->render_pricing_checkout_description($element); ?>
  <?php $element->render_pricing_table_items($element); ?>
</div>
<div class="dnetor-pricing-table-footer">
</div>