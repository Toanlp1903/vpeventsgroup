<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Css_Filter;
use Elementor\Group_Control_Image_Size;
use Elementor\Utils;
use Elementor\Repeater;

/**
 * DnetorImageBox
 *
 * @package DEVNEX
 */
class ImageBox extends DnetorWidgetBase
{
    function get_name()
    {
        return 'dnetor-image-box';
    }

    function get_title()
    {
        return esc_html__('Image Box', 'dnetor');
    }

    function get_icon()
    {
        return 'dnetor-badge eicon-image-box';
    }

    public function get_keywords()
    {
        return ['dnetor', 'image-box', 'image'];
    }

    public function get_style_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'image-box'];
    }

    protected function register_controls()
    {
        $this->section_content();
        $this->section_button();
        $this->section_items();
        $this->section_grid();

        $this->section_image_style();
        $this->section_content_style();
        $this->section_grid_style();
    }

    private function section_content()
    {
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__('Content', 'dnetor'),
            ]
        );

        $this->add_responsive_control(
            'position',
            [
                'label' => esc_html__('Position', 'dnetor'),
                'type' => Controls_Manager::CHOOSE,
                'default' => 'top',
                'mobile_default' => 'top',
                'options' => [
                    'left' => [
                        'title' => esc_html__('Left', 'dnetor'),
                        'icon' => 'eicon-h-align-left',
                    ],
                    'top' => [
                        'title' => esc_html__('Top', 'dnetor'),
                        'icon' => 'eicon-v-align-top',
                    ],
                    'right' => [
                        'title' => esc_html__('Right', 'dnetor'),
                        'icon' => 'eicon-h-align-right',
                    ],
                ],
                'prefix_class' => 'elementor%s-position-',
            ]
        );

        $this->add_control(
            'vertical_alignment',
            [
                'label' => esc_html__('Vertical', 'dnetor'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'flex-start' => [
                        'title' => esc_html__('Top', 'dnetor'),
                        'icon' => 'eicon-v-align-top',
                    ],
                    'center' => [
                        'title' => esc_html__('Middle', 'dnetor'),
                        'icon' => 'eicon-v-align-middle',
                    ],
                    'flex-end' => [
                        'title' => esc_html__('Bottom', 'dnetor'),
                        'icon' => 'eicon-v-align-bottom',
                    ],
                ],
                'default' => 'top',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-image-box-wrapper' => 'align-items: {{VALUE}};',
                ],
                'condition' => [
                    'position!' => 'top',
                ],
            ]
        );

        $this->add_responsive_control(
            'text_align',
            [
                'label' => esc_html__('Alignment', 'dnetor'),
                'type' => Controls_Manager::CHOOSE,
                'options' => dnetor_get_text_align(),
                'selectors' => [
                    '{{WRAPPER}} .dnetor-image-box' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'des_position',
            [
                'label'   => esc_html__('Description', 'dnetor'),
                'type'    => Controls_Manager::SELECT,
                'default' => '',
                'options' => [
                    '' => esc_html__('Default', 'dnetor'),
                    'full'  => esc_html__('Full', 'dnetor'),
                ],
            ]
        );

        $this->add_control(
            'hover_box',
            [
                'label' => esc_html__('Hover Box', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'dnetor'),
                'label_off' => esc_html__('No', 'dnetor'),
                'return_value' => 'yes',
                'default' => '',
            ]
        );

        $this->add_control(
            'enable_button',
            [
                'label' => esc_html__('Enable Button', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'dnetor'),
                'label_off' => esc_html__('No', 'dnetor'),
                'return_value' => 'yes',
                'default' => '',
            ]
        );

        $this->end_controls_section();
    }

    private function section_items()
    {
        $this->start_controls_section(
            'section_items',
            [
                'label' => esc_html__('Items', 'dnetor'),
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'image',
            [
                'label'     => esc_html__('Choose Image', 'dnetor'),
                'type'      => Controls_Manager::MEDIA,
                'dynamic'   => [
                    'active' => true,
                ],
                'default'   => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $repeater->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'thumbnail',
                'default' => 'full',
            ]
        );

        $repeater->add_control(
            'title_text',
            [
                'label' => esc_html__('Title', 'dnetor'),
                'type' => Controls_Manager::TEXT,
                'dynamic' => [
                    'active' => true,
                ],
                'placeholder' => esc_html__('Enter your title', 'dnetor'),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'description_text',
            [
                'label' => esc_html__('Description', 'dnetor'),
                'type' => Controls_Manager::TEXTAREA,
                'dynamic' => [
                    'active' => true,
                ],
                'placeholder' => esc_html__('Enter your description', 'dnetor'),
                'rows' => 7,
            ]
        );

        $repeater->add_control(
            'button_text',
            [
                'label' => esc_html__('Button Text', 'dnetor'),
                'type' => Controls_Manager::TEXT,
                'dynamic' => [
                    'active' => true,
                ],
                'label_block' => true,
                'default' => esc_html__('Click here', 'dnetor'),
            ]
        );

        $repeater->add_control(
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
            'items',
            [
                'label'   => esc_html__('Items', 'dnetor'),
                'type'    => Controls_Manager::REPEATER,
                'default' => [
                    [
                        'image'    => ['url' => Utils::get_placeholder_image_src()],
                        'title_text'       => esc_html__('Title Image Box 01', 'dnetor'),
                        'description_text' => esc_html__('Lorem ipsum dolor sit amet, consectetur adipiscing elit.', 'dnetor'),
                    ],
                    [
                        'image'    => ['url' => Utils::get_placeholder_image_src()],
                        'title_text'       => esc_html__('Title Image Box 02', 'dnetor'),
                        'description_text' => esc_html__('Lorem ipsum dolor sit amet, consectetur adipiscing elit.', 'dnetor'),
                    ],
                    [
                        'image'    => ['url' => Utils::get_placeholder_image_src()],
                        'title_text'       => esc_html__('Title Image Box 03', 'dnetor'),
                        'description_text' => esc_html__('Lorem ipsum dolor sit amet, consectetur adipiscing elit.', 'dnetor'),
                    ],
                ],

                'fields'      => $repeater->get_controls(),
                'title_field' => '{{{ title_text }}}',
            ]
        );

        $this->add_control(
            'title_tag',
            [
                'label' => esc_html__('Title HTML Tag', 'dnetor'),
                'type' => Controls_Manager::SELECT,
                'options' => dnetor_get_heading_tags(),
                'default' => 'h2',
            ]
        );

        $this->end_controls_section();
    }

    private function section_grid()
    {
        register_grid_spacing_section($this);
    }

    private function section_button()
    {
        register_button_content($this, array('enable_button' => 'yes'));
        $this->remove_control('button_link');
        $this->remove_control('button_text');
        register_button_style($this, array('enable_button' => 'yes'));
        register_button_icon_style($this, array('enable_button' => 'yes'));
    }

    private function section_image_style()
    {
        $this->start_controls_section(
            'section_image_style',
            [
                'label' => esc_html__('Image', 'dnetor'),
                'tab'   => Controls_Manager::TAB_STYLE,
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

        $this->start_controls_tabs('image_effects');

        $this->start_controls_tab(
            'normal',
            [
                'label' => esc_html__('Normal', 'dnetor'),
            ]
        );

        $this->add_group_control(
            Group_Control_Css_Filter::get_type(),
            [
                'name'     => 'css_filters',
                'selector' => '{{WRAPPER}} .dnetor-image img',
            ]
        );

        $this->add_control(
            'image_opacity',
            [
                'label'     => esc_html__('Opacity', 'dnetor'),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'max'  => 1,
                        'min'  => 0.10,
                        'step' => 0.01,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-image img' => 'opacity: {{SIZE}};',
                ],
            ]
        );

        $this->add_control(
            'background_hover_transition_opacity',
            [
                'label'     => esc_html__('Transition Duration', 'dnetor'),
                'type'      => Controls_Manager::SLIDER,
                'default'   => [
                    'size' => 0.3,
                ],
                'range'     => [
                    'px' => [
                        'max'  => 3,
                        'step' => 0.1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-image img' => 'transition-duration: {{SIZE}}s',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'hover',
            [
                'label' => esc_html__('Hover', 'dnetor'),
            ]
        );

        $this->add_group_control(
            Group_Control_Css_Filter::get_type(),
            [
                'name'     => 'css_filters_hover',
                'selector' => '{{WRAPPER}} .dnetor-image-box-wrapper:hover .dnetor-image img',
            ]
        );

        $this->add_control(
            'image_opacity_hover',
            [
                'label'     => esc_html__('Opacity', 'dnetor'),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'max'  => 1,
                        'min'  => 0.10,
                        'step' => 0.01,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-image-box-wrapper:hover .dnetor-image img' => 'opacity: {{SIZE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'image_spacing',
            [
                'label' => esc_html__('Spacing', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-image' => '--dnetor-image-box-spacing: {{SIZE}}{{UNIT}};'
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'image_width',
            [
                'label'      => esc_html__('Width', 'dnetor'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range'      => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 1000,
                        'step' => 1,
                    ],
                    '%'  => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-image' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'dnetor'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-image' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .dnetor-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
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

        $this->add_control(
            'heading_title',
            [
                'label' => esc_html__('Title', 'dnetor'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => esc_html__('Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-image-box-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'title_color_hover',
            [
                'label' => esc_html__('Color Hover', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-image-box-title:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .dnetor-image-box-title a:hover' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'hover_box' => '',
                ],
            ]
        );

        $this->add_control(
            'box_title_color_hover',
            [
                'label' => esc_html__('Color Hover', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-image-box-item:hover .dnetor-image-box-title' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .dnetor-image-box-item:hover .dnetor-image-box-title a' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'hover_box' => 'yes',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'selector' => '{{WRAPPER}} .dnetor-image-box-title, {{WRAPPER}} .dnetor-image-box-title a',
            ]
        );

        $this->add_control(
            'heading_description',
            [
                'label' => esc_html__('Description', 'dnetor'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'description_spacing',
            [
                'label' => esc_html__('Spacing', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-image-box-description' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'description_color',
            [
                'label' => esc_html__('Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-image-box-description' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'box_description_color_hover',
            [
                'label' => esc_html__('Color Hover', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-image-box-item:hover .dnetor-image-box-description' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'hover_box' => 'yes',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'description_typography',
                'selector' => '{{WRAPPER}} .dnetor-image-box-description',
            ]
        );

        $this->end_controls_section();
    }

    private function section_grid_style()
    {
        register_grid_style_section($this);
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('image-box', $settings);
    }

    protected function content_template()
    {
        $this->get_view_template('image-box');
    }
}
