(function ($) {
  "use strict";
  const DnetorAccordionHandler = function ($scope, $) {
    var $advanceAccordion = $scope.find(".dnetor-accordion"),
      $accordionHeader = $scope.find(".dnetor-accordion-header"),
      $accordionType = $advanceAccordion.data("type"),
      $accordionSpeed = $advanceAccordion.data("toogle-speed");

    firstLoadAccordin();

    $accordionHeader.unbind("click").click(function (e) {
      e.preventDefault();
      var $this = $(this);
      if ($accordionType === "accordion") {
        if ($this.hasClass("show")) {
          $this.removeClass("show item-active").next().slideUp($accordionSpeed);
        } else {
          $this
            .parent()
            .parent()
            .find(".dnetor-accordion-header")
            .removeClass("show item-active");
          $this
            .parent()
            .parent()
            .find(".dnetor-accordion-content")
            .slideUp($accordionSpeed);
          $this
            .toggleClass("show item-active")
            .next()
            .slideToggle($accordionSpeed);
        }
      } else {
        if ($this.hasClass("show")) {
          $this.removeClass("show item-active").next().slideUp($accordionSpeed);
        } else {
          $this.addClass("show item-active").next().slideDown($accordionSpeed);
        }
      }
    });

    function firstLoadAccordin() {
      $accordionHeader.each(function (index, element) {
        if ($accordionType === "accordion") {
          if ($(element).hasClass("active-default")) {
            $(element)
              .parent()
              .parent()
              .find(".dnetor-accordion-header")
              .removeClass("show item-active");
            $(element)
              .parent()
              .parent()
              .find(".dnetor-accordion-content")
              .slideUp($accordionSpeed);
            $(element)
              .toggleClass("show item-active")
              .next()
              .slideToggle($accordionSpeed);
          }
        } else {
          if ($(element).hasClass("active-default")) {
            $(element)
              .addClass("show item-active")
              .next()
              .slideDown($accordionSpeed);
          }
        }
      });
    }
  };

  $(window).on("elementor/frontend/init", function () {
    elementorFrontend.hooks.addAction(
      "frontend/element_ready/dnetor-accordion.default",
      DnetorAccordionHandler
    );
  });
})(jQuery);
