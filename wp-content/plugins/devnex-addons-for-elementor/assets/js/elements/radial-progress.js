(function ($) {
    "use strict";
    var DnetorRadialProgressHandler = function ($scope, $) {
        var animatedElement = $scope.find(".dnetor-radial-progress");

        let delay = $(animatedElement).attr("data-delay");
        let speed = $(animatedElement).attr("data-speed");

        animatedElement
            .find(".radial-progress-circle")
            .css("animation-duration", speed + "ms");

        setTimeout(function () {
            animatedElement
                .find(".radial-progress-circle")
                .css("animation-play-state", "running");
        }, delay);
    };

    var DnetorRadialProgressScrollWidgetHandler = function ($scope, $) {
        let observer = new IntersectionObserver(
            function (entries, observer) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        DnetorRadialProgressHandler($(entry.target), $);
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                root: null,
                rootMargin: '0px',
                threshold: 0.1,
            }
        );
        observer.observe($scope[0]);
    };

    $(window).on("elementor/frontend/init", function () {
        if (elementorFrontend.isEditMode()) {
            elementorFrontend.hooks.addAction(
                "frontend/element_ready/dnetor-radial-progress.default",
                DnetorRadialProgressHandler
            );
        } else {
            elementorFrontend.hooks.addAction(
                "frontend/element_ready/dnetor-radial-progress.default",
                DnetorRadialProgressScrollWidgetHandler
            );
        }
    });
})(jQuery);
