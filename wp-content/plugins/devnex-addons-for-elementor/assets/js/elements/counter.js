(function ($) {
    "use strict";

    const DnetorCounterHandler = function ($scope, $) {
        const counter = $scope.find(".dnetor-counter-number");

        if ("IntersectionObserver" in window) {
            const observerOptions = {
                root: null,
                rootMargin: "0px",
                threshold: 0.1
            };

            const observerCallback = function (entries, observer) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        const element = $(entry.target);
                        const duration = element.data("duration");
                        const toValue = element.data("to-value");
                        const fromValue = element.data("from-value");

                        const options = {
                            duration: duration,
                            toValue: toValue,
                            fromValue: fromValue,
                        };
                        element.numerator(options);
                        observer.unobserve(entry.target);
                    }
                });
            };

            const observer = new IntersectionObserver(observerCallback, observerOptions);
            counter.each(function () {
                observer.observe(this);
            });
        }
    };

    $(window).on("elementor/frontend/init", function () {
        elementorFrontend.hooks.addAction(
            "frontend/element_ready/dnetor-counter.default",
            DnetorCounterHandler
        );
    });
})(jQuery);