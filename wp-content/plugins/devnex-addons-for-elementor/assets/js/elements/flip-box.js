(function ($) {
  function DnetorFlipBoxHandler() {
    if (elementorFrontend.isEditMode()) {
      elementor.channels.editor.on(
        "section:activated",
        function (sectionName, editor) {
          const editedElement = editor.getOption("editedElementView");
          const isSideBSection =
            -1 !==
            ["flip_box_back", "flip_box_back_style"].indexOf(sectionName);
          const $backLayer = editedElement.$el.find(".dnetor-flip-box-back");

          if ("dnetor-flip-box" !== editedElement.model.get("widgetType")) {
            return;
          }
          editedElement.$el.toggleClass(
            "dnetor-flip-box-flipped",
            isSideBSection
          );

          if (isSideBSection) {
            $backLayer.css("transition", "none");
          }
          if (!isSideBSection) {
            setTimeout(function () {
              $backLayer.css("transition", "");
            }, 10);
          }
        }
      );
    }
  }

  $(window).on("elementor/frontend/init", function () {
    elementorFrontend.hooks.addAction(
      "frontend/element_ready/dnetor-flip-box.default",
      DnetorFlipBoxHandler
    );
  });
})(jQuery);
