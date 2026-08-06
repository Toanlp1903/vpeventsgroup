(function ($) {
  "use strict";

  var SwiperHandler = function ($scope, $) {
    const element = $scope.find(".swiper")[0];
    if (!element) {
      return false;
    }

    let elementId = element.getAttribute("id");
    let id = element.getAttribute("data-swiper_id");
    let options = JSON.parse(element.getAttribute("data-options"));

    let swiperOptions = {};
    let config = swiperConfig(swiperOptions, options, id);
    new Swiper("#" + elementId, config);
  };

  $(window).on("elementor/frontend/init", function () {
    elementorFrontend.hooks.addAction(
      "frontend/element_ready/dnetor-image-slider.default",
      SwiperHandler
    );
    elementorFrontend.hooks.addAction(
      "frontend/element_ready/dnetor-team-member.default",
      SwiperHandler
    );
  });
})(jQuery);
