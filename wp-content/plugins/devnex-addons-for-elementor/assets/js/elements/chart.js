(function ($) {
    "use strict";

    var DnetorChartHandler = function ($scope, $) {
        var $chartElement = $scope.find(".dnetor-chart"),
            chatType = $chartElement.data("chart-type"),
            options = $chartElement.data("chart-options"),
            labels = $chartElement.data("chart-labels"),
            datasets = $chartElement.data("chart-datasets"),
            more_setting = $chartElement.data("chart-additional-options"),
            chartId = more_setting.chatId,
            $ctx = $scope.find("#" + chartId),
            defaultOptions = {
                maintainAspectRatio: false,
            };

        console.log(options);
        console.log('dsadsads');
        options = $.extend(true, defaultOptions, options);
        new Chart($ctx, {
            type: chatType,
            data: {
                labels: labels,
                datasets: datasets,
            },
            options: options,
        });
    };

    window.addEventListener("elementor/frontend/init", () = > {
        elementorFrontend.hooks.addAction(
        "frontend/element_ready/dnetor-chart.default",
        DnetorChartHandler
    );
})
    ;
})(jQuery);
