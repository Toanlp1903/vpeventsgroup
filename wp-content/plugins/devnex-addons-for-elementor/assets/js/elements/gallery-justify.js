(function ($) {
  "use strict";
  const DnetorGalleryJustifyHandler = function ($scope, $) {
    const galleryJustify = $scope.find(".dnetor-gallery-justify");
    const option = galleryJustify.data("setting-gallery");
    const defaults = {
      rowHeight: 100,
      maxRowHeight: false,
      maxRowsCount: 0,
      sizeRangeSuffixes: {},
      lastRow: "nojustify",
      thumbnailPath: undefined,
      captions: false,
      margins: 10,
      border: -1,
      waitThumbnailsLoad: true,
      randomize: false,
      filter: false,
      sort: false,
      rtl: false,
      selector: "a, div:not(.spinner)",
      imgSelector: "> img, > a > img",
      extension: /.[^.]+$/,
      refreshTime: 250,
      refreshSensitivity: 0,
      rel: "",
      target: "",
      justifyThreshold: 0.75,
      cssAnimation: true,
      imagesAnimationDuration: 500,
      captionSettings: {
        animationDuration: 500,
        visibleOpacity: 0.7,
        nonVisibleOpacity: 0.0,
      },
    };

    const options = $.extend({}, defaults, option);
    galleryJustify.imagesLoaded(function () {
      galleryJustify.justifiedGallery(options);
    });
  };

  window.addEventListener("elementor/frontend/init", function () {
    elementorFrontend.hooks.addAction(
      "frontend/element_ready/dnetor-gallery-justify.default",
      DnetorGalleryJustifyHandler
    );
  });
})(jQuery);
