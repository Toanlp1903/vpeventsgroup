(function ($) {
    "use strict";

    const DnetorIconBoxHandler = function ($scope, $) {
        $scope.find("[data-vivus]").each(function ($index, element) {
            const $element = $(element);
            let observer = new IntersectionObserver(
                function (entries, observer) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            const settings = $element.data("vivus");
                            const $icon = $element.find(".elementor-icon");

                            if (settings && $icon.length > 0) {
                                const $svg = $icon.children("svg").not(".svg-defs-gradient");
                                if ($svg.length === 0) {
                                    return;
                                }

                                const options = {
                                    type: settings.type,
                                    duration: settings.duration,
                                    animTimingFunction: Vivus.EASE_OUT,
                                };

                                let vivus;
                                if (vivus) {
                                    vivus.destroy();
                                }
                                vivus = new Vivus($svg[0], options);

                                if ("yes" === settings.play_on_hover) {
                                    const $wrap = $element.closest(".dnetor-icon-box");
                                    $wrap.hover(function () {
                                        vivus.stop().reset().play(2);
                                    });
                                }
                            }
                            observer.unobserve(entry.target);
                        }
                    });
                },{
                    root: null,
                    rootMargin: '0px',
                    threshold: 0.1,
                }
            );
            observer.observe($element[0]);
        });
    };

    $(window).on("elementor/frontend/init", function () {
        elementorFrontend.hooks.addAction(
            "frontend/element_ready/dnetor-icon-box.default",
            DnetorIconBoxHandler
        );
    });
})(jQuery);