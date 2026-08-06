<?php
defined('ABSPATH') || exit;

if (!class_exists('Animation')) {

    class Animation
    {

        private static $_instance;

        public static function getInstance()
        {
            if (self::$_instance == null) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

        public function __construct()
        {
            add_filter('elementor/controls/animations/additional_animations', array($this, 'add_additional_animations'));
        }

        /**
         * Additional Animations
         */
        public function add_additional_animations($animations)
        {
            $animations['Devnex'] = [
                'dnetor-effect-fade-in-down' => 'Devnex - Fade In Down',
                'dnetor-effect-fade-in-left' => 'Devnex - Fade In Left',
                'dnetor-effect-fade-in-right' => 'Devnex - Fade In Right',
                'dnetor-effect-fade-in-up' => 'Devnex - Fade In Up',
            ];

            return $animations;
        }
    }

    Animation::getInstance();
}
