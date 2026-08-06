(function ($) {
    "use strict";
    const DnetorPostZoomHandler = function ($scope, $) {
        const element = $scope.find(".dnetor-post-zoom");
        const postItem = element.find('.dnetor-post-zoom-item');

        postItem.first().addClass("active");
        postItem.on({
            mouseenter: function() {
                if (!$(this).hasClass("active")) {
                    postItem.removeClass("active");
                    $(this).addClass("active");
                }
            },
        });
    };

    $(window).on("elementor/frontend/init", function () {
        elementorFrontend.hooks.addAction(
            "frontend/element_ready/dnetor-post-zoom.default",
            DnetorPostZoomHandler
        );
    });
})(jQuery);
