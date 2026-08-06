(function ($) {
  "use strict";
  let DnetorTabsHandler = function ($scope, $) {
    const tabWrap = $scope.find(".dnetor-tabs-horizontal")[0];

    if (!tabWrap) {
      return;
    }

    const tabsContainer = tabWrap.querySelector(".dnetor-tabs-list");
    const tabButtons = tabsContainer.querySelectorAll(".dnetor-tabs-nav-item");
    const tabPanels = tabWrap.querySelectorAll(".dnetor-tabs-panel");

    tabsContainer.addEventListener("click", (e) => {
      const clickedTab = e.target.closest(".dnetor-tabs-nav-item");
      const currentTab = tabsContainer.querySelector(".dnetor-tabs-active");
      if (!clickedTab || clickedTab === currentTab) return;

      switchTab(clickedTab);
    });

    function switchTab(newTab) {
      const oldTab = tabsContainer.querySelector(".dnetor-tabs-active");
      const activePanelId = newTab.getAttribute("data-tab_id");

      const activePanel = tabsContainer
        .closest(".dnetor-tabs-header")
        .nextElementSibling.querySelector("#" + CSS.escape(activePanelId));
      tabButtons.forEach((button) => {
        $(button).removeClass("dnetor-tabs-active");
      });

      tabPanels.forEach((panel) => {
        $(panel).attr("hidden");
      });

      activePanel.removeAttribute("hidden");

      $(newTab).addClass("dnetor-tabs-active");
      newTab.focus();
    }
  };
  window.addEventListener("elementor/frontend/init", () => {
    elementorFrontend.hooks.addAction(
      "frontend/element_ready/dnetor-tabs-horizontal.default",
      DnetorTabsHandler
    );
  });
})(jQuery);
