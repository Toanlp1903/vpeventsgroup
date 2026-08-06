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
class Rating extends DnetorWidgetBase
{
    function get_name()
    {
        return 'dnetor-rating';
    }

    function get_title()
    {
        return esc_html__('Rating', 'dnetor');
    }

    function get_icon()
    {
        return 'dnetor-badge eicon-rating';
    }

    public function get_keywords()
    {
        return ['dnetor', 'rating'];
    }

    public function get_style_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'rating'];
    }

    protected function register_controls()
    {
        $this->section_content();
        $this->section_style();
    }

    private function section_content()
    {
        $this->start_controls_section(
            'section_rating',
            [
                'label' => esc_html__('Rating', 'elementor'),
            ]
        );

        $this->add_control(
            'rating_scale',
            [
                'label' => esc_html__('Rating Scale', 'elementor'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 10,
                    ],
                ],
                'step' => 1,
                'default' => [
                    'size' => '5',
                ],
            ]
        );

        $this->add_control(
            'rating_value',
            [
                'label' => esc_html__('Rating', 'elementor'),
                'type' => Controls_Manager::NUMBER,
                'min' => 0,
                'step' => 0.5,
            ]
        );

        $this->add_control(
            'rating_icon',
            [
                'label' => esc_html__('Icon', 'elementor'),
                'type' => Controls_Manager::ICONS,
                'fa4compatibility' => 'icon',
                'skin' => 'inline',
                'label_block' => false,
                'skin_settings' => [
                    'inline' => [
                        'icon' => [
                            'icon' => 'eicon-star',
                        ],
                    ],
                ],
                'default' => [
                    'value' => 'eicon-star',
                    'library' => 'eicons',
                ],
                'exclude_inline_options' => ['none'],
            ]
        );

        $this->add_responsive_control('icon_alignment', [
            'label' => esc_html__('Alignment', 'elementor'),
            'type' => Controls_Manager::CHOOSE,
            'options' => [
                'start' => [
                    'title' => esc_html__('Start', 'elementor'),
                    'icon' => "eicon-align-start-h",
                ],
                'center' => [
                    'title' => esc_html__('Center', 'elementor'),
                    'icon' => 'eicon-align-center-h',
                ],
                'end' => [
                    'title' => esc_html__('End', 'elementor'),
                    'icon' => "eicon-align-end-h",
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .dnetor-rating' => 'display: -webkit-box; display: -ms-flexbox ; display: flex; -webkit-box-pack:{{VALUE}};-ms-flex-pack:{{VALUE}};justify-content:{{VALUE}}',
            ],
        ]);

        $this->end_controls_section();
    }


    /**
     * @return void
     */
    private function section_style()
    {
        $this->start_controls_section(
            'section_icon_style',
            [
                'label' => esc_html__('Icon', 'elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'icon_size',
            [
                'label' => esc_html__('Size', 'elementor'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'em' => [
                        'min' => 0,
                        'max' => 10,
                        'step' => 0.1,
                    ],
                    'rem' => [
                        'min' => 0,
                        'max' => 10,
                        'step' => 0.1,
                    ],
                ],
                'size_units' => ['px', 'em', 'rem', 'vw', 'custom'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-rating' => '--dnetor-rating-icon-font-size: {{SIZE}}{{UNIT}}',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_gap',
            [
                'label' => esc_html__('Spacing', 'elementor'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'em' => [
                        'min' => 0,
                        'max' => 10,
                        'step' => 0.1,
                    ],
                    'rem' => [
                        'min' => 0,
                        'max' => 10,
                        'step' => 0.1,
                    ],
                ],
                'size_units' => ['px', 'em', 'rem', 'vw', 'custom'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-rating' => 'gap: {{SIZE}}{{UNIT}}',
                ],
            ]
        );

        $this->start_controls_tabs('color_tabs');

        $this->start_controls_tab('marked_color_tab', [
            'label' => esc_html__('Marked', 'dnetor'),
        ]);

        $this->add_control(
            'icon_color',
            [
                'label' => esc_html__('Color', 'elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-rating' => '--dnetor-rating-icon-marked-color: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('unmarked_color_tab', [
            'label' => esc_html__('Unmarked', 'dnetor'),
        ]);

        $this->add_control(
            'icon_unmarked_color',
            [
                'label' => esc_html__('Color', 'elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-rating' => '--dnetor-rating-icon-unmarked-color: {{VALUE}}',
                ],
            ]
        );
        $this->end_controls_tab();
        $this->end_controls_tabs();

        $this->end_controls_section();
    }

    function get_icon_marked_width($icon_index): string
    {
        $rating_value = $this->get_rating_value();

        if ($rating_value >= $icon_index) {
            return '100%';
        }

        if (intval(ceil($rating_value)) === $icon_index) {
            return ($rating_value - ($icon_index - 1)) * 100 . '%';
        }

        return "0%";
    }

    protected function get_rating_value(): float
    {
        $settings = $this->get_settings_for_display();
        $initial_value = $this->get_rating_scale();

        $rating_value = $settings['rating_value'];
        if ('' === $rating_value) {
            $rating_value = $initial_value;
        }

        $rating_value = floatval($rating_value);

        return round($rating_value, 2);
    }

    protected function get_rating_scale(): int
    {
        $settings = $this->get_settings_for_display();
        return intval($settings['rating_scale']['size']);
    }


    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('rating', $settings);
    }
}
