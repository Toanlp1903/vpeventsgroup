(function ($) {
    "use strict";
    var DnetorAnimatedHeadlineHandler = function ($scope, $) {
        var animatedHeadline = $scope.find(".dnetor-animated-headline");
        animatedHeadline.find('.dnetor-svg svg path').css("animation-play-state","running");
    };

    var DnetorAnimatedHeadlineScrollWidgetHandler = function ($scope, $) {
        let observer = new IntersectionObserver(
            function (entries, observer) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        DnetorAnimatedHeadlineHandler($(entry.target), $);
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
                "frontend/element_ready/dnetor-animated-headline.default",
                DnetorAnimatedHeadlineHandler
            );
        } else {
            elementorFrontend.hooks.addAction(
                "frontend/element_ready/dnetor-animated-headline.default",
                DnetorAnimatedHeadlineScrollWidgetHandler
            );
        }
    });
})(jQuery);
