<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Repeater;

class SocialIcon extends DnetorWidgetBase
{
    public function get_name()
    {
        return 'dnetor-social-icon';
    }

    public function get_title()
    {
        return esc_html__('Social Icon', 'dnetor');
    }

    public function get_icon()
    {
        return 'dnetor-badge eicon-social-icons';
    }

    public function get_style_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'social-icon'];
    }

    protected function register_controls()
    {
        $this->section_content();
        $this->section_icon();
    }

    private function section_content()
    {
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__('Social Icon', 'dnetor')
            ]
        );

        $this->add_responsive_control(
            'align',
            [
                'label' => esc_html__('Alignment', 'dnetor'),
                'type' => Controls_Manager::CHOOSE,
                'options' => dnetor_get_text_align(),
                'prefix_class' => 'elementor%s-align-',
            ]
        );

        $this->add_control(
            'shape',
            [
                'label' => esc_html__('Shape', 'dnetor'),
                'type' => Controls_Manager::SELECT,
                'default' => 'square',
                'options' => [
                    'classic' => esc_html__('Classic', 'dnetor'),
                    'text' => esc_html__('Text', 'dnetor'),
                    'square' => esc_html__('Background', 'dnetor'),
                ],
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'social_icon',
            [
                'label' => esc_html__('Icon', 'dnetor'),
                'type' => Controls_Manager::ICONS,
                'fa4compatibility' => 'social',
                'label_block' => true,
                'default' => [
                    'value' => 'fab fa-wordpress',
                    'library' => 'fa-brands',
                ],
            ]
        );

        $repeater->add_control(
            'link',
            [
                'label' => esc_html__('Link', 'dnetor'),
                'type' => Controls_Manager::URL,
                'label_block' => true,
                'default' => [
                    'is_external' => 'true',
                ],
                'dynamic' => [
                    'active' => true,
                ],
                'placeholder' => esc_html__('your-link', 'dnetor'),
            ]
        );

        $repeater->add_control('title', [
            'label'       => esc_html__('Custom Text', 'dnetor'),
            'placeholder' => esc_html__('Title Social', 'dnetor'),
            'default'     => '',
            'type'        => Controls_Manager::TEXT,
            'dynamic'     => [
                'active' => true,
            ],
            'label_block' => true,
        ]);

        $repeater->add_control(
            'custom_color',
            [
                'label' => esc_html__('Custom Color', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Show', 'dnetor'),
                'label_off' => esc_html__('Hide', 'dnetor'),
                'return_value' => 'yes',
                'default' => '',
                'description' => esc_html__('Please enable if you want to customize color', 'dnetor'),
            ]
        );

        $repeater->start_controls_tabs(
            'item_color_tabs',
            [
                'separator' => 'before',
                'condition' => [
                    'custom_color' => 'yes'
                ],
            ]
        );

        $repeater->start_controls_tab(
            'item_color_tab',
            [
                'label' => esc_html__('Normal', 'dnetor'),
            ]
        );

        $repeater->add_control(
            'item_color',
            [
                'label' => esc_html__('Text Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}}' => 'color: {{VALUE}};',
                    '{{WRAPPER}} {{CURRENT_ITEM}} svg' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $repeater->add_control(
            'item_background_color',
            [
                'label' => esc_html__('Background Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}}' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $repeater->end_controls_tab();

        $repeater->start_controls_tab(
            'item_color_hover_tab',
            [
                'label' => esc_html__('Hover', 'dnetor'),
            ]
        );

        $repeater->add_control(
            'item_color_hover',
            [
                'label' => esc_html__('Text Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}}:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} {{CURRENT_ITEM}}:hover svg' => 'fill: {{VALUE}};',
                ],
            ]
        );
        $repeater->add_control(
            'item_background_hover_color',
            [
                'label' => esc_html__('Background Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}}:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $repeater->end_controls_tab();

        $repeater->end_controls_tabs();

        $this->add_control(
            'icon_list',
            [
                'label' => esc_html__('Social Icons', 'dnetor'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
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
                'title_field' => '<# var migrated = "undefined" !== typeof __fa4_migrated, social = ( "undefined" === typeof social ) ? false : social; #>{{{ elementor.helpers.getSocialNetworkNameFromIcon( social_icon, title, true )}}}',
            ]
        );

        $this->end_controls_section();
    }

    private function section_icon()
    {
        $this->start_controls_section(
            'section_icon',
            [
                'label' => esc_html__('Icon', 'dnetor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'icon_size',
            [
                'label' => esc_html__('Size', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-social-icons li' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_width',
            [
                'label' => esc_html__('Width', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-social-icons li' => 'width: {{SIZE}}{{UNIT}};height: {{SIZE}}{{UNIT}};',
                ],
                'size_units' => ['px', 'em'],
                'range' => [
                    'px' => [
                        'min' => 5,
                        'max' => 200,
                    ],
                    'em' => [
                        'min' => 0,
                        'max' => 5,
                    ],
                ],
                'conditions' => [
                    'terms' => [
                        [
                            'name' => 'shape',
                            'operator' => 'in',
                            'value' => [
                                'square',
                            ]
                        ]
                    ]
                ]
            ]
        );

        $this->add_responsive_control(
            'icon_spacing',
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
                    '{{WRAPPER}} .dnetor-social-icons li + li' => 'margin-left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'text_spacing',
            [
                'label' => esc_html__('Spacing Text', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-text-social' => 'padding-left: {{SIZE}}{{UNIT}};',
                ],
                'condition' => ['shape' => 'text']
            ]
        );

        $this->add_control(
            'border_radius',
            [
                'label' => esc_html__('Border Radius', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-social-icons li' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'conditions' => [
                    'terms' => [
                        [
                            'name' => 'shape',
                            'operator' => 'in',
                            'value' => [
                                'square',
                            ]
                        ]
                    ]
                ]
            ]
        );

        $this->start_controls_tabs(
            'tabs_icon_social',
            [
                'separator' => 'before',
            ]
        );

        $this->start_controls_tab(
            'tab_icon_social_normal',
            [
                'label' => esc_html__('Normal', 'dnetor'),
            ]
        );
        $this->add_control(
            'style_color',
            [
                'label' => esc_html__('Text Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-social-icons li' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .dnetor-social-icons svg' => 'fill: {{VALUE}};',
                ],
            ]
        );


        $this->add_control(
            'style_bg_color',
            [
                'label' => esc_html__('BackGround Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-social-icons li' => 'background-color: {{VALUE}};',
                ],
                'conditions' => [
                    'terms' => [
                        [
                            'name' => 'shape',
                            'operator' => 'in',
                            'value' => [
                                'square',
                            ],
                        ],
                    ]
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'image_border',
                'selector' => '{{WRAPPER}} .dnetor-social-icons li',
                'conditions' => [
                    'terms' => [
                        [
                            'name' => 'shape',
                            'operator' => 'in',
                            'value' => [
                                'square',
                            ]
                        ],
                    ]
                ]
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tabs_icon_social_hover',
            [
                'label' => esc_html__('Hover', 'dnetor'),
            ]
        );

        $this->add_control(
            'style_color_hover',
            [
                'label' => esc_html__('Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-social-icons li:hover .dnetor-icon' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .dnetor-social-icons li:hover svg' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'style_bg_color_hover',
            [
                'label' => esc_html__('BackGround Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-social-icons li:hover' => 'background-color: {{VALUE}};',
                ],
                'conditions' => [
                    'terms' => [
                        [
                            'name' => 'shape',
                            'operator' => 'in',
                            'value' => [
                                'square',
                            ],
                        ],
                    ]
                ]
            ]
        );

        $this->add_control(
            'border_hover',
            [
                'label' => esc_html__('Border Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-social-icons li:hover' => 'border-color: {{VALUE}};',
                ],
                'conditions' => [
                    'terms' => [
                        [
                            'name' => 'shape',
                            'operator' => 'in',
                            'value' => [
                                'square',
                            ]
                        ]
                    ]
                ]
            ]
        );

        $this->add_control(
            'filter',
            [
                'label' => esc_html__('Filter', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0.8,
                        'max' => 1.5,
                        'step' => 0.1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-social-icons li:hover' => '-webkit-filter:brightness({{SIZE}});filter: brightness({{SIZE}});'
                ]
            ]
        );

        $this->add_control(
            'hover_animation',
            [
                'label' => esc_html__('Hover Animation', 'dnetor'),
                'type' => Controls_Manager::HOVER_ANIMATION,
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_section();
    }

    public function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('social-icon', $settings);
    }
}
