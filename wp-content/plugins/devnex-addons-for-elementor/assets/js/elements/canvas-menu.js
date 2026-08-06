(function ($) {
    "use strict";
    var DnetorCanvasMenuHandler = function ($scope, $) {
        const canvasMenu = $scope.find(".dnetor-canvas-menu");
        const menuContent = canvasMenu.find('.dnetor-menu-canvas-content');
        const overlay = canvasMenu.find('.bg-overlay');
        const close = canvasMenu.find('.menu-top i');

        function closeMenu() {
            menuContent.removeClass('active');
            canvasMenu.removeClass('on');
            canvasMenu.find(".dnetor-canvas-menu-icon").removeClass('on');
            overlay.hide();
        }

        canvasMenu.find(".menu-item-has-children > a").on("click", function(e) {
            const parent = $(this).closest("li");
            const subMenus = parent.find(">.sub-menu,>.children");

            e.preventDefault();
            subMenus.slideToggle();
        });

        canvasMenu.find(".dnetor-canvas-menu-icon").on('click', function () {
            $(this).toggleClass('on');
            if ($(this).hasClass('on')) {
                canvasMenu.addClass('on');
                menuContent.addClass('active');
                menuContent.css('transition','transform .5s');
                overlay.show();
            } else {
                canvasMenu.removeClass('on');
                menuContent.removeClass('active');
                overlay.hide();
            }
        });

        overlay.on('click', closeMenu);
        close.on('click', closeMenu);
    };

    $(window).on("elementor/frontend/init", function () {
        elementorFrontend.hooks.addAction(
            "frontend/element_ready/dnetor-canvas-menu.default",
            DnetorCanvasMenuHandler
        );
    });
})(jQuery);
