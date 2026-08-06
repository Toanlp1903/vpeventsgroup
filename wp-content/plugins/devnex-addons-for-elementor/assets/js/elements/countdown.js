(function ($) {
  "use strict";

  class CountdownTimer {
    constructor(wrapper) {
      this.cache = null;
      this.cacheElements(wrapper);
      this.initializeClock();
    }

    cacheElements($scope) {
      const countDown = $scope.find(".dnetor-countdown");
      const endTime = new Date();
      const timeRemaining = countDown.data("date");
      const loop = countDown.data("loop");
      endTime.setSeconds(endTime.getSeconds() + parseInt(timeRemaining) - 1);

      this.cache = {
        countDown,
        timeInterval: null,
        elements: {
          $countdown: countDown,
          $daysSpan: countDown.find(".dnetor-countdown-days"),
          $hoursSpan: countDown.find(".dnetor-countdown-hours"),
          $minutesSpan: countDown.find(".dnetor-countdown-minutes"),
          $secondsSpan: countDown.find(".dnetor-countdown-seconds"),
          $expireMessage: countDown
            .parent()
            .find(".dnetor-countdown-expire-message"),
        },
        data: {
          id: countDown.data("id"),
          endTime,
          actions: countDown.data("expire-actions"),
          showSetting: countDown.data("show-setting"),
          timeRemaining,
          endTimeLoop: loop,
        },
      };
    }

    updateClock() {
      const self = this;
      const timeRemaining = this.getTimeRemaining(
        this.cache.data.endTime,
        this.cache.data.showSetting
      );

      for (const timePart in timeRemaining.parts) {
        const $element = self.cache.elements["$" + timePart + "Span"];
        let partValue = timeRemaining.parts[timePart].toString();

        if (partValue.length === 1) {
          partValue = "0" + partValue;
        }

        if ($element.length) {
          $element.text(partValue);
        }
      }

      if (timeRemaining.total <= 0) {
        clearInterval(this.cache.timeInterval);
        this.runActions();
      }
    }

    initializeClock() {
      const self = this;
      this.updateClock();

      this.cache.timeInterval = setInterval(function () {
        self.updateClock();
      }, 1000);
    }

    runActions() {
      const self = this;

      if (!this.cache.data.actions) {
        return;
      }

      const actions = this.cache.data.actions;

      switch (actions.type) {
        case "hide":
          self.cache.countDown.hide();
          break;
        case "redirect":
          if (actions.redirect_url) {
            window.location.href = actions.redirect_url;
          }
          break;
        case "message":
          self.cache.elements.$expireMessage.show();
          break;
        case "loop":
          const endTime = new Date();
          endTime.setSeconds(
            endTime.getSeconds() + parseInt(self.cache.data.endTimeLoop) - 1
          );
          self.cache.data.endTime = endTime;
          self.initializeClock();
          break;
      }
    }

    getTimeRemaining(endTime, setting) {
      const timeRemaining = endTime - new Date();
      let seconds = Math.floor((timeRemaining / 1000) % 60);
      let minutes = Math.floor((timeRemaining / 1000 / 60) % 60);
      let hours = Math.floor((timeRemaining / (1000 * 60 * 60)) % 24);
      let days = Math.floor(timeRemaining / (1000 * 60 * 60 * 24));

      if (setting.show_days === "") {
        hours += days * 24;
      }

      if (setting.show_days === "" && setting.show_hours === "") {
        minutes = hours * 60 + minutes;
      }

      if (setting.show_days !== "" && setting.show_hours === "") {
        minutes = hours * 60 + minutes;
      }

      if (
        setting.show_days === "" &&
        setting.show_hours === "" &&
        setting.show_minutes === ""
      ) {
        seconds = minutes * 60 + seconds;
      }

      if (
        setting.show_days !== "" &&
        setting.show_hours === "" &&
        setting.show_minutes === ""
      ) {
        seconds = hours * 60 * 60 + seconds;
      }

      if (
        setting.show_days !== "" &&
        setting.show_hours !== "" &&
        setting.show_minutes === ""
      ) {
        seconds = minutes * 60 + seconds;
      }

      if (days < 0 || hours < 0 || minutes < 0) {
        seconds = minutes = hours = days = 0;
      }

      return {
        total: timeRemaining,
        parts: {
          days,
          hours,
          minutes,
          seconds,
        },
      };
    }
  }

  const DnetorCountdownHandler = function ($scope, $) {
    new CountdownTimer($scope);
  };

  $(window).on("elementor/frontend/init", function () {
    elementorFrontend.hooks.addAction(
      "frontend/element_ready/dnetor-countdown.default",
      DnetorCountdownHandler
    );
  });
})(jQuery);
