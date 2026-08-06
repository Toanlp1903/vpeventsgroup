<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use Dnetor\Controls\Groups\TextGradient;
use Elementor\Group_Control_Background;

class AdvancedSlider extends DnetorWidgetBase
{
    public function get_name()
    {
        return 'dnetor-advanced-slider';
    }

    public function get_title()
    {
        return esc_html__('Advanced Slider', 'dnetor');
    }

    public function get_icon()
    {
        return 'dnetor-badge eicon-slider-push';
    }

    public function get_keywords()
    {
        return array('slider', 'dnetor', 'advanced', 'dnetor slider');
    }

    public function get_style_depends()
    {
        return ['swiper', DEVNEX_PLUGIN_PREFIX . 'custom-swiper', DEVNEX_PLUGIN_PREFIX . 'advanced-slider'];
    }

    public function get_script_depends()
    {
        return ['swiper',  'swiper-config', DEVNEX_PLUGIN_PREFIX . 'slider'];
    }

    protected function register_controls()
    {
        $this->section_content_slider();
        $this->section_slider_options();
        $this->section_button();

        $this->section_wrap_style();
        $this->section_title_style();
        $this->section_description_style();
        register_style_slide_section($this);
        register_style_navigation_section($this);
        register_style_pagination_section($this);
        register_style_scrollbar_section($this);
    }

    private function section_button()
    {
        register_button_content($this, array('enable_button' => 'yes'));
        $this->remove_control('button_link');
        $this->remove_control('button_text');
        register_button_style($this, array('enable_button' => 'yes'));
        register_button_icon_style($this, array('enable_button' => 'yes'));
    }

    private function section_content_slider()
    {
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__('Items', 'dnetor')
            ]
        );

        $repeater = new Repeater();

        $repeater->start_controls_tabs('tabs');

        $repeater->start_controls_tab('content_tab', [
            'label' => esc_html__('Content', 'dnetor'),
        ]);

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
                'default'     => esc_html__('Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis, pulvinar dapibus leo.', 'dnetor'),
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
                'label' => esc_html__('Button Link', 'dnetor'),
                'type' => Controls_Manager::URL,
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        $repeater->end_controls_tab();
        $repeater->start_controls_tab('background_tab', [
            'label' => esc_html__('Background', 'dnetor'),
        ]);

        $repeater->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'slider_background',
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} {{CURRENT_ITEM}} .slide-bg',
                'fields_options' => [
                    'background' => [
                        'default' => 'classic',
                    ],
                    'image' => [
                        'default' => [
                            'url' => DEVNEX_URI . 'assets/images/image-default.jpg',
                        ],
                        'dynamic' => [],
                    ],
                ],
            ]
        );

        $repeater->end_controls_tab();

        $repeater_default = [
            [
                'image' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'title_text'       => esc_html__('Title Advanced Slider 01', 'dnetor'),
            ],
            [
                'image' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'title_text'       => esc_html__('Title Advanced Slider 02', 'dnetor'),
            ],
            [
                'image' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'title_text'       => esc_html__('Title Advanced Slider 03', 'dnetor'),
            ],
        ];

        $this->add_control(
            'slide_content',
            [
                'label' => esc_html__('Slide Items', 'dnetor'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => $repeater_default,
                'title_field' => '{{ title_text }}',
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

    private function section_slider_options()
    {
        $options = [
            'slider_per_view' => 1,
        ];
        register_slider_control_section($this, '', $options);
    }

    private function section_wrap_style()
    {
        $this->start_controls_section(
            'section_wrap_style',
            [
                'label' => esc_html__('Wrapper', 'dnetor'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->start_controls_tabs('tabs');

        $this->start_controls_tab('wrap_tab', [
            'label' => esc_html__('Wrapper', 'dnetor'),
        ]);

        $this->add_responsive_control(
            'vertical_algin',
            [
                'label' => esc_html__('Vertical Algin', 'dnetor'),
                'type' => Controls_Manager::CHOOSE,
                'options' => dnetor_get_vertical(),
                'selectors' => [
                    '{{WRAPPER}} .content-wrap' => 'align-items: {{VALUE}};',
                ],
                'default' => 'center',
            ]
        );

        $this->add_responsive_control(
            'horizontal_alignment',
            [
                'label'     => esc_html__('Horizontal Algin', 'dnetor'),
                'type'      => Controls_Manager::CHOOSE,
                'default'   => 'left',
                'options'   => dnetor_get_alignment(),
                'selectors' => [
                    '{{WRAPPER}} .content-wrap'  => 'justify-content: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'content_height',
            [
                'label' => esc_html__('Height', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['%', 'px', 'em', 'vh'],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 1200,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-advanced-slider' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('content_tab', [
            'label' => esc_html__('Content', 'dnetor'),
        ]);
        $this->add_responsive_control(
            'text_algin',
            [
                'label' => esc_html__('Text Align', 'dnetor'),
                'type' => Controls_Manager::CHOOSE,
                'options' => dnetor_get_text_align(),
                'selectors' => [
                    '{{WRAPPER}} .content-wrap' => 'text-align: {{VALUE}}',
                ],
            ]
        );

        $this->add_responsive_control(
            'content_width',
            [
                'label' => esc_html__('Content Width', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['%', 'px', 'em'],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 1200,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .slider-content' => 'width: {{SIZE}}{{UNIT}} !important;',
                ],
            ]
        );

        $this->add_responsive_control(
            'content_padding',
            [
                'label' => esc_html__('Padding', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .content-wrap' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_tab();
        $this->end_controls_tabs();
        $this->end_controls_section();
    }

    private function section_title_style()
    {
        $this->start_controls_section(
            'section_title_tyle',
            [
                'label' => esc_html__('Title', 'dnetor'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => esc_html__('Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .slider-title' => 'color: {{VALUE}};',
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
                    '{{WRAPPER}} .slider-title:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'selector' => '{{WRAPPER}} .slider-title, {{WRAPPER}} .slider-title a',
            ]
        );


        $this->add_control(
            'heading_mark_description',
            [
                'label' => esc_html__('Highlight Word', 'dnetor'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->start_controls_tabs('heading_mark_style_tabs');

        $this->start_controls_tab('heading_mark_style_normal_tab', [
            'label' => esc_html__('Normal', 'dnetor'),
        ]);

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'heading_mark_typography',
                'selector' => '{{WRAPPER}} .slider-title mark',
            ]
        );

        $this->add_group_control(TextGradient::get_type(), [
            'name' => 'heading_mark_text_color',
            'selector' => '{{WRAPPER}} .slider-title mark',
        ]);

        $this->end_controls_tab();

        $this->start_controls_tab('heading_mark_style_hover_tab', [
            'label' => esc_html__('Hover', 'dnetor'),
        ]);

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'heading_mark_typography_hover',
                'selector' => '{{WRAPPER}} .slider-title mark:hover',
            ]
        );

        $this->add_group_control(TextGradient::get_type(), [
            'name' => 'heading_mark_text_color_hover',
            'selector' => '{{WRAPPER}} .slider-title mark:hover',
        ]);

        $this->end_controls_tab();
        $this->end_controls_tabs();

        $this->end_controls_section();
    }

    public function section_description_style()
    {
        $this->start_controls_section(
            'section_description_style',
            [
                'label' => esc_html__('Description', 'dnetor'),
                'tab'   => Controls_Manager::TAB_STYLE,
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
                    '{{WRAPPER}} .slider-description' => 'margin-top: {{SIZE}}{{UNIT}};',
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
                    '{{WRAPPER}} .slider-description' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'description_typography',
                'selector' => '{{WRAPPER}} .slider-description',
            ]
        );

        $this->end_controls_section();
    }

    public function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('advanced-slider', $settings);
    }
}
