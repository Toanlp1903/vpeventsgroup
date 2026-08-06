(function ($) {
  "use strict";
  let DnetorToggleSwitchHandler = function ($scope, $) {
    const wrap = $scope.find(".dnetor-toggle-switch")[0];

    if (!wrap) {
      return;
    }

    let checkbox = $(wrap).find(".dnetor-toggle-switch-checkbox");
    let isCheck = $(checkbox).is(":checked");
    loadChecked(wrap, isCheck);

    $(checkbox).click(function (element) {
      let checked = element.target.checked;
      loadChecked(wrap, checked);
    });

    function loadChecked(wrap, checked) {
      if (checked) {
        $(wrap).find(".dnetor-toggle-switch-first").removeClass("label-active");
        $(wrap).find(".dnetor-toggle-switch-last").addClass("label-active");
        $(wrap).find(".dnetor-toggle-content-first").prop("hidden", true);
        $(wrap).find(".dnetor-toggle-content-last").removeAttr("hidden");
      } else {
        $(wrap).find(".dnetor-toggle-switch-first").addClass("label-active");
        $(wrap).find(".dnetor-toggle-switch-last").removeClass("label-active");
        $(wrap).find(".dnetor-toggle-content-first").removeAttr("hidden");
        $(wrap).find(".dnetor-toggle-content-last").prop("hidden", true);
      }
    }
  };

  window.addEventListener("elementor/frontend/init", () => {
    elementorFrontend.hooks.addAction(
      "frontend/element_ready/dnetor-toggle-switch.default",
      DnetorToggleSwitchHandler
    );
  });
})(jQuery);
