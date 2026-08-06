(function ($) {
    "use strict";
    var DnetorTeamMemberProgressHandler = function ($scope, $) {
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

    var DnetorTeamMemberProgressScrollWidgetHandler = function ($scope, $) {
        let observer = new IntersectionObserver(
            function (entries, observer) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        DnetorTeamMemberProgressHandler($(entry.target), $);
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

    var DnetorTeamMemberHandler = function ($scope, $e) {
        let toggleIconElement = $scope.find(".dnetor-team-member-toggle-icon");

        if (!toggleIconElement) {
            return;
        }

        $(toggleIconElement).on("click", function () {
            let iconWrap = $(this)
                .closest(".dnetor-team-member-icon-wrap")
                .find(".dnetor-team-member-social");

            $(iconWrap).slideToggle(300);
        });
    };

    $(window).on("elementor/frontend/init", function () {
        if (elementorFrontend.isEditMode()) {
            elementorFrontend.hooks.addAction(
                "frontend/element_ready/dnetor-team-member.default",
                DnetorTeamMemberProgressHandler
            );
        } else {
            elementorFrontend.hooks.addAction(
                "frontend/element_ready/dnetor-team-member.default",
                DnetorTeamMemberProgressScrollWidgetHandler
            );
        }

        elementorFrontend.hooks.addAction(
            "frontend/element_ready/dnetor-team-member.default",
            DnetorTeamMemberHandler
        );
    });
})(jQuery);
