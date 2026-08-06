<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Utils;
use Elementor\Plugin;
use Elementor\Repeater;

/**
 * DnetorIconBox
 *
 * @package DEVNEX
 */
class IconBox extends DnetorWidgetBase
{
    function get_name()
    {
        return 'dnetor-icon-box';
    }

    function get_title()
    {
        return esc_html__('Icon Box', 'dnetor');
    }

    function get_icon()
    {
        return 'dnetor-badge eicon-icon-box';
    }

    public function get_keywords()
    {
        return ['dnetor', 'icon-box', 'icon'];
    }

    public function get_style_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'icon-box'];
    }

    public function get_script_depends()
    {
        return ['vivus', DEVNEX_PLUGIN_PREFIX . 'icon-box'];
    }

    protected function register_controls()
    {
        $this->section_content();
        $this->section_items();
        $this->section_grid();
        $this->section_svg_draw();

        $this->section_icon_style();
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
                    '{{WRAPPER}} .dnetor-icon-box-wrapper' => 'align-items: {{VALUE}};',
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
                    '{{WRAPPER}} .dnetor-icon-box' => 'text-align: {{VALUE}};',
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
            'view',
            [
                'label' => esc_html__('View', 'dnetor'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'default' => esc_html__('Default', 'dnetor'),
                    'stacked' => esc_html__('Stacked', 'dnetor'),
                    'framed' => esc_html__('Framed', 'dnetor'),
                ],
                'default' => 'default',
                'prefix_class' => 'elementor-view-',
            ]
        );

        $this->add_control(
            'shape',
            [
                'label' => esc_html__('Shape', 'dnetor'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'circle' => esc_html__('Circle', 'dnetor'),
                    'square' => esc_html__('Square', 'dnetor'),
                ],
                'default' => 'circle',
                'condition' => [
                    'view!' => 'default',
                ],
                'prefix_class' => 'elementor-shape-',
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
            'selected_icon',
            [
                'label' => esc_html__('Icon', 'dnetor'),
                'type' => Controls_Manager::ICONS,
                'fa4compatibility' => 'icon',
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
            'link',
            [
                'label' => esc_html__('Link', 'dnetor'),
                'type' => Controls_Manager::URL,
                'dynamic' => [
                    'active' => true,
                ],
                'separator' => 'before',
            ]
        );

        $repeater->add_control(
            'show_link_in_description',
            [
                'label' => esc_html__('Show link in description', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'label_on'  => esc_html__('Yes', 'dnetor'),
                'label_off' => esc_html__('No', 'dnetor'),
                'default'   => '',
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'items',
            [
                'label'   => esc_html__('Items', 'dnetor'),
                'type'    => Controls_Manager::REPEATER,
                'default' => [
                    [
                        'selected_icon'    => ['value' => 'fas fa-snowflake', 'library' => 'fa-solid'],
                        'title_text'       => esc_html__('Title Icon Box 01', 'dnetor'),
                        'description_text' => esc_html__('Lorem ipsum dolor sit amet, consectetur adipiscing elit.', 'dnetor'),
                    ],
                    [
                        'selected_icon'    => ['value' => 'fas fa-snowflake', 'library' => 'fa-solid'],
                        'title_text'       => esc_html__('Title Icon Box 02', 'dnetor'),
                        'description_text' => esc_html__('Lorem ipsum dolor sit amet, consectetur adipiscing elit.', 'dnetor'),
                    ],
                    [
                        'selected_icon'    => ['value' => 'fas fa-snowflake', 'library' => 'fa-solid'],
                        'title_text'       => esc_html__('Title Icon Box 03', 'dnetor'),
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

    private function section_svg_draw()
    {
        $this->start_controls_section('section_draw_animate', [
            'label' => esc_html__('SVG Draw', 'dnetor'),
        ]);

        $this->add_control('icon_svg_draw_alert', [
            'type'            => Controls_Manager::RAW_HTML,
            'content_classes' => 'elementor-control-field-description',
            'raw'             => esc_html__('Note: Animate works only with Stroke SVG Icon.', 'dnetor'),
        ]);

        $this->add_control('icon_svg_draw', [
            'label' => esc_html__('SVG Draw', 'dnetor'),
            'type'  => Controls_Manager::SWITCHER,
        ]);

        $this->add_control('icon_svg_draw_play_on_hover', [
            'label'     => esc_html__('Play on hover', 'dnetor'),
            'type'      => Controls_Manager::SWITCHER,
            'condition' => [
                'icon_svg_draw' => 'yes',
            ],
        ]);

        $this->add_control('icon_svg_draw_type', [
            'label'     => esc_html__('Type', 'dnetor'),
            'type'      => Controls_Manager::SELECT,
            'options'   => [
                'delayed'  => esc_html__('Delayed', 'dnetor'),
                'sync'     => esc_html__('Sync', 'dnetor'),
                'oneByOne' => esc_html__('One By One', 'dnetor'),
            ],
            'default'   => 'delayed',
            'condition' => [
                'icon_svg_draw' => 'yes',
            ],
        ]);

        $this->add_control('icon_svg_draw_duration', [
            'label'     => esc_html__('Transition Duration', 'dnetor'),
            'type'      => Controls_Manager::NUMBER,
            'default'   => 120,
            'condition' => [
                'icon_svg_draw' => 'yes',
            ],
        ]);

        $this->end_controls_section();
    }

    private function section_icon_style()
    {
        $this->start_controls_section(
            'section_icon_style',
            [
                'label' => esc_html__('Icon', 'dnetor'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->start_controls_tabs('icon_colors');

        $this->start_controls_tab(
            'icon_colors_normal',
            [
                'label' => esc_html__('Normal', 'dnetor'),
            ]
        );

        $this->add_control(
            'primary_color',
            [
                'label' => esc_html__('Primary Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}}.elementor-view-stacked .elementor-icon' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}}.elementor-view-framed .elementor-icon, {{WRAPPER}}.elementor-view-default .elementor-icon' => 'fill: {{VALUE}}; color: {{VALUE}}; border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'secondary_color',
            [
                'label' => esc_html__('Secondary Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'condition' => [
                    'view!' => 'default',
                ],
                'selectors' => [
                    '{{WRAPPER}}.elementor-view-framed .elementor-icon' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}}.elementor-view-stacked .elementor-icon' => 'fill: {{VALUE}}; color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'icon_colors_hover',
            [
                'label' => esc_html__('Hover', 'dnetor'),
            ]
        );

        $this->add_control(
            'hover_primary_color',
            [
                'label' => esc_html__('Primary Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}}.elementor-view-stacked .elementor-icon:hover' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}}.elementor-view-framed .elementor-icon:hover, {{WRAPPER}}.elementor-view-default .elementor-icon:hover' => 'fill: {{VALUE}}; color: {{VALUE}}; border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'hover_secondary_color',
            [
                'label' => esc_html__('Secondary Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'condition' => [
                    'view!' => 'default',
                ],
                'selectors' => [
                    '{{WRAPPER}}.elementor-view-framed .elementor-icon:hover' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}}.elementor-view-stacked .elementor-icon:hover' => 'fill: {{VALUE}}; color: {{VALUE}};',
                ],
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

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'icon_space',
            [
                'label' => esc_html__('Spacing', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'em', 'rem', 'vw', 'custom'],
                'default' => [
                    'size' => 15,
                ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-icon-box' => '--dnetor-icon-box-spacing: {{SIZE}}{{UNIT}}',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_size',
            [
                'label' => esc_html__('Size', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'em', 'rem', 'vw', 'custom'],
                'range' => [
                    'px' => [
                        'min' => 6,
                        'max' => 300,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .elementor-icon' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_padding',
            [
                'label' => esc_html__('Padding', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'selectors' => [
                    '{{WRAPPER}} .elementor-icon' => 'padding: {{SIZE}}{{UNIT}};',
                ],
                'range' => [
                    'em' => [
                        'min' => 0,
                        'max' => 5,
                    ],
                ],
                'condition' => [
                    'view!' => 'default',
                ],
            ]
        );

        $active_breakpoints = Plugin::$instance->breakpoints->get_active_breakpoints();

        $rotate_device_args = [];

        $rotate_device_settings = [
            'default' => [
                'unit' => 'deg',
            ],
        ];

        foreach ($active_breakpoints as $breakpoint_name => $breakpoint) {
            $rotate_device_args[$breakpoint_name] = $rotate_device_settings;
        }

        $this->add_responsive_control(
            'rotate',
            [
                'label' => esc_html__('Rotate', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['deg', 'grad', 'rad', 'turn', 'custom'],
                'default' => [
                    'unit' => 'deg',
                ],
                'tablet_default' => [
                    'unit' => 'deg',
                ],
                'mobile_default' => [
                    'unit' => 'deg',
                ],
                'device_args' => $rotate_device_args,
                'selectors' => [
                    '{{WRAPPER}} .elementor-icon i' => 'transform: rotate({{SIZE}}{{UNIT}});',
                ],
            ]
        );

        $this->add_responsive_control(
            'border_width',
            [
                'label' => esc_html__('Border Width', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem', 'vw', 'custom'],
                'selectors' => [
                    '{{WRAPPER}} .elementor-icon' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'view' => 'framed',
                ],
            ]
        );

        $this->add_responsive_control(
            'border_radius',
            [
                'label' => esc_html__('Border Radius', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem', 'custom'],
                'selectors' => [
                    '{{WRAPPER}} .elementor-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'view!' => 'default',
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
                    '{{WRAPPER}} .dnetor-icon-box-title' => 'color: {{VALUE}};',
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
                    '{{WRAPPER}} .dnetor-icon-box-title:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'selector' => '{{WRAPPER}} .dnetor-icon-box-title, {{WRAPPER}} .dnetor-icon-box-title a',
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
                    '{{WRAPPER}} .dnetor-icon-box-description' => 'margin-top: {{SIZE}}{{UNIT}};',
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
                    '{{WRAPPER}} .dnetor-icon-box-description' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'description_typography',
                'selector' => '{{WRAPPER}} .dnetor-icon-box-description',
            ]
        );

        $this->end_controls_section();
    }

    private function section_grid_style()
    {
        register_grid_style_section($this);
    }

    public function dnetor_get_icon($icon, $attributes = [])
    {
        $is_svg = isset($icon['library']) && 'svg' === $icon['library'];
        ob_start();
        Icons_Manager::render_icon($icon, $attributes);
        $html = ob_get_clean();
        if ($is_svg) {
            $html = $this->dnetor_icon_svg_markup($html);
        }
        return $html;
    }

    public function dnetor_icon_svg_markup($html)
    {
        $id   = uniqid('dnetor_svg_gradient_');
        $html = preg_replace_callback('/\<([^\>]*)\>/', function ($matchs) use ($id) {
            $s           = $matchs[0];
            $stroke_attr = sprintf('stroke="url(#%s)" class="dnetor-svg-stroke"', $id);
            $fill_attr   = sprintf('fill="url(#%s)" class="dnetor-svg-fill"', $id);

            $s = preg_replace('/stroke="#(.*?)"/', $stroke_attr, $s);
            $s = preg_replace('/fill="#(.*?)"/', $fill_attr, $s);
            if ((strpos($s, 'dnetor-svg-stroke') != false) && (strpos($s, 'dnetor-svg-fill') != false)) {
                $s = str_replace('class="dnetor-svg-stroke"', '', $s);
                $s = str_replace('class="dnetor-svg-fill"', 'class="dnetor-svg-fill dnetor-svg-stroke"', $s);
            }
            return $s;
        }, $html);

        return $html;
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('icon-box', $settings);
    }
}
