(function ($) {
    "use strict";
    var DnetorMarkerHandler = function ($scope, $) {
        const imageMarker = $scope.find(".dnetor-image-marker");
        const pointIcon = imageMarker.find(".dnetor-point-icon");

        pointIcon.on({
            mouseenter: function () {
                $(this).siblings(".dnetor-point-tooltip").addClass('open');
            },
            mouseleave: function () {
                $(this).siblings(".dnetor-point-tooltip").removeClass('open');
            },
        });
    };

    $(window).on("elementor/frontend/init", function () {
        elementorFrontend.hooks.addAction(
            "frontend/element_ready/dnetor-image-marker.default",
            DnetorMarkerHandler
        );
    });
})(jQuery);
