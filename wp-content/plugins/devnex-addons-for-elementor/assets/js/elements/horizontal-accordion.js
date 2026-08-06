(function ($) {
    "use strict";

    function DnetorHorizontalAccordionHandler($scope, $) {
        const accordion = $scope.find(".dnetor-horizontal-accordion");

        accordion.on("click", ".dnetor-horizontal-accordion-header", function (e) {
            e.preventDefault();
            const $this = $(this);
            const item = $this.closest(".dnetor-horizontal-accordion-item");
            const activeItem = accordion.find(".item-active");

            if (!item.hasClass("item-active")) {
                activeItem.removeClass("item-active");
                item.addClass("item-active");
            }
        });
    }

    $(window).on("elementor/frontend/init", function () {
        elementorFrontend.hooks.addAction(
            "frontend/element_ready/dnetor-horizontal-accordion.default",
            function ($scope) {
                DnetorHorizontalAccordionHandler($scope, $);
            }
        );
    });
})(jQuery);
