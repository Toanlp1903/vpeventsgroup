<?php

namespace Dnetor;

use DirectoryIterator;

use Elementor\Widgets_Manager;
use Elementor\Widget_Base;

/**
 * WidgetsManager
 *
 * @package DEVNEX
 */
final class WidgetsManager
{
    /**
     * Plugin settings
     */
    private $settings;

    /**
     * Nope constructor
     */
    private function __construct()
    {
    }

    /**
     * Singleton
     */
    static function instance($return = false)
    {
        static $self = null;

        if (null === $self) {
            $self = new self;
            add_action('elementor/widgets/register', [$self, 'register_widgets']);
            add_action('elementor/elements/categories_registered', array($self, 'register_widget_categories'));
        }

        if ($return) {
            return $self;
        }
    }

    /**
     * Register widgets
     *
     * @internal Used as a callback.
     */
    function register_widgets(Widgets_Manager $widget_manager)
    {
        $files = new DirectoryIterator(DEVNEX_PATH . 'src/widgets');

        if (!class_exists('Dnetor\Widgets\DnetorWidgetBase')) {
            require DEVNEX_PATH . 'src/widgets/class-widget-base.php';
        }

        foreach ($files as $file) {
            if ($file->isDir() && !$file->isDot()) {
                $subFiles = new DirectoryIterator($file->getPathname());

                foreach ($subFiles as $subFile) {
                    if ($subFile->isFile() && false !== strpos($subFile->getFileName(), '.class.php')) {
                        require $file->getPathname() . '/' . $subFile->getFileName();

                        $classname = $this->getWidgetClassName($subFile->getFileName());
                        $widget = class_exists($classname) ? new $classname() : false;

                        if ($widget && $widget instanceof Widget_Base) {
                            $widget_manager->register($widget);
                        }
                    }
                }
            }
        }
    }


    /**
     * Register Devnex Addons category for widget element
     *
     * @since 1.0.0
     *
     * @param $elements_manager
     */
    public function register_widget_categories($elements_manager)
    {
        $elements_manager->add_category('dnetor-elements', array(
            'title' => esc_html__('Devnex Addons', 'dnetor'),
            'icon'  => 'font',
        ), 1);
    }

    /**
     * Get classname from filename
     *
     * @param string $filename
     *
     * @return string
     */
    private function getWidgetClassName($filename)
    {
        $_filename = trim(str_replace(['.class', '-', '.php'], ['', ' ', ''], $filename));

        return sprintf('%s\Widgets\%s', __NAMESPACE__, str_replace(' ', '', ucwords($_filename)));
    }
}

// Initialize.
WidgetsManager::instance();
