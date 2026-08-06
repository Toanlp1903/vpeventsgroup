(function ($) {
  "use strict";
  var DnetorImageComparisonHandler = function ($scope, $) {
    const image_comparison = $scope.find(".dnetor-image-comparison");
    const options = image_comparison.data("options");
    const default_option = {
      default_offset_pct: 0.5,
      orientation: "horizontal",
      before_label: "Before",
      after_label: "After",
      no_overlay: false,
      move_slider_on_hover: false,
      move_with_handle_only: true,
      click_to_move: false,
    };
    const mergedOptions = $.extend({}, default_option, options);
    image_comparison.twentytwenty(mergedOptions);
  };

  $(window).on("elementor/frontend/init", function () {
    elementorFrontend.hooks.addAction(
      "frontend/element_ready/dnetor-image-comparison.default",
      DnetorImageComparisonHandler
    );
  });
})(jQuery);
