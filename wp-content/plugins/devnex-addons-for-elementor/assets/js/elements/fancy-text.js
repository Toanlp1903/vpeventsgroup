(function ($) {
    "use strict";
    const DnetorFancyTextHandler = function ($scope) {
        const element = $scope.find(".dnetor-fancy-text");
        const options_default = {
            animationDelay: 4500,
            barAnimationDelay: 3800,
            typingSpeed: 50,
            typingDelay: 2500,
            typingLoop: true,
            typingCursor: false,
        };

        element.each(function () {
            const $this = $(this);
            const options = $.extend({}, options_default, $this.data("options"));

            if (options.animationDelay < 3000) {
                options.barWaiting = options.animationDelay * (10 / 100);
            } else {
                options.barWaiting = options.animationDelay - 3000;
            }

            const duration = $this.hasClass("loading-bar")
                ? options.barAnimationDelay
                : options.animationDelay;

            if ($this.hasClass("loading-bar")) {
                setTimeout(function () {
                    $this.find(".dnetor-fancy-text-animated").addClass("is-loading");
                }, options.barWaiting);
            }

            if ($this.hasClass("dnetor-fancy-text-typing")) {
                const text = $this.data("text");
                $this.find(".dnetor-fancy-text-animated").typed({
                    strings: text,
                    typeSpeed: options.typingSpeed,
                    backSpeed: 0,
                    startDelay: 300,
                    backDelay: options.typingDelay,
                    showCursor: options.typingCursor,
                    loop: true,
                    typingCursor: false,
                });
            } else {
                setTimeout(function () {
                    hideWord($this.find(".dnetor-fancy-text-show").eq(0), options);
                }, duration);
            }
        });

        function hideWord($word, options) {
            const nextWord = takeNext($word);
            const isLoading = $word
                .parents(".dnetor-fancy-text")
                .hasClass("dnetor-fancy-text-loading");

            if (isLoading) {
                $word.parent(".dnetor-fancy-text-animated").removeClass("is-loading");
                switchWord($word, nextWord);

                setTimeout(
                    function () {
                        hideWord(nextWord, options);
                    },
                    isLoading ? options.barAnimationDelay : options.animationDelay
                );

                if (isLoading) {
                    setTimeout(function () {
                        $word.parent(".dnetor-fancy-text-animated").addClass("is-loading");
                    }, options.barWaiting);
                }
            } else {
                switchWord($word, nextWord);
                setTimeout(function () {
                    hideWord(nextWord, options);
                }, options.animationDelay);
            }
        }

        function takeNext($word) {
            return $word.is(":last-child")
                ? $word.parent().children().eq(0)
                : $word.next();
        }

        function switchWord($oldWord, $newWord) {
            $oldWord
                .removeClass("dnetor-fancy-text-show")
                .addClass("dnetor-fancy-text-hidden");
            $newWord
                .removeClass("dnetor-fancy-text-hidden")
                .addClass("dnetor-fancy-text-show");
        }
    };

    $(window).on("elementor/frontend/init", function () {
        elementorFrontend.hooks.addAction(
            "frontend/element_ready/dnetor-fancy-text.default",
            DnetorFancyTextHandler
        );
    });
})(jQuery);
