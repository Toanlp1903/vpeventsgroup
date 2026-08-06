<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Icons_Manager;

/**
 * DnetorImageBox
 *
 * @package DEVNEX
 */
class TeamMember extends DnetorWidgetBase
{
    function get_name()
    {
        return 'dnetor-team-member';
    }

    function get_title()
    {
        return esc_html__('Team Member', 'dnetor');
    }

    function get_icon()
    {
        return 'dnetor-badge eicon-person';
    }

    public function get_keywords()
    {
        return ['dnetor', 'team', 'member', 'team member'];
    }

    public function get_style_depends()
    {
        return ['swiper', DEVNEX_PLUGIN_PREFIX . 'custom-swiper', DEVNEX_PLUGIN_PREFIX . 'team-member'];
    }

    public function get_script_depends()
    {
        return ['swiper',  'swiper-config', DEVNEX_PLUGIN_PREFIX . 'slider', DEVNEX_PLUGIN_PREFIX . 'team-member'];
    }

    protected function register_controls()
    {
        $this->section_content();
        $this->section_grid();
        $this->section_slider();

        $this->section_content_style();
        $this->section_image_style();
        $this->section_name_style();
        $this->section_position_style();
        $this->section_description_style();
        $this->section_social_style();
        $this->section_progress_style();
        $this->section_grid_style();
        $this->section_slide_style();
        register_style_navigation_section($this);
        register_style_pagination_section($this);
        register_style_scrollbar_section($this);
    }

    private function section_content()
    {
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__('Content', 'dnetor'),
            ]
        );

        $this->add_control(
            "layout",
            [
                'label' => esc_html__('Layout', 'dnetor'),
                'type' => Controls_Manager::SELECT,
                'default' => 'layout-01',
                'options' => [
                    'layout-01' => esc_html__('Layout 01', 'dnetor'),
                    'layout-02' => esc_html__('Layout 02', 'dnetor'),
                    'layout-03' => esc_html__('Layout 03', 'dnetor'),
                ],
            ]
        );

        $this->add_control(
            'enable_slider',
            [
                'label' => esc_html__('Enable Slider', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'default' => '',
                'return_value' => 'yes',
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'image',
            [
                'label' => esc_html__('Choose Image', 'dnetor'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $repeater->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'thumbnail',
                'default' => 'full',
                'separator' => 'none',
                'condition' => [
                    'image[url]!' => '',
                ],
            ]
        );

        $repeater->add_control('name', [
            'label' => esc_html__('Name', 'dnetor'),
            'type' => Controls_Manager::TEXT,
            'dynamic' => [
                'active' => true,
            ],
            'default' => esc_html__('Lorem ipsum', 'dnetor'),
        ]);

        $repeater->add_control('position', [
            'label' => esc_html__('Position', 'dnetor'),
            'type' => Controls_Manager::TEXT,
            'dynamic' => [
                'active' => true,
            ],
            'default' => esc_html__('Designer', 'dnetor'),
        ]);

        $repeater->add_control(
            'description',
            [
                'label' => esc_html__('Description', 'dnetor'),
                'type' => Controls_Manager::TEXTAREA,
                'dynamic' => [
                    'active' => true,
                ],
                'rows' => 10,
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
                'placeholder' => esc_html__('https://your-link.com', 'dnetor'),
            ]
        );

        $repeater->add_control(
            'show_social',
            [
                'label' => esc_html__('Show Social', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'default' => '',
            ]
        );

        $repeater->add_control(
            'toggle_icon',
            [
                'label' => esc_html__('Toggle Icon', 'dnetor'),
                'type' => Controls_Manager::ICONS,
                'fa4compatibility' => 'social',
                'label_block' => true,
                'default' => [
                    'value' => 'fas fa-share-alt',
                    'library' => 'fa-solid',
                ],
                'condition' => [
                    'show_social' => "yes"
                ]
            ]
        );

        $socialRepeater = new Repeater();

        $socialRepeater->add_control(
            'social_icon',
            [
                'label' => esc_html__('Social Icon', 'dnetor'),
                'type' => Controls_Manager::ICONS,
                'fa4compatibility' => 'social',
                'label_block' => true,
                'default' => [
                    'value' => 'fab fa-facebook',
                    'library' => 'fa-brands',
                ],
            ]
        );

        $socialRepeater->add_control(
            'social_link',
            [
                'label' => esc_html__('Social Link', 'dnetor'),
                'type' => Controls_Manager::URL,
                'dynamic' => [
                    'active' => true,
                ],
                'placeholder' => esc_html__('https://your-link.com', 'dnetor'),
            ]
        );

        $repeater->add_control(
            'social_items',
            [
                'label' => esc_html__('Social Items', 'dnetor'),
                'type' => Controls_Manager::REPEATER,
                'default' => [
                    [
                        'social_icon' => [
                            'value' => 'fab fa-facebook',
                            'library' => 'fa-brands',
                        ],
                    ],
                    [
                        'social_icon' => [
                            'value' => 'fab fa-twitter',
                            'library' => 'fa-brands',
                        ],
                    ],
                    [
                        'social_icon' => [
                            'value' => 'fab fa-linkedin',
                            'library' => 'fa-brands',
                        ],
                    ],
                ],
                'fields' => $socialRepeater->get_controls(),
                'condition' => [
                    'show_social' => "yes"
                ]
            ]
        );

        $repeater->add_control(
            'show_progress_bar',
            [
                'label' => esc_html__('Show Progress Bar', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'default' => '',
            ]
        );
        $repeater->add_control(
            'progress_bar_title',
            [
                'label' => esc_html__('Progress Bar Title', 'dnetor'),
                'type' => Controls_Manager::TEXT,
                'default' => '',
                'condition' => [
                    'show_progress_bar' => "yes"
                ]
            ]
        );

        $progressRepeater = new Repeater();

        $progressRepeater->add_control(
            'progress_item_label',
            [
                'label'       => esc_html__('Label', 'dnetor'),
                'type'        => Controls_Manager::TEXT,
                'dynamic'     => [
                    'active' => true,
                ],
                'label_block' => true,
                'placeholder' => esc_html__('WordPress', 'dnetor'),
                'default'     => esc_html__('WordPress', 'dnetor'),
            ]
        );

        $progressRepeater->add_control(
            'progress_item_value',
            [
                'label' => esc_html__('Value', 'dnetor'),
                'type'  => Controls_Manager::NUMBER,
                'min'   => 0,
                'max'   => 100,
                'step'  => 5,
                'default'  => 50,
            ]
        );

        $repeater->add_control(
            'bar_multiple',
            [
                'label'   => esc_html__('Progress Bar', 'dnetor'),
                'type'    => Controls_Manager::REPEATER,
                'default' => [
                    [
                        'progress_item_label'     => esc_html__('WordPress', 'dnetor'),
                        'progress_item_value'     => 70,
                    ],
                    [
                        'progress_item_label'     => esc_html__('Laravel', 'dnetor'),
                        'progress_item_value'     => 80,
                    ],
                    [
                        'progress_item_label'     => esc_html__('Symfony', 'dnetor'),
                        'progress_item_value'     => 90,
                    ]
                ],
                'fields'  => $progressRepeater->get_controls(),
                'title_field' => '{{{ progress_item_label }}}',
                'condition' => [
                    'show_progress_bar' => 'yes'
                ],
            ]
        );

        $this->add_control(
            'items',
            [
                'label' => esc_html__('Items', 'dnetor'),
                'type' => Controls_Manager::REPEATER,
                'default' => [
                    [
                        'image' => ['url' => Utils::get_placeholder_image_src()],
                        'name' => esc_html__('Jonh Henry', 'dnetor'),
                        'position' => esc_html__('Developers', 'dnetor'),
                    ],
                    [
                        'image' => ['url' => Utils::get_placeholder_image_src()],
                        'name' => esc_html__('Marry Queen', 'dnetor'),
                        'position' => esc_html__('Design', 'dnetor'),
                    ],
                    [
                        'image' => ['url' => Utils::get_placeholder_image_src()],
                        'name' => esc_html__('David Brian', 'dnetor'),
                        'position' => esc_html__('Developer', 'dnetor'),
                    ],
                ],

                'fields' => $repeater->get_controls(),
                'title_field' => '{{{ name }}}',
            ]
        );

        $this->end_controls_section();
    }


    private function section_grid()
    {

        register_grid_section($this, array('enable_slider!' => 'yes'));
    }

    private function section_slider()
    {
        register_slider_control_section($this, array('enable_slider' => 'yes'));
    }

    private function section_content_style()
    {
        $this->start_controls_section('section_content_style', [
            'label' => esc_html__('Content', 'dnetor'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_responsive_control(
            'content_align',
            [
                'label' => esc_html__('Text align', 'dnetor'),
                'type' => Controls_Manager::CHOOSE,
                'options' => dnetor_get_text_align(),
                'selectors' => [
                    '{{WRAPPER}} .dnetor-team-member-content' => 'text-align: {{VALUE}}',
                ],
            ]
        );

        $this->add_responsive_control(
            'content_padding',
            [
                'label' => esc_html__('padding', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-team-member-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'content_border_radius',
            [
                'label' => esc_html__('Border Radius', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-team-member-content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    "layout" => 'layout-02'
                ]
            ]
        );

        $this->add_responsive_control('content_width', [
            'label' => esc_html__('Width', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px', '%'],
            'range' => [
                '%' => [
                    'min' => 1,
                    'max' => 100,
                ],
                'px' => [
                    'min' => 1,
                    'max' => 2000,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .dnetor-team-member-content' => 'width: {{SIZE}}{{UNIT}} !important;',
            ],
            'condition' => [
                "layout" => 'layout-02',
                "layout" => 'layout-03',
            ]
        ]);

        $this->add_responsive_control('content_margin_bottom', [
            'label' => esc_html__('Margin bottom', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px'],
            'range' => [
                'px' => [
                    'min' => 0,
                    'max' => 100,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .dnetor-team-member-content' => 'bottom: {{SIZE}}{{UNIT}};',
            ],
            'condition' => [
                "layout" => 'layout-02'
            ]
        ]);

        $this->end_controls_section();
    }

    private function section_image_style()
    {
        $this->start_controls_section('section_style_image', [
            'label' => esc_html__('Image', 'dnetor'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_responsive_control('image_width', [
            'label' => esc_html__('Width', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px', '%'],
            'range' => [
                '%' => [
                    'min' => 1,
                    'max' => 100,
                ],
                'px' => [
                    'min' => 1,
                    'max' => 2000,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .image img' => 'width: {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->add_responsive_control('image_height', [
            'label' => esc_html__('Height', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px', '%'],
            'range' => [
                '%' => [
                    'min' => 1,
                    'max' => 100,
                ],
                'px' => [
                    'min' => 1,
                    'max' => 2000,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .image img' => 'height: {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->add_control(
            'hover_effect',
            [
                'label' => esc_html__('Hover Effect', 'dnetor'),
                'type' => Controls_Manager::SELECT,
                'default' => '',
                'options' => dnetor_get_image_effect(),
            ]
        );

        $this->add_responsive_control(
            'image_margin',
            [
                'label' => esc_html__('Margin', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-image' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'border_radius_image',
            [
                'label' => esc_html__('Border Radius', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-image' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .dnetor-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function section_name_style()
    {
        $this->start_controls_section(
            'section_style_name',
            [
                'label' => esc_html__('Name', 'dnetor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->start_controls_tabs('name_colors');

        $this->start_controls_tab('name_tab_normal', [
            'label' => esc_html__('Normal', 'dnetor'),
        ]);

        $this->add_control(
            'name_color',
            [
                'label' => esc_html__('Text Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-team-member-name' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('name_tab_hover', [
            'label' => esc_html__('Hover', 'dnetor'),
        ]);
        $this->add_control(
            'name_color_hover',
            [
                'label' => esc_html__('Text Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-team-member-name:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'name_typography',
                'selector' => '{{WRAPPER}} .dnetor-team-member-name',
            ]
        );

        $this->add_responsive_control(
            'name_margin_spacing',
            [
                'label' => esc_html__('Spacing', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1000,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-team-member-name' => 'margin-bottom: {{SIZE}}{{UNIT}}; margin-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );


        $this->end_controls_section();
    }

    private function section_position_style()
    {
        $this->start_controls_section('section_style_position', [
            'label' => esc_html__('Position', 'dnetor'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);


        $this->add_control(
            'postion_color',
            [
                'label' => esc_html__('Text Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-team-member-pos' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'postion_typography',
                'selector' => '{{WRAPPER}} .dnetor-team-member-pos',
            ]
        );

        $this->add_responsive_control(
            'postion_margin_spacing',
            [
                'label' => esc_html__('Spacing', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1000,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-team-member-pos' => 'margin-bottom: {{SIZE}}{{UNIT}};margin-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );


        $this->end_controls_section();
    }

    private function section_description_style()
    {
        $this->start_controls_section('section_style_description', [
            'label' => esc_html__('Description', 'dnetor'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control(
            'description_color',
            [
                'label' => esc_html__('Text Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-team-member-des' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'description_typography',
                'selector' => '{{WRAPPER}} .dnetor-team-member-des',
            ]
        );

        $this->add_responsive_control(
            'description_margin_spacing',
            [
                'label' => esc_html__('Spacing', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1000,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-team-member-des' => 'margin-bottom: {{SIZE}}{{UNIT}};margin-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function section_social_style()
    {
        $this->start_controls_section('section_style_social', [
            'label' => esc_html__('Social', 'dnetor'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);


        $this->start_controls_tabs('team_member_social_tabs');

        $this->start_controls_tab(
            'normal',
            [
                'label' => esc_html__('Normal', 'dnetor'),
            ]
        );

        $this->add_control(
            'team_member_social_color',
            [
                'label' => esc_html__('Text Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-team-member-icon' => 'color: {{VALUE}};fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'team_member_social_bg_color',
            [
                'label' => esc_html__('Background Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-team-member-icon' => 'background-color: {{VALUE}};',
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

        $this->add_control(
            'team_member_social_color_hover',
            [
                'label' => esc_html__('Text Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}}  .dnetor-team-member-icon:hover' => 'color: {{VALUE}};fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'team_member_social_bg_color_hover',
            [
                'label' => esc_html__('Background Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-team-member-icon:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'social_radius',
            [
                'label' => esc_html__('Border Radius', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'separator' => 'before',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-team-member-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'view!' => 'default',
                ],
            ]
        );

        $this->add_responsive_control(
            'social_font_size',
            [
                'label' => esc_html__('Font Size', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-team-member-icon i' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .dnetor-team-member-icon svg' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'social_margin_layout_1',
            [
                'label' => esc_html__('Spacing', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-team-member-icon + .dnetor-team-member-icon' => 'margin-bottom: {{SIZE}}{{UNIT}} !important;',
                    '{{WRAPPER}} .dnetor-team-member-toggle-icon' => 'margin-bottom: {{SIZE}}{{UNIT}} !important;',
                ],
                'conditions' => [
                    'terms' => [
                        [
                            'name' => 'layout',
                            'operator' => 'in',
                            'value' => [
                                'layout-02',
                                'layout-03'
                            ]
                        ],
                    ]
                ]
            ]
        );

        $this->add_responsive_control(
            'social_margin_layout_2',
            [
                'label' => esc_html__('Spacing', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-team-member-icon + .dnetor-team-member-icon' => 'margin-left: {{SIZE}}{{UNIT}};',
                ],
                'conditions' => [
                    'terms' => [
                        [
                            'name' => 'layout',
                            'operator' => 'in',
                            'value' => [
                                'layout-1',
                            ]
                        ],
                    ]
                ]
            ]
        );

        $this->add_responsive_control(
            'social_padding',
            [
                'label' => esc_html__('Padding', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-team-member-icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function section_progress_style()
    {
        $this->start_controls_section(
            'section_style_progress',
            [
                'label' => esc_html__('Progress', 'dnetor'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'layout' => 'layout-03'
                ]
            ]
        );
        $this->start_controls_tabs('progress_text');

        $this->start_controls_tab('progress_title_tab', [
            'label' => esc_html__('Title', 'dnetor'),
        ]);

        $this->add_control(
            'progress_title',
            [
                'label' => esc_html__('Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .progress-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => 'Typography',
                'name' => 'progress_title_typography',
                'selector' => '{{WRAPPER}} .progress-title',
            ]
        );

        $this->add_responsive_control(
            'progress_title_margin',
            [
                'label' => esc_html__('Margin', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .progress-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('progress_label_tab', [
            'label' => esc_html__('Label', 'dnetor'),
        ]);

        $this->add_control(
            'progress_label_color',
            [
                'label' => esc_html__('Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-progress-header' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => 'Typography',
                'name' => 'progress_label_typography',
                'selector' => '{{WRAPPER}} .dnetor-progress-header',
            ]
        );

        $this->add_responsive_control(
            'progress_label_margin',
            [
                'label' => esc_html__('Margin', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-progress-header' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_tab();
        $this->end_controls_tabs();

        $this->add_control(
            'progress_height',
            [
                'label'     => esc_html__('Height', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 2000,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .progress' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'progress_background_color',
            [
                'label'     => esc_html__('Background Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .progress' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'progress_fill_background_color',
            [
                'label'     => esc_html__('Fill Background Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .progress-bar' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function section_grid_style()
    {
        register_grid_style_section($this, array('enable_slider!' => 'yes'));
    }

    private function section_slide_style()
    {
        register_style_slide_section($this, array('enable_slider' => 'yes'));
    }

    public function dnetor_get_social_html($social_list)
    {
        $social_list = explode("\n", str_replace("\r", "", $social_list));
        ob_start();
?>
        <div class="dnetor-team-member-social">
            <?php foreach ($social_list as $social) :
                $item = explode('|', $social);
                if (empty($item) || count($item) < 2) {
                    continue;
                }
                $icon = $item[0];
                $url = $item[1];
            ?>
                <span class="dnetor-team-member-icon">
                    <a class="dnetor-icon elementor-icon " href="<?php echo esc_url($url) ?>"><i class="<?php echo esc_attr($icon) ?>"></i></a>
                </span>
            <?php endforeach; ?>
        </div>
<?php
        return ob_get_clean();
    }

    public function dnetor_get_icon($icon, $attributes = [])
    {
        ob_start();
        Icons_Manager::render_icon($icon, $attributes);
        $html = ob_get_clean();
        return $html;
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('team-member', $settings);
    }
}
