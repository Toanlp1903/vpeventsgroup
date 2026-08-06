(function ($) {
  "use strict";
  const DnetorMasonryHandler = function ($scope, $) {
    const galleryMasonry = $scope.find(".dnetor-gallery-masonry").eq(0);
    galleryMasonry.imagesLoaded(function () {
      $(".dnetor-masonry-inner").isotope({
        itemSelector: ".dnetor-gallery-item",
        percentPosition: true,
        transitionDuration: 1500,
        masonry: {
          columnWidth: ".dnetor-gallery-item",
        },
      });
    });
  };

  window.addEventListener("elementor/frontend/init", function () {
    elementorFrontend.hooks.addAction(
      "frontend/element_ready/dnetor-gallery-masonry.default",
      DnetorMasonryHandler
    );
  });
})(jQuery);
