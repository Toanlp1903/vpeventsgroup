(function ($) {
  "use strict";
  var DnetorElasticStackHandler = function ($scope, $) {
    $scope.each(function () {
      let wrapperId = $scope.find(".dne-elastic-stack").attr("id");
      const _this = $scope.find(".elastic-stack");
      let elementId = $(_this).attr("id");

      const maxHeight = Math.max.apply(
        null,
        $("#" + elementId + " .grid-item")
          .map(function () {
            return $(this).height();
          })
          .get()
      );

      $("#" + elementId + " .grid-item").css("height", maxHeight + "px");

      const elasticstackheight = maxHeight + 100;
      $("#" + elementId).css("height", elasticstackheight + "px");

      const $element = document.getElementById(elementId);
      new ElastiStack($element, wrapperId, {
        distDragBack: 200,
        distDragMax: 450,
      });
    });
  };

  $(window).on("elementor/frontend/init", function () {
    elementorFrontend.hooks.addAction(
      "frontend/element_ready/dnetor-elastic-stack.default",
      DnetorElasticStackHandler
    );
  });
})(jQuery);
