<?php

namespace Dnetor\Widgets;

use Dnetor\Controls\Groups\TextGradient;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Controls_Manager;
use Elementor\Repeater;

/**
 * DnetorHeading
 *
 * @package DEVNEX
 */
final class FancyText extends DnetorWidgetBase
{

    function get_name()
    {
        return 'dnetor-fancy-text';
    }

    function get_title()
    {
        return esc_html__('Fancy Text', 'dnetor');
    }

    function get_icon()
    {
        return 'dnetor-badge eicon-animated-headline';
    }

    function get_keywords()
    {
        return ['dnetor', 'heading', 'title', 'text'];
    }

    public function get_style_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX. 'fancy-text'];
    }

    public function get_script_depends()
    {
        return ['typeds', DEVNEX_PLUGIN_PREFIX . 'fancy-text'];
    }

    protected function register_controls()
    {
        $this->section_content();
        $this->section_option();
        $this->section_content_style();
        $this->section_animated_text_style();
        $this->section_before_after_style();
    }

    private function section_content()
    {

        $this->start_controls_section('content_section', [
            'label' => esc_html__('Content', 'dnetor'),
            'tab' => Controls_Manager::TAB_CONTENT,
        ]);


        $repeater = new Repeater();

        $repeater->add_control(
            'fancy_text_field_animated',
            [
                'label' => esc_html__('Text', 'dnetor'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Better', 'dnetor'),
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        $this->add_control(
            'text_animated',
            [
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'label' => esc_html__('Animated Text', 'dnetor'),
                'label_block' => true,
                'default' => [
                    ['fancy_text_field_animated' => esc_html__('Planned', 'dnetor')],
                    ['fancy_text_field_animated' => esc_html__('Designed', 'dnetor')],
                    ['fancy_text_field_animated' => esc_html__('Constructed', 'dnetor')],
                ],
                'title_field' => '{{{ fancy_text_field_animated }}}',
            ]
        );

        $this->add_control(
            'text_before',
            [
                'label' => esc_html__('Text Before', 'dnetor'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('This page is', 'dnetor'),
            ]
        );

        $this->add_control(
            'text_after',
            [
                'label' => esc_html__('Text After', 'dnetor'),
                'type' => Controls_Manager::TEXT,
            ]
        );

        $this->add_control('text_tag', [
            'label' => esc_html__('HTML Tag', 'dnetor'),
            'type' => Controls_Manager::SELECT,
            'options' => dnetor_get_heading_tags(),
            'default' => 'h2',
        ]);

        $this->end_controls_section();
    }

    private function section_option()
    {
        $this->start_controls_section('option_section', [
            'label' => esc_html__('Options', 'dnetor'),
            'tab' => Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control(
            'animation_type',
            [
                'label' => esc_html__('Animation Type', 'dnetor'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'typing' => esc_html__('Typing', 'dnetor'),
                    'loading' => esc_html__('Loading Bar', 'dnetor'),
                    'zoom-in' => esc_html__('Zoom In', 'dnetor'),
                    'zoom-out' => esc_html__('Zoom Out', 'dnetor'),
                    'slider-right' => esc_html__('Slider Right', 'dnetor'),
                    'slider-left' => esc_html__('Slider Left', 'dnetor'),
                    'slider-top' => esc_html__('Slider Top', 'dnetor'),
                    'slider-bottom' => esc_html__('Slider Bottom', 'dnetor'),
                    'rotate' => esc_html__('Rotate Style', 'dnetor'),
                ],
                'default' => 'typing',
            ]
        );

        $this->add_control(
            'pause_time',
            array(
                'label' => esc_html__('Pause Time (Milliseconds)', 'dnetor'),
                'type' => Controls_Manager::NUMBER,
                'description' => esc_html__('How long should the word/string stay visible? Set a value in milliseconds.', 'dnetor'),
                'condition' => [
                    'animation_type!' => 'typing',
                ],
            )
        );

        $this->add_control(
            'typing_speed',
            array(
                'label' => esc_html__('Typing Speed', 'dnetor'),
                'type' => Controls_Manager::NUMBER,
                'condition' => [
                    'animation_type' => 'typing',
                ],
            )
        );
        $this->add_control(
            'typing_delay',
            array(
                'label' => esc_html__('Delay on Change', 'dnetor'),
                'type' => Controls_Manager::NUMBER,
                'condition' => [
                    'animation_type' => 'typing',
                ],
            )
        );

        $this->end_controls_section();
    }

    private function section_content_style()
    {

        $this->start_controls_section('wrapper_style_section', [
            'tab' => Controls_Manager::TAB_STYLE,
            'label' => esc_html__('Wrapper', 'dnetor'),
        ]);

        $this->add_responsive_control(
            'fancy_text_align',
            [
                'label' => esc_html__('Alignment', 'dnetor'),
                'type' => Controls_Manager::CHOOSE,
                'options' => dnetor_get_text_align(),
                'prefix_class' => 'elementor%s-align-',
                'default' => '',
            ]
        );

        $this->add_responsive_control('fancy_text_max_width', [
            'label' => esc_html__('Max Width', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'default' => [
                'unit' => 'px',
            ],
            'tablet_default' => [
                'unit' => 'px',
            ],
            'mobile_default' => [
                'unit' => 'px',
            ],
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
                '{{WRAPPER}} .dnetor-fancy-text' => 'width: {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->add_responsive_control('fancy_text_alignment', [
            'label' => esc_html__('Alignment', 'dnetor'),
            'type' => Controls_Manager::CHOOSE,
            'options' => dnetor_get_alignment(),
            'condition' => [
                'fancy_text_max_width[size]!' => '',
            ],
            'selectors' => [
                '{{WRAPPER}} .elementor-widget-container' => 'display: -webkit-box; display: -ms-flexbox ; display: flex; -webkit-box-pack:{{VALUE}};-ms-flex-pack:{{VALUE}};justify-content:{{VALUE}}',
            ],
        ]);

        $this->end_controls_section();
    }

    private function section_animated_text_style()
    {
        $this->start_controls_section('fancy_text_animated_style_section', [
            'label' => esc_html__('Animated Text', 'dnetor'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(TextGradient::get_type(), [
            'name' => 'text_animated_color',
            'selector' => '{{WRAPPER}} .dnetor-fancy-text-animated b,{{WRAPPER}} .dnetor-fancy-text-typing .dnetor-fancy-text-animated ,{{WRAPPER}} .dnetor-fancy-text-typing .typed-cursor',
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'fancy_text_animated_typography',
            'selector' => '{{WRAPPER}} .dnetor-fancy-text-animated b,{{WRAPPER}} .dnetor-fancy-text-typing .dnetor-fancy-text-animated',
        ]);

        $this->add_control(
            'animated_background',
            [
                'label' => esc_html__('Use Background', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'dnetor'),
                'label_off' => esc_html__('No', 'dnetor'),
                'return_value' => 'yes',
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'fancy_text_background',
                'label' => esc_html__('Background', 'dnetor'),
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .dnetor-fancy-text-animated',
                'condition' => [
                    'animated_background' => 'yes',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'fancy_text_animated_border',
                'label' => esc_html__('Border', 'dnetor'),
                'selector' => '{{WRAPPER}} .dnetor-fancy-text-animated b,{{WRAPPER}} .dnetor-fancy-text-typing .dnetor-fancy-text-animated',
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'fancy_text_animated_border_radius',
            [
                'label' => esc_html__('Border Radius', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-fancy-text-animated b,{{WRAPPER}} .dnetor-fancy-text-typing .dnetor-fancy-text-animated' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
                ],
            ]
        );

        $this->add_responsive_control(
            'fancy_text_animated_padding',
            [
                'label' => esc_html__('Padding', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-fancy-text-animated b,{{WRAPPER}} .dnetor-fancy-text-typing .dnetor-fancy-text-animated' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'fancy_text_animated_label_border',
            [
                'label' => esc_html__('Border Bar Waiting', 'dnetor'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
                'condition' => [
                    'animation_type' => 'loading',
                ],
            ]
        );

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'animated_background_border',
            'selector' => '{{WRAPPER}} .dnetor-fancy-text-animated:after',
            'condition' => [
                'animation_type' => 'loading',
            ],
        ]);

        $this->end_controls_section();
    }

    private function section_before_after_style()
    {
        $this->start_controls_section('before_after_style_section', [
            'label' => esc_html__('Before & After', 'dnetor'),
            'tab' => Controls_Manager::TAB_STYLE,
            'condition' => [
                'text_before!' => '',
            ],
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'text_before_after_typography',
            'selector' => '{{WRAPPER}} .dnetor-fancy-text-before , {{WRAPPER}} .dnetor-fancy-text-after',
        ]);

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'text_before_after_box_shadow',
                'label' => esc_html__('Box Shadow', 'dnetor'),
                'selector' => '{{WRAPPER}} .dnetor-fancy-text-before , {{WRAPPER}} .dnetor-fancy-text-after',
            ]
        );

        $this->add_group_control(TextGradient::get_type(), [
            'name' => 'text_before_after_color',
            'selector' => '{{WRAPPER}} .dnetor-fancy-text-before,{{WRAPPER}} .dnetor-fancy-text-after',
        ]);

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'text_before_after_border',
                'label' => esc_html__('Border', 'dnetor'),
                'selector' => '{{WRAPPER}} .dnetor-fancy-text-before , {{WRAPPER}} .dnetor-fancy-text-after',
            ]
        );

        $this->add_responsive_control(
            'text_before_after_border_radius',
            [
                'label' => esc_html__('Border Radius', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-fancy-text-before , {{WRAPPER}} .dnetor-fancy-text-after' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'text_before_padding',
            [
                'label' => esc_html__('Padding Before', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-fancy-text-before' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'text_after_padding',
            [
                'label' => esc_html__('Padding After', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-fancy-text-after' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    public function data_animation_text($settings)
    {
        if (isset($settings['text_animated'])) {
            foreach ($settings['text_animated'] as $item) {
                if (!empty($item['fancy_text_field_animated'])) {
                    $fancy_text[] = $item['fancy_text_field_animated'];
                }
            }
            return $fancy_text;
        }
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('fancy-text', $settings);
    }

    protected function content_template()
    {
        //$this->get_view_template('fancy-text');
    }
}
