<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Border;
use Elementor\Utils;

/**
 * DnetorImage
 *
 * @package DEVNEX
 */
class Image extends DnetorWidgetBase
{
    function get_name()
    {
        return 'dnetor-image';
    }

    function get_title()
    {
        return esc_html__('Image', 'dnetor');
    }

    function get_icon()
    {
        return 'dnetor-badge eicon-image';
    }

    public function get_keywords()
    {
        return ['dnetor', 'image', 'photo', 'visual'];
    }

    public function get_style_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'image'];
    }

    public function get_script_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'image'];
    }

    protected function register_controls()
    {
        $this->section_content();
        $this->section_effect();
        $this->section_content_style();
    }

    private function section_content()
    {
        $this->start_controls_section(
            'section_image',
            [
                'label' => esc_html__('Content', 'dnetor'),
            ]
        );

        $this->add_control(
            'image',
            [
                'label' => esc_html__('Choose Image', 'dnetor'),
                'type' => Controls_Manager::MEDIA,
                'dynamic' => [
                    'active' => true,
                ],
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'thumbnail',
                'default'   => 'full',
            ]
        );

        $this->add_control(
            'link',
            [
                'label' => esc_html__('Link', 'dnetor'),
                'type' => Controls_Manager::URL,
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        $this->add_control(
            'view',
            [
                'label' => esc_html__('View', 'dnetor'),
                'type' => Controls_Manager::HIDDEN,
                'default' => 'traditional',
            ]
        );

        $this->end_controls_section();
    }

    private function section_effect()
    {
        $this->start_controls_section(
            'section_effect',
            [
                'label' => esc_html__('Effect', 'dnetor'),
            ]
        );

        $this->add_control(
            'hover_effect',
            [
                'label'   => esc_html__('Hover Effect', 'dnetor'),
                'type'    => Controls_Manager::SELECT,
                'default' => '',
                'options' => dnetor_get_image_effect(),
            ]
        );


        $this->add_control(
            'motion_effect',
            [
                'label' => esc_html__('Motion Effect', 'dnetor'),
                'type' => Controls_Manager::SELECT,
                'default' => '',
                'options' => dnetor_get_motion_effect(),
            ]
        );

        $this->add_control('jump_postion', [
            'label'        => esc_html__('Postion Jump', 'dnetor'),
            'type'         => Controls_Manager::SELECT,
            'options'      => [
                'top' => esc_html__('Top', 'dnetor'),
                'left' => esc_html__('Left', 'dnetor'),
            ],
            'default'      => 'top',
            'condition' => [
                'motion_effect' => 'jump',
            ],
        ]);

        $this->add_control(
            'image_transform_jump_top',
            [
                'label' => esc_html__('TranslateY', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1000,
                        'step' => 5,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-image-wrapper' => '--dnetor-image-jump-top: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'motion_effect' => 'jump',
                    'jump_postion' => 'top',
                ],
            ]
        );

        $this->add_control(
            'image_transform_jump_left',
            [
                'label' => esc_html__('TranslateX', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1000,
                        'step' => 5,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-image-wrapper' => '--dnetor-image-jump-left: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'motion_effect' => 'jump',
                    'jump_postion' => 'left',
                ],
            ]
        );

        $this->add_control(
            'motion_duration',
            [
                'label' => esc_html__('Motion Duration(ms)', 'dnetor'),
                'type' => Controls_Manager::NUMBER,
                'min' => 100,
                'max' => 10000,
                'step' => 100,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-image-wrapper' => '--dnetor-image-duration: {{VALUE}}ms;',
                ],
                'condition' => [
                    'motion_effect!' => ''
                ],
            ]
        );

        $this->add_control(
            'type_scroll',
            [
                'label'   => esc_html__('Scroll Effect', 'dnetor'),
                'type'    => Controls_Manager::SELECT,
                'default' => '',
                'options' => dnetor_get_scroll_effect(),
            ]
        );

        $this->end_controls_section();
    }

    private function section_content_style()
    {
        $this->start_controls_section(
            'section_style_content',
            [
                'label' => esc_html__('Content', 'dnetor'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'align',
            [
                'label' => esc_html__('Alignment', 'dnetor'),
                'type' => Controls_Manager::CHOOSE,
                'options' => dnetor_get_text_align(),
                'selectors' => [
                    '{{WRAPPER}}' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'width',
            [
                'label' => esc_html__('Width', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'default' => [
                    'unit' => '%',
                ],
                'tablet_default' => [
                    'unit' => '%',
                ],
                'mobile_default' => [
                    'unit' => '%',
                ],
                'size_units' => ['px', '%', 'em', 'rem', 'vw', 'custom'],
                'range' => [
                    '%' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                    'px' => [
                        'min' => 1,
                        'max' => 1000,
                    ],
                    'vw' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} img' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'space',
            [
                'label' => esc_html__('Max Width', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'default' => [
                    'unit' => '%',
                ],
                'tablet_default' => [
                    'unit' => '%',
                ],
                'mobile_default' => [
                    'unit' => '%',
                ],
                'size_units' => ['px', '%', 'em', 'rem', 'vw', 'custom'],
                'range' => [
                    '%' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                    'px' => [
                        'min' => 1,
                        'max' => 1000,
                    ],
                    'vw' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} img' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'height',
            [
                'label' => esc_html__('Height', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'em', 'rem', 'vh', 'custom'],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 500,
                    ],
                    'vh' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} img' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'image_border',
                'selector' => '{{WRAPPER}} .dnetor-image',
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'image_border_radius',
            [
                'label' => esc_html__('Border Radius', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem', 'custom'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-image' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .dnetor-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'image_box_shadow',
                'selector' => '{{WRAPPER}} .dnetor-image',
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('image', $settings);
    }
}
