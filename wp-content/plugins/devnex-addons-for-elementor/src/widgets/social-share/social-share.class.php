<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Repeater;


class SocialShare extends DnetorWidgetBase
{

    public function get_name()
    {
        return 'dnetor-social-share';
    }

    public function get_title()
    {
        return esc_html__('Social Share', 'dnetor');
    }

    public function get_icon()
    {
        return 'dnetor-badge eicon-share';
    }

    public function get_style_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'social-share'];
    }
    public function get_script_depends()
    {
        return ['goodshare'];
    }

    protected function register_controls()
    {
        $this->section_content();
        $this->register_section_icon();
    }

    private function section_content()
    {

        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__('Content', 'dnetor')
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
                'label'   => esc_html__('Shape', 'dnetor'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'square',
                'options' => [
                    'classic'         => esc_html__('Classic', 'dnetor'),
                    'text'            => esc_html__('Text', 'dnetor'),
                    'square'          => esc_html__('Background', 'dnetor'),
                ],
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'media',
            [
                'label'   => esc_html__('Social Media', 'dnetor'),
                'type'    => Controls_Manager::SELECT,
                'options' => [
                    'facebook'      => esc_html__('Facebook', 'dnetor'),
                    'twitter'       => esc_html__('Twitter', 'dnetor'),
                    'pinterest'     => esc_html__('Pinterest', 'dnetor'),
                    'linkedin'      => esc_html__('Linkedin', 'dnetor'),
                    'tumblr'        => esc_html__('tumblr', 'dnetor'),
                    'vkontakte'     => esc_html__('Vkontakte', 'dnetor'),
                    'odnoklassniki' => esc_html__('Odnoklassniki', 'dnetor'),
                    'moimir'        => esc_html__('Moimir', 'dnetor'),
                    'livejournal'   => esc_html__('Live journal', 'dnetor'),
                    'blogger'       => esc_html__('Blogger', 'dnetor'),
                    'digg'          => esc_html__('Digg', 'dnetor'),
                    'evernote'      => esc_html__('Evernote', 'dnetor'),
                    'reddit'        => esc_html__('Reddit', 'dnetor'),
                    'delicious'     => esc_html__('Delicious', 'dnetor'),
                    'stumbleupon'   => esc_html__('Stumbleupon', 'dnetor'),
                    'pocket'        => esc_html__('Pocket', 'dnetor'),
                    'surfingbird'   => esc_html__('Surfingbird', 'dnetor'),
                    'liveinternet'  => esc_html__('Liveinternet', 'dnetor'),
                    'buffer'        => esc_html__('Buffer', 'dnetor'),
                    'instapaper'    => esc_html__('Instapaper', 'dnetor'),
                    'xing'          => esc_html__('Xing', 'dnetor'),
                    'wordpress'     => esc_html__('WordPress', 'dnetor'),
                    'baidu'         => esc_html__('Baidu', 'dnetor'),
                    'renren'        => esc_html__('Renren', 'dnetor'),
                    'weibo'         => esc_html__('Weibo', 'dnetor'),
                    'skype'         => esc_html__('Skype', 'dnetor'),
                    'telegram'      => esc_html__('Telegram', 'dnetor'),
                    'viber'         => esc_html__('Viber', 'dnetor'),
                    'whatsapp'      => esc_html__('Whatsapp', 'dnetor'),
                    'line'          => esc_html__('Line', 'dnetor'),
                ],
            ]
        );

        $repeater->add_control(
            'title',
            [
                'label'   => esc_html__('Label', 'dnetor'),
                'type'    => Controls_Manager::TEXT,
                'default' => esc_html__('facebook', 'dnetor'),
            ]
        );

        $repeater->add_control(
            'social_icon',
            [
                'label'            => esc_html__('Icon', 'dnetor'),
                'type'             => Controls_Manager::ICONS,
                'fa4compatibility' => 'social',
                'label_block'      => true,
            ]
        );

        $repeater->add_control(
            'switcher',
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
                    'switcher' => 'yes'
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
                    '{{WRAPPER}} {{CURRENT_ITEM}}' => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} {{CURRENT_ITEM}} svg' => 'fill: {{VALUE}} !important;',
                ],
            ]
        );
        $repeater->add_control(
            'item_background_color',
            [
                'label' => esc_html__('Background Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}}' => 'background-color: {{VALUE}} !important;',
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
                    '{{WRAPPER}} {{CURRENT_ITEM}}:hover' => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} {{CURRENT_ITEM}}:hover svg' => 'fill: {{VALUE}} !important;',
                ],
            ]
        );

        $this->add_control(
            'icon_list',
            [
                'label'       => esc_html__('Social Icons', 'dnetor'),
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'media' => 'facebook',
                        'title' => esc_html__('facebook', 'dnetor'),
                        'social_icon'        => [
                            'value'   => 'fab fa-facebook',
                            'library' => 'fa-brands',
                        ],
                    ],
                    [
                        'media' => 'twitter',
                        'title' => esc_html__('twitter', 'dnetor'),
                        'social_icon'        => [
                            'value'   => 'fab fa-twitter',
                            'library' => 'fa-brands',
                        ],
                    ],
                    [
                        'media' => 'linkedin',
                        'title' => esc_html__('linkedin', 'dnetor'),
                        'social_icon'        => [
                            'value'   => 'fab fa-linkedin',
                            'library' => 'fa-brands',
                        ],
                    ],
                ],
                'title_field' => '{{{ title }}}',
            ]
        );

        $this->end_controls_section();
    }

    private function register_section_icon()
    {
        $this->start_controls_section(
            'section_icon',
            [
                'label' => esc_html__('Icon', 'dnetor'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );


        $this->add_responsive_control(
            'size',
            [
                'label'     => esc_html__('Size', 'dnetor'),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-social-share li' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_padding',
            [
                'label'          => esc_html__('Width', 'dnetor'),
                'type'       => Controls_Manager::SLIDER,
                'range'      => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 100,
                        'step' => 1,
                    ],
                ],
                'selectors'      => [
                    '{{WRAPPER}} .dnetor-social-share li' => 'width: {{SIZE}}{{UNIT}};height: {{SIZE}}{{UNIT}};',
                ],
                'conditions'   => [
                    'terms' => [
                        [
                            'name'     => 'shape',
                            'operator' => 'in',
                            'value'    => [
                                'square',
                            ]
                        ]
                    ]
                ]
            ]
        );

        $this->add_responsive_control(
            'icon_spacing_text',
            [
                'label'     => esc_html__('Spacing Text', 'dnetor'),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-text-social' => 'padding-left: {{SIZE}}{{UNIT}};',

                ],
                'condition' => [
                    'shape' => 'text',
                ]
            ]
        );

        $this->add_responsive_control(
            'icon_spacing',
            [
                'label'     => esc_html__('Spacing', 'dnetor'),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-social-share li + li' => 'margin-left: {{SIZE}}{{UNIT}};',

                ],
            ]
        );

        $this->add_control(
            'border_radius',
            [
                'label'      => esc_html__('Border Radius', 'dnetor'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-social-share li' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'conditions' => [
                    'terms' => [
                        [
                            'name'     => 'shape',
                            'operator' => 'in',
                            'value'    => [
                                'square',
                            ]
                        ]
                    ]
                ]
            ]
        );

        $this->start_controls_tabs(
            'tabs_icon',
            [
                'separator' => 'before',
            ]
        );

        $this->start_controls_tab(
            'tab_icon_normal',
            [
                'label' => esc_html__('Normal', 'dnetor'),
            ]
        );

        $this->add_control(
            'style_color',
            [
                'label' => esc_html__('Text Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-social-share li' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .dnetor-social-share svg' => 'fill: {{VALUE}};',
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
                    '{{WRAPPER}} .dnetor-social-share li' => 'background-color: {{VALUE}};',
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
                'name' => 'style_border',
                'selector' => '{{WRAPPER}} .dnetor-social-share li',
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

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tabs_icon_hover',
            [
                'label' => esc_html__('Hover', 'dnetor'),
            ]
        );

        $this->add_control(
            'style_bg_color_hover',
            [
                'label' => esc_html__('BackGround Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-social-share li:hover' => 'background-color: {{VALUE}};',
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
                    '{{WRAPPER}} .dnetor-social-share li:hover' => 'border-color: {{VALUE}};',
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
            'icon_filter',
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
                    '{{WRAPPER}} .dnetor-social-share li:hover' => '-webkit-filter:brightness({{SIZE}});filter: brightness({{SIZE}});'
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
        $this->end_controls_tab();

        $this->end_controls_section();
    }

    public function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('social-share', $settings);
    }
}
