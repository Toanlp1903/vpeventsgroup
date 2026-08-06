(function ($) {
  "use strict";

  let TestimonialHandler = function ($scope, $) {
    const element = $scope.find(".dne-swiper")[0];

    let avatar = $scope.find(".avatar-swiper"),
      swiperOptions = {};

    if (!element) {
      return false;
    }

    if (avatar[0]) {
      var swiper_avatar = new Swiper(avatar[0], {
        spaceBetween: 0,
        slidesPerView: 3,
        watchSlidesProgress: true,
        breakpoints: {
          768: {
            slidesPerView: 5,
          },
          1200: {
            slidesPerView: 5,
          },
        },
      });

      swiperOptions.thumbs = {
        swiper: swiper_avatar,
      };
    }

    let elementId = element.getAttribute("id");
    let id = element.getAttribute("data-swiper_id");
    let options = JSON.parse(element.getAttribute("data-options"));

    let config = swiperConfig(swiperOptions, options, id);

    new Swiper("#" + elementId, config);
  };

  $(window).on("elementor/frontend/init", function () {
    elementorFrontend.hooks.addAction(
      "frontend/element_ready/dnetor-testimonial.default",
      TestimonialHandler
    );
    elementorFrontend.hooks.addAction(
      "frontend/element_ready/dnetor-advanced-testimonial.default",
      TestimonialHandler
    );
  });
})(jQuery);
