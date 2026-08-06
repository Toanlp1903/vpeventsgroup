<?php

namespace Dnetor\Widgets;

/**
 * DnetorButton
 *
 * @package DEVNEX
 */
class Button extends DnetorWidgetBase
{
    function get_name()
    {
        return 'dnetor-button';
    }

    function get_title()
    {
        return esc_html__('Button', 'dnetor');
    }

    function get_icon()
    {
        return 'dnetor-badge eicon-button';
    }

    public function get_keywords()
    {
        return ['dnetor', 'button'];
    }

    protected function register_controls()
    {
        $this->section_content();
        $this->section_button_style();
        $this->section_icon_style();
    }

    private function section_content()
    {
        register_button_content($this);
    }

    private function section_button_style()
    {
        register_button_style($this);
    }

    private function section_icon_style()
    {
        register_button_icon_style($this);
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('button', $settings);
    }

    protected function content_template()
    {
        $this->get_view_template('button');
    }
}
