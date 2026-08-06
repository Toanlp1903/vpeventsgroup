<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;

/**
 * DnetorSiteLogo
 *
 * @package DEVNEX
 */
class SiteLogo extends DnetorWidgetBase
{
    function get_name()
    {
        return 'dnetor-logo';
    }

    function get_title()
    {
        return esc_html__('Site Logo', 'dnetor');
    }

    function get_icon()
    {
        return 'dnetor-badge eicon-site-logo';
    }

    public function get_keywords()
    {
        return [ 'dnetor', 'site', 'logo', 'branding' ];
    }

    public function get_style_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'logo'];
    }

    protected function register_controls()
    {
        $this->section_content();
    }

    private function section_content()
    {
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__('Content', 'dnetor'),
            ]
        );

        $this->add_responsive_control('alignment', [
            'label' => esc_html__('Alignment', 'dnetor'),
            'type' => Controls_Manager::CHOOSE,
            'options' => dnetor_get_alignment(),
            'selectors' => [
                '{{WRAPPER}} .elementor-widget-container' => 'display: -webkit-box; display: -ms-flexbox ; display: flex; -webkit-box-pack:{{VALUE}};-ms-flex-pack:{{VALUE}};justify-content:{{VALUE}}',
            ],
        ]);

        $this->add_responsive_control('max_width', [
            'label'      => esc_html__('Max Width', 'dnetor'),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => ['px', '%'],
            'range'      => [
                '%'  => [
                    'min' => 1,
                    'max' => 100,
                ],
                'px' => [
                    'min' => 1,
                    'max' => 500,
                ],
            ],
            'selectors'  => [
                '{{WRAPPER}} .site-logo' => 'max-width: {{SIZE}}{{UNIT}};',
                '{{WRAPPER}} img' => 'max-width: {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->add_control('link', [
            'label' => esc_html__('Link', 'dnetor'),
            'type' => Controls_Manager::SELECT,
            'options' => array(
                'none' => esc_html__('None', 'dnetor'),
                'custom' => esc_html__('Custom URL', 'dnetor'),
                'site' => esc_html__('Site URL', 'dnetor'),
            ),
            'default' => 'site',
        ]);

        $this->add_control(
            'custom_link',
            [
                'label' => esc_html__('Custom Link', 'dnetor'),
                'type' => Controls_Manager::URL,
                'dynamic' => [
                    'active' => true,
                ],
                'condition' => [
                    'link' => 'custom'
                ]
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('site-logo', $settings);
    }
}
