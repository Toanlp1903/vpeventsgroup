(function ($) {
  "use strict";
  let DnetorTabsHandler = function ($scope, $) {
    const tabWrap = $scope.find(".dnetor-tabs")[0];

    if (!tabWrap) {
      return;
    }

    const tabsContainer = tabWrap.querySelector(".dnetor-tabs-list");
    const tabButtons = tabsContainer.querySelectorAll(".dnetor-tabs-nav-item");
    const tabPanels = tabWrap.querySelectorAll(".dnetor-tabs-panel");

    function firstLoadWidth() {
      const currentTab = tabsContainer.querySelector(".dnetor-tabs-active");
      const currentTabWidth =
        currentTab.offsetWidth / tabsContainer.offsetWidth;
      tabsContainer.style.setProperty("--_tab_width", currentTabWidth);
    }

    firstLoadWidth();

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
        panel.setAttribute("hidden");
      });

      activePanel.removeAttribute("hidden");

      $(newTab).addClass("dnetor-tabs-active");
      newTab.focus();

      moveIndicator(oldTab, newTab);
    }

    // move underline indicator
    function moveIndicator(oldTab, newTab) {
      const newTabPosition = oldTab.compareDocumentPosition(newTab);
      const newTabWidth = newTab.offsetWidth / tabsContainer.offsetWidth;
      let transitionWidth;

      // if the new tab is to the right
      if (newTabPosition === 4) {
        transitionWidth =
          newTab.offsetLeft + newTab.offsetWidth - oldTab.offsetLeft;
      } else {
        // if the tab is to the left
        transitionWidth =
          oldTab.offsetLeft + oldTab.offsetWidth - newTab.offsetLeft;
        tabsContainer.style.setProperty(
          "--_tab_left",
          newTab.offsetLeft + "px"
        );
      }

      tabsContainer.style.setProperty(
        "--_tab_width",
        transitionWidth / tabsContainer.offsetWidth
      );

      setTimeout(() => {
        tabsContainer.style.setProperty(
          "--_tab_left",
          newTab.offsetLeft + "px"
        );
        tabsContainer.style.setProperty("--_tab_width", newTabWidth);
      }, 220);
    }
  };
  window.addEventListener("elementor/frontend/init", () => {
    elementorFrontend.hooks.addAction(
      "frontend/element_ready/dnetor-tabs-vertical.default",
      DnetorTabsHandler
    );
  });
})(jQuery);
