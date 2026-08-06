(function ($) {
    "use strict";
    var DnetorProgressHandler = function ($scope, $) {
        var $progressbar = $scope.find(".progress-bar");
        $.each($progressbar, function () {
            var settings = $(this).data("settings"),
                length = settings.progress_value,
                speed = settings.speed;
            $(this).css({
                opacity: "1",
                width: length + "%",
                "transition-duration": speed + "ms",
            });
        });
    };

    var DnetorProgressScrollWidgetHandler = function ($scope, $) {
        let observer = new IntersectionObserver(
            function (entries, observer) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        DnetorProgressHandler($(entry.target), $);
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
                "frontend/element_ready/dnetor-progress.default",
                DnetorProgressHandler
            );
        } else {
            elementorFrontend.hooks.addAction(
                "frontend/element_ready/dnetor-progress.default",
                DnetorProgressScrollWidgetHandler
            );
        }
    });
})(jQuery);
