(function ($) {
    "use strict";
    var DnetorImageHandler = function ($scope, $) {
        const imageWrapper = $scope.find(".dnetor-image-wrapper");
        const type = imageWrapper.data('scroll');

        let  lastScrollTop = 0;
        $(window).scroll(function() {
            const  scrollTop = $(this).scrollTop();
            const  scrollDirection = scrollTop > lastScrollTop ? 'down' : 'up';
            lastScrollTop = scrollTop;
            const  windowHeight = $(window).height();

            imageWrapper.find('.dnetor-image').each(function() {
                const image = $(this);
                const imageHeight = image.height();
                const imageOffsetTop = image.offset().top;
                const imageMiddle = imageOffsetTop + imageHeight / 2;
                const windowMiddle = scrollTop + windowHeight / 2;
                const distanceToMiddle = windowMiddle - imageMiddle;

                if(type === 'vertical'){
                    const translateY = scrollDirection === 'down' ? -distanceToMiddle * 0.2 : -distanceToMiddle * 0.2;
                    image.css("transform", "translateY(" + translateY + "px)");
                }
                if(type === 'horizontal'){
                    const translateX = scrollDirection === 'down' ? -distanceToMiddle * 0.2 : -distanceToMiddle * 0.2;
                    image.css("transform", "translateX(" + translateX + "px)");
                }
                if(type === 'rotate'){
                    const rotateDeg = scrollDirection === 'down' ? -distanceToMiddle * 0.2 : distanceToMiddle * 0.2;
                    image.css("transform", "rotate(" + rotateDeg + "deg)");
                }
                if (type === 'scale') {
                    const scaleFactor = 0.001;
                    let scaleValue = 1 + (distanceToMiddle * scaleFactor);
                    scaleValue = Math.max(1, Math.min(1.5, scaleValue));
                    image.css("transform", "scale(" + scaleValue + ")");
                }
            });
        });
    };

    $(window).on("elementor/frontend/init", function () {
        elementorFrontend.hooks.addAction(
            "frontend/element_ready/dnetor-image.default",
            DnetorImageHandler
        );
    });
})(jQuery);
