<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Utils;

/**
 * DnetorCountDown
 *
 * @package DEVNEX
 */
class CountDown extends DnetorWidgetBase
{
    private $_defaultCountdownLabels;

    function get_name()
    {
        return 'dnetor-countdown';
    }

    function get_title()
    {
        return esc_html__('Countdown', 'dnetor');
    }

    function get_icon()
    {
        return 'dnetor-badge eicon-countdown';
    }

    public function get_keywords()
    {
        return ['dnetor', 'countdown'];
    }

    public function get_style_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'countdown'];
    }

    public function get_script_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'countdown'];
    }

    protected function register_controls()
    {
        $this->section_content();
        $this->section_option();
        $this->section_expire();

        $this->section_content_style();
        $this->section_digits_label_style();
        $this->section_separate_message_style();
    }

    private function section_content()
    {
        $this->start_controls_section(
            'section_countdown',
            [
                'label' => esc_html__('Content', 'dnetor'),
            ]
        );

        $this->add_control(
            'layout',
            [
                'label'     => esc_html__('Layout', 'dnetor'),
                'type'      => Controls_Manager::CHOOSE,
                'options'   => [
                    'list'       => [
                        'title' => esc_html__('List view', 'dnetor'),
                        'icon'  => 'eicon-editor-list-ul',
                    ],
                    'grid' => [
                        'title' => esc_html__('Grid View', 'dnetor'),
                        'icon'  => 'eicon-gallery-grid',
                    ],
                ],
                'default'   => 'grid',
            ]
        );

        $this->add_control(
            'due_date',
            [
                'label'       => esc_html__('Due Date', 'dnetor'),
                'type'        => Controls_Manager::DATE_TIME,
                'default'     => gmdate('Y-m-d H:i', strtotime('+1 month') + (get_option('gmt_offset') * HOUR_IN_SECONDS)),
                'description' => sprintf(esc_html('Date set according to your timezone: %s.', 'dnetor'), Utils::get_timezone_string()),
            ]
        );

        $this->end_controls_section();
    }

    private function section_option()
    {
        $this->start_controls_section(
            'section_option',
            [
                'label' => esc_html__('Options', 'dnetor'),
            ]
        );

        $this->add_control(
            'show_days',
            [
                'label'     => esc_html__('Show Days', 'dnetor'),
                'type'      => Controls_Manager::SWITCHER,
                'label_on'  => esc_html__('Show', 'dnetor'),
                'label_off' => esc_html__('Hide', 'dnetor'),
                'default'   => 'yes',
            ]
        );

        $this->add_control(
            'show_hours',
            [
                'label'     => esc_html__('Show Hours', 'dnetor'),
                'type'      => Controls_Manager::SWITCHER,
                'label_on'  => esc_html__('Show', 'dnetor'),
                'label_off' => esc_html__('Hide', 'dnetor'),
                'default'   => 'yes',
            ]
        );

        $this->add_control(
            'show_minutes',
            [
                'label'     => esc_html__('Show Minutes', 'dnetor'),
                'type'      => Controls_Manager::SWITCHER,
                'label_on'  => esc_html__('Show', 'dnetor'),
                'label_off' => esc_html__('Hide', 'dnetor'),
                'default'   => 'yes',
            ]
        );

        $this->add_control(
            'show_seconds',
            [
                'label'     => esc_html__('Show Seconds', 'dnetor'),
                'type'      => Controls_Manager::SWITCHER,
                'label_on'  => esc_html__('Show', 'dnetor'),
                'label_off' => esc_html__('Hide', 'dnetor'),
                'default'   => 'yes',
            ]
        );

        $this->add_control(
            'show_separate',
            [
                'label'     => esc_html__('Show separate', 'dnetor'),
                'type'      => Controls_Manager::SWITCHER,
                'label_on'  => esc_html__('Show', 'dnetor'),
                'label_off' => esc_html__('Hide', 'dnetor'),
                'default'   => 'yes',
            ]
        );

        $this->add_control(
            'show_separate_digits',
            [
                'label'     => esc_html__('Show Timer Separate', 'dnetor'),
                'type'      => Controls_Manager::SWITCHER,
                'label_on'  => esc_html__('Show', 'dnetor'),
                'label_off' => esc_html__('Hide', 'dnetor'),
                'default'   => 'no',
                'condition' => [
                    'layout' => 'grid',
                ],
            ]
        );

        $this->add_control(
            'show_labels',
            [
                'label'     => esc_html__('Show Label', 'dnetor'),
                'type'      => Controls_Manager::SWITCHER,
                'label_on'  => esc_html__('Show', 'dnetor'),
                'label_off' => esc_html__('Hide', 'dnetor'),
                'default'   => 'yes',
            ]
        );

        $this->add_control(
            'custom_labels',
            [
                'label'     => esc_html__('Custom Label', 'dnetor'),
                'type'      => Controls_Manager::SWITCHER,
                'condition' => [
                    'show_labels' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'label_days',
            [
                'label'       => esc_html__('Days', 'dnetor'),
                'type'        => Controls_Manager::TEXT,
                'default'     => esc_html__('Days', 'dnetor'),
                'placeholder' => esc_html__('Days', 'dnetor'),
                'condition'   => [
                    'show_labels!'   => '',
                    'custom_labels!' => '',
                    'show_days'      => 'yes',
                ],
            ]
        );

        $this->add_control(
            'label_hours',
            [
                'label'       => esc_html__('Hours', 'dnetor'),
                'type'        => Controls_Manager::TEXT,
                'default'     => esc_html__('Hours', 'dnetor'),
                'placeholder' => esc_html__('Hours', 'dnetor'),
                'condition'   => [
                    'show_labels!'   => '',
                    'custom_labels!' => '',
                    'show_hours'     => 'yes',
                ],
            ]
        );

        $this->add_control(
            'label_minutes',
            [
                'label'       => esc_html__('Minutes', 'dnetor'),
                'type'        => Controls_Manager::TEXT,
                'default'     => esc_html__('Minutes', 'dnetor'),
                'placeholder' => esc_html__('Minutes', 'dnetor'),
                'condition'   => [
                    'show_labels!'   => '',
                    'custom_labels!' => '',
                    'show_minutes'   => 'yes',
                ],
            ]
        );

        $this->add_control(
            'label_seconds',
            [
                'label'       => esc_html__('Seconds', 'dnetor'),
                'type'        => Controls_Manager::TEXT,
                'default'     => esc_html__('Seconds', 'dnetor'),
                'placeholder' => esc_html__('Seconds', 'dnetor'),
                'condition'   => [
                    'show_labels!'   => '',
                    'custom_labels!' => '',
                    'show_seconds'   => 'yes',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function section_expire()
    {
        $this->start_controls_section(
            'section_expires',
            [
                'label' => esc_html__('Expires', 'dnetor'),
            ]
        );

        $this->add_control(
            'expire_actions',
            [
                'label'       => esc_html__('Actions After Expire', 'dnetor'),
                'type'        => Controls_Manager::SELECT,
                'options'     => [
                    ''         => esc_html__('None', 'dnetor'),
                    'redirect' => esc_html__('Redirect', 'dnetor'),
                    'hide'     => esc_html__('Hide', 'dnetor'),
                    'message'  => esc_html__('Show Message', 'dnetor'),
                    'loop'     => esc_html__('Loop', 'dnetor'),
                ],
                'label_block' => true,
                'separator'   => 'before',
                'render_type' => 'none',
            ]
        );

        $this->add_control(
            'message_after_expire',
            [
                'label'       => esc_html__('Message', 'dnetor'),
                'type'        => Controls_Manager::TEXTAREA,
                'label_block' => true,
                'separator'   => 'before',
                'dynamic'     => [
                    'active' => true,
                ],
                'condition'   => [
                    'expire_actions' => 'message',
                ],
            ]
        );

        $this->add_control(
            'expire_redirect_url',
            [
                'label'         => esc_html__('Redirect URL', 'dnetor'),
                'type'          => Controls_Manager::URL,
                'label_block'   => true,
                'separator'     => 'before',
                'show_external' => false,
                'dynamic'       => [
                    'active' => true,
                ],
                'condition'     => [
                    'expire_actions' => 'redirect',
                ],
            ]
        );
        $this->add_control(
            'loop_hours',
            [
                'label'       => esc_html__('Hours', 'dnetor'),
                'type'        => Controls_Manager::NUMBER,
                'default'     => 47,
                'placeholder' => esc_html__('Hours', 'dnetor'),
                'condition'   => [
                    'expire_actions' => 'loop',
                ],
            ]
        );

        $this->add_control(
            'loop_minutes',
            [
                'label'       => esc_html__('Minutes', 'dnetor'),
                'type'        => Controls_Manager::NUMBER,
                'default'     => 59,
                'placeholder' => esc_html__('Minutes', 'dnetor'),
                'condition'   => [
                    'expire_actions' => 'loop',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function section_content_style()
    {
        $this->start_controls_section(
            'section_content_style',
            [
                'label' => esc_html__('Wrapper', 'dnetor'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'wrapper_align',
            [
                'label' => __('Alignment', 'dnetor'),
                'type' => Controls_Manager::CHOOSE,
                'options' => dnetor_get_text_align(),
                'selectors' => [
                    '{{WRAPPER}} .dnetor-countdown' => 'text-align: {{VALUE}};',
                ],
                'condition' => [
                    'layout' => 'grid',
                ],
            ]
        );

        $this->add_responsive_control(
            'wrapper_horizontal_alignment',
            [
                'label'     => esc_html__('Horizontal', 'dnetor'),
                'type'      => Controls_Manager::CHOOSE,
                'default'   => 'center',
                'options'   => dnetor_get_alignment(),
                'selectors' => [
                    '{{WRAPPER}} .dnetor-countdown'  => 'justify-content: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'wrapper_vertical_align',
            [
                'label' => esc_html__('Vertical Alignment', 'dnetor'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'flex-start' => dnetor_get_vertical(),
                ],
                'toggle' => true,
                'condition' => [
                    'layout' => 'list'
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-countdown' => 'align-items: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'heading_item',
            [
                'label' => esc_html__('Item', 'dnetor'),
                'type'  => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'counter_wrapper_shadow',
                'label'    => esc_html__('Box Shadow', 'dnetor'),
                'selector' => '{{WRAPPER}} .dnetor-countdown .dnetor-countdown-item',
            ]
        );

        $this->add_control(
            'counter_background_color',
            [
                'label'     => esc_html__('Background Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-countdown .dnetor-countdown-item' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'      => 'wrapper_border',
                'selector'  => '{{WRAPPER}} .dnetor-countdown .dnetor-countdown-item',
            ]
        );

        $this->add_responsive_control(
            'wrapper_spacing',
            [
                'label'     => esc_html__('Spacing', 'dnetor'),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-countdown' => "gap: {{SIZE}}{{UNIT}}"
                ],
            ]
        );

        $this->add_control(
            'wrapper_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'dnetor'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-countdown .dnetor-countdown-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'wrapper_padding',
            [
                'label'      => esc_html__('Padding', 'dnetor'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-countdown .dnetor-countdown-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function section_digits_label_style()
    {
        $this->start_controls_section(
            'section_digits_label_style',
            [
                'label' => esc_html__('Label & Digits', 'dnetor'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'heading_digits',
            [
                'label' => esc_html__('Digits', 'dnetor'),
                'type'  => Controls_Manager::HEADING,
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'digits_typography',
                'selector' => '{{WRAPPER}} .dnetor-countdown-title',
            ]
        );
        $this->add_control(
            'digits_color',
            [
                'label'     => esc_html__('Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-countdown-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'digits_spacing',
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
                    '{{WRAPPER}} .dnetor-countdown-title'  => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'heading_label',
            [
                'label'     => esc_html__('Label', 'dnetor'),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'label_typography',
                'selector' => '{{WRAPPER}} .dnetor-countdown-text',
            ]
        );

        $this->add_control(
            'label_color',
            [
                'label'     => esc_html__('Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-countdown-text' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function section_separate_message_style()
    {
        $this->start_controls_section(
            'section_separate_message_style',
            [
                'label' => esc_html__('Separate & Message'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'separate_style',
            [
                'label'     => esc_html__('Separate', 'dnetor'),
                'type'      => Controls_Manager::HEADING,
                'condition' => [
                    'show_separate' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'separate_color',
            [
                'label'     => esc_html__('Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-countdown-separate' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'show_separate' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control('separate_typography', [
            'label' => esc_html__('Size', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'default' => [
                'unit' => 'px',
            ],
            'size_units' => ['px', 'em'],
            'range' => [
                'px' => [
                    'min' => 0,
                    'max' => 200,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .dnetor-countdown-separate' => 'font-size : {{SIZE}}{{UNIT}}',
            ],
            'condition' => [
                'show_separate' => 'yes',
            ],
        ]);

        $this->add_control(
            'message_style',
            [
                'label'     => esc_html__('Message', 'dnetor'),
                'type'      => Controls_Manager::HEADING,
                'condition' => [
                    'expire_actions' => 'message',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'align',
            [
                'label'       => esc_html__('Alignment', 'dnetor'),
                'type'        => Controls_Manager::CHOOSE,
                'label_block' => false,
                'options'     => dnetor_get_text_align(),
                'selectors'   => [
                    '{{WRAPPER}} .dnetor-countdown-expire-message' => 'text-align: {{VALUE}};',
                ],
                'condition'   => [
                    'expire_actions' => 'message',
                ],
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label'     => esc_html__('Text Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-countdown-expire-message' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'expire_actions' => 'message',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'      => 'typography',
                'selector'  => '{{WRAPPER}} .dnetor-countdown-expire-message',
                'condition' => [
                    'expire_actions' => 'message',
                ],
            ]
        );

        $this->add_responsive_control(
            'message_padding',
            [
                'label'      => esc_html__('Padding', 'dnetor'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-countdown-expire-message' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition'  => [
                    'expire_actions' => 'message',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function initDefaultCountdownLabels()
    {
        $this->_defaultCountdownLabels = [
            'label_months'  => esc_html__('Months', 'dnetor'),
            'label_weeks'   => esc_html__('Weeks', 'dnetor'),
            'label_days'    => esc_html__('Days', 'dnetor'),
            'label_hours'   => esc_html__('Hours', 'dnetor'),
            'label_minutes' => esc_html__('Minutes', 'dnetor'),
            'label_seconds' => esc_html__('Seconds', 'dnetor'),
        ];
    }

    private function getDefaultCountdownLabels()
    {
        if (!$this->_defaultCountdownLabels) {
            $this->initDefaultCountdownLabels();
        }
        return $this->_defaultCountdownLabels;
    }

    public function getStrftime($settings)
    {
        $string = '';
        $showSeparate = $settings['show_separate'] == 'yes';

        $string .= $this->renderCountdownItem($settings, 'label_days', 'days');
        if ($showSeparate) {
            $string .= '<div class="dnetor-countdown-separate">&#8282;</div>';
        }

        $string .= $this->renderCountdownItem($settings, 'label_hours', 'hours');
        if ($showSeparate) {
            $string .= '<div class="dnetor-countdown-separate">&#8282;</div>';
        }

        $string .= $this->renderCountdownItem($settings, 'label_minutes', 'minutes');
        if ($showSeparate) {
            $string .= '<div class="dnetor-countdown-separate">&#8282;</div>';
        }

        $string .= $this->renderCountdownItem($settings, 'label_seconds', 'seconds');

        return $string;
    }

    public function renderCountdownItem($settings, $label, $partClass)
    {
        $string = '<div class="dnetor-countdown-item"><div class="dnetor-item dnetor-item-' . esc_attr($partClass) . '"><p class="dnetor-countdown-title dnetor-countdown-' . esc_attr($partClass) . '"></p>';
        if ($settings['show_labels']) {
            $defaultLabels = $this->getDefaultCountdownLabels();
            $label = ($settings['custom_labels']) ? $settings[$label] : $defaultLabels[$label];
            $string .= ' <p class="dnetor-countdown-text">' . esc_html($label) . '</p>';
        }
        $string .= '</div></div>';
        return $string;
    }

    public function getEvergreenInterval($hoursSetting, $minutesSetting)
    {
        $hours = empty($hoursSetting) ? 0 : ($hoursSetting * HOUR_IN_SECONDS);
        $minutes = empty($minutesSetting) ? 0 : ($minutesSetting * MINUTE_IN_SECONDS);
        return $hours + $minutes;
    }

    public function getActions($settings)
    {
        if (empty($settings['expire_actions'])) {
            return false;
        }

        $action = $settings['expire_actions'];
        $actionToRun = ['type' => $action];
        if ('redirect' === $action && !empty($settings['expire_redirect_url']['url'])) {
            $actionToRun['redirect_url'] = $settings['expire_redirect_url']['url'];
        }

        return $actionToRun;
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('countdown', $settings);
    }
}
