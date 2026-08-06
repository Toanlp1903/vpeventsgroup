<?php if (!defined('ABSPATH')) {
    exit;
} ?>

<?php $element->render_pricing_table_title($element); ?>
<div class="dnetor-pricing-table-header">
  <?php $element->render_pricing_table_featured($element); ?>
  <?php $element->render_pricing_table_type($element); ?>
</div>
<div class="dnetor-pricing-table-body">
  <?php $element->render_pricing_table_price($element); ?>
  <?php $element->render_pricing_table_items($element); ?>
</div>
<div class="dnetor-pricing-button-checkout">
  <?php $element->render_pricing_table_button($element); ?>
  <?php $element->render_pricing_checkout_description($element); ?>
</div>