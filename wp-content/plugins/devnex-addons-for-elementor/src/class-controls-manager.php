<?php

namespace Dnetor;

use DirectoryIterator;
use Elementor\Controls_Manager;
use Elementor\Base_Data_Control;
use Elementor\Group_Control_Base;

final class ControlsManager
{
    /**
     * Singleton
     */
    public static function instance($return = false)
    {
        static $self = null;

        if (null === $self) {
            $self = new self;
            add_action('elementor/controls/controls_registered', [$self, 'controls_registered']);
        }

        if ($return) return $self;
    }

    public function controls_registered(Controls_Manager $manager)
    {
        $controlDir = DEVNEX_PATH . 'src/controls';
        $files = new DirectoryIterator($controlDir);
        foreach ($files as $file) {
            if ($file->isFile()) {
                $filename = $file->getFileName();
                if (false !== strpos($filename, '.php')) {
                    require sprintf('%s/%s', $controlDir, $filename);

                    $classname = $this->getControlClassName($filename);
                    $control = class_exists($classname) ? new $classname() : false;


                    if ($control && $control instanceof Base_Data_Control) {
                        $manager->register($control);
                    }
                }
            }
        }


        $controlGroupDir = DEVNEX_PATH . 'src/controls/groups';
        $groupFiles = new DirectoryIterator($controlGroupDir);
        foreach ($groupFiles as $groupfile) {
            if ($groupfile->isFile()) {
                $filename = $groupfile->getFileName();
                if (false !== strpos($filename, '.php')) {
                    require sprintf('%s/%s', $controlGroupDir, $filename);

                    $classname = $this->getControlGroupClassName($filename);
                    $control = class_exists($classname) ? new $classname() : false;

                    if ($control && $control instanceof Group_Control_Base) {
                        $manager->add_group_control($control::get_type(), $control);
                    }
                }
            }
        }
    }

    /**
     * Extract classname from filename
     *
     * @param string $filename
     *
     * @return string
     */
    private function getControlClassName($filename, $folder = '')
    {
        $_filename = trim(str_replace(['class.', '-', '.php'], ['', ' ', ''], $filename));

        return sprintf('%s\Controls\%s', __NAMESPACE__, str_replace(' ', '', ucwords($_filename)));
    }

    /**
     * Extract classname from filename
     *
     * @param string $filename
     *
     * @return string
     */
    private function getControlGroupClassName($filename, $folder = '')
    {
        $_filename = trim(str_replace(['class.', '-', '.php'], ['', ' ', ''], $filename));

        return sprintf('%s\Controls\Groups\%s', __NAMESPACE__, str_replace(' ', '', ucwords($_filename)));
    }
}

ControlsManager::instance();
