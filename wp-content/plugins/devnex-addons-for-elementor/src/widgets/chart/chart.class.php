<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Repeater;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Box_Shadow;

class Chart extends DnetorWidgetBase
{
    public function get_name()
    {
        return 'dnetor-chart';
    }

    public function get_title()
    {
        return esc_html__('Chart', 'dnetor');
    }

    public function get_icon()
    {
        return 'dnetor-badge eicon-skill-bar';
    }

    public function get_keywords()
    {
        return array('chart', 'dnetor', 'dnetor chart');
    }

    public function get_script_depends()
    {
        return ['chart', DEVNEX_PLUGIN_PREFIX . 'chart'];
    }

    protected function register_controls()
    {
        $this->section_data();
        $this->section_chart_setting();
        $this->section_content_style();
        $this->section_point_style();
        $this->section_label_style();
    }

    public function section_data()
    {
        $this->start_controls_section(
            'chart_data_section',
            [
                'label' => esc_html__('Chart ', 'dnetor'),
            ]
        );

        $this->add_control(
            'chart_style',
            [
                'label' => esc_html__('Chart Styles', 'dnetor'),
                'type' => Controls_Manager::SELECT,
                'default' => 'bar',
                'options' => [
                    'bar' => esc_html__('Bar (Vertical)', 'dnetor'),
                    'horizontalBar' => esc_html__('Bar (Horizontal)', 'dnetor'),
                    'line' => esc_html__('Line', 'dnetor'),
                    'radar' => esc_html__('Radar', 'dnetor'),
                    'doughnut' => esc_html__('Doughnut', 'dnetor'),
                    'pie' => esc_html__('Pie', 'dnetor'),
                    'polarArea' => esc_html__('Polar Area', 'dnetor'),
                ],

            ]
        );

        $chartRepeterCate = new Repeater();
        $chartRepeterCate->add_control(
            'chart_label',
            [
                'label' => esc_html__('Name', 'dnetor'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('January', 'dnetor'),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'charts_label_category',
            [
                'label' => esc_html__('Categories', 'dnetor'),
                'type' => Controls_Manager::REPEATER,
                'default' => [
                    ['chart_label' => esc_html__('January', 'dnetor')],
                    ['chart_label' => esc_html__('February', 'dnetor')],
                    ['chart_label' => esc_html__('March', 'dnetor')],

                ],
                'fields' => $chartRepeterCate->get_controls(),
                'title_field' => '{{{ chart_label }}}',
                'condition' => ['chart_style' => ['bar', 'horizontalBar', 'line', 'radar']],
            ]
        );

        $chartRepeter = new Repeater();
        $chartRepeter->add_control(
            'chart_data_label',
            [
                'label' => esc_html__('Legend', 'dnetor'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Legend #1', 'dnetor'),
                'label_block' => true,
            ]
        );
        $chartRepeter->add_control(
            'chart_data_set',
            [
                'label' => esc_html__('Data', 'dnetor'),
                'type' => Controls_Manager::TEXT,
                'label_block' => true,
                'description' => esc_html__('Enter data values by "," separated(1). Example: 2,4,8,16,32 etc', 'dnetor'),
            ]
        );


        $chartRepeter->start_controls_tabs(
            'chart_data_bar_back_tab'
        );
        $chartRepeter->start_controls_tab(
            'chart_data_bar_back_normal',
            [
                'label' => esc_html__('Normal', 'dnetor'),
            ]
        );

        $chartRepeter->add_control(
            'chart_data_bar_back_color',
            [
                'label' => esc_html__('Background Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => 'rgba(242,41,91,0.48)',
                'label_block' => true,
            ]
        );

        $chartRepeter->add_control(
            'chart_data_bar_border_color',
            [
                'label' => esc_html__('Border Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => 'rgba(242,41,91,0.48)',
                'label_block' => true,
            ]
        );

        $chartRepeter->end_controls_tab();
        $chartRepeter->start_controls_tab(
            'chart_data_bar_back_hover',
            [
                'label' => esc_html__('Hover', 'dnetor'),
            ]
        );
        $chartRepeter->add_control(
            'chart_data_bar_back_color_hover',
            [
                'label' => esc_html__('Background Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'label_block' => true,
            ]
        );

        $chartRepeter->add_control(
            'chart_data_bar_border_color_hover',
            [
                'label' => esc_html__('Border Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'label_block' => true,
            ]
        );
        $chartRepeter->end_controls_tab();
        $chartRepeter->end_controls_tabs();

        $chartRepeter->add_control(
            'chart_fill',
            [
                'label' => esc_html__('Fill', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Show', 'dnetor'),
                'label_off' => esc_html__('Hide', 'dnetor'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $chartRepeter->add_control(
            'chart_data_bar_border_width',
            [
                'label' => esc_html__('Border Width', 'dnetor'),
                'type' => Controls_Manager::NUMBER,
                'default' => '1',
                'label_block' => true,
            ]
        );

        $this->add_control(
            'charts_data_set',
            [
                'label' => esc_html__('Chart Data', 'dnetor'),
                'type' => Controls_Manager::REPEATER,
                'default' => [
                    [
                        'chart_data_label' => esc_html__('Label #1', 'dnetor'),
                        'chart_data_set' => '13,20,15',
                        'chart_data_bar_back_color' => 'rgba(242,41,91,0.48)',
                        'chart_data_bar_border_color' => 'rgba(242,41,91,0.48)',
                        'chart_data_bar_border_width' => 1
                    ],
                    [
                        'chart_data_label' => esc_html__('Label #2', 'dnetor'),
                        'chart_data_set' => '20,10,33',
                        'chart_data_bar_back_color' => 'rgba(69,53,244,0.48)',
                        'chart_data_bar_border_color' => 'rgba(69,53,244,0.48)',
                        'chart_data_bar_border_width' => 1
                    ],
                    [
                        'chart_data_label' => esc_html__('Label #3', 'dnetor'),
                        'chart_data_set' => '10,3,23',
                        'chart_data_bar_back_color' => 'rgba(239,239,40,0.57)',
                        'chart_data_bar_border_color' => 'rgba(239,239,40,0.57)',
                        'chart_data_bar_border_width' => 1
                    ],

                ],

                'fields' => $chartRepeter->get_controls(),
                'title_field' => '{{{ chart_data_label }}}',
                'condition' => ['chart_style' => ['bar', 'horizontalBar', 'line', 'radar']],
            ]
        );


        $chartRepeter2 = new Repeater();
        $chartRepeter2->add_control(
            'chart_data_label',
            [
                'label' => esc_html__('Label', 'dnetor'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Label #1', 'dnetor'),
                'label_block' => true,
            ]
        );

        $chartRepeter2->add_control(
            'chart_data_set2',
            [
                'label' => esc_html__('Data', 'dnetor'),
                'type' => Controls_Manager::TEXT,
                'default' => '10',
                'label_block' => true,

            ]
        );

        $chartRepeter2->start_controls_tabs(
            'chart_data_bar_back_tab'
        );
        $chartRepeter2->start_controls_tab(
            'chart_data_bar_back_normal',
            [
                'label' => esc_html__('Normal', 'dnetor'),
            ]
        );

        $chartRepeter2->add_control(
            'chart_data_bar_back_color',
            [
                'label' => esc_html__('Background Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => 'rgba(242,41,91,0.48)',
                'label_block' => true,
            ]
        );

        $chartRepeter2->add_control(
            'chart_data_bar_border_color',
            [
                'label' => esc_html__('Border Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => 'rgba(242,41,91,0.48)',
                'label_block' => true,
            ]
        );

        $chartRepeter2->end_controls_tab();
        $chartRepeter2->start_controls_tab(
            'chart_data_bar_back_hover',
            [
                'label' => esc_html__('Hover', 'dnetor'),
            ]
        );
        $chartRepeter2->add_control(
            'chart_data_bar_back_color_hover',
            [
                'label' => esc_html__('Background Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'label_block' => true,
            ]
        );

        $chartRepeter2->add_control(
            'chart_data_bar_border_color_hover',
            [
                'label' => esc_html__('Border Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'label_block' => true,
            ]
        );
        $chartRepeter2->end_controls_tab();
        $chartRepeter2->end_controls_tabs();

        $chartRepeter2->add_control(
            'chart_data_bar_border_width',
            [
                'label' => esc_html__('Border Width', 'dnetor'),
                'type' => Controls_Manager::NUMBER,
                'default' => '1',
                'label_block' => true,
            ]
        );

        $this->add_control(
            'charts_data_set2',
            [
                'label' => esc_html__('Chart Data', 'dnetor'),
                'type' => Controls_Manager::REPEATER,
                'default' => [
                    [
                        'chart_data_label' => esc_html__('Label #1', 'dnetor'),
                        'chart_data_set2' => '13',
                        'chart_data_bar_back_color' => 'rgba(242,41,91,0.48)',
                        'chart_data_bar_border_color' => 'rgba(242,41,91,0.48)',
                        'chart_data_bar_border_width' => 1
                    ],
                    [
                        'chart_data_label' => esc_html__('Label #2', 'dnetor'),
                        'chart_data_set2' => '20',
                        'chart_data_bar_back_color' => 'rgba(69,53,244,0.48)',
                        'chart_data_bar_border_color' => 'rgba(69,53,244,0.48)',
                        'chart_data_bar_border_width' => 1
                    ],
                    [
                        'chart_data_label' => esc_html__('Label #3', 'dnetor'),
                        'chart_data_set2' => '10',
                        'chart_data_bar_back_color' => 'rgba(239,239,40,0.57)',
                        'chart_data_bar_border_color' => 'rgba(239,239,40,0.57)',
                        'chart_data_bar_border_width' => 1
                    ],

                ],

                'fields' => $chartRepeter->get_controls(),
                'title_field' => '{{{ chart_data_label }}}',
                'condition' => ['chart_style' => ['doughnut', 'pie', 'polarArea']],
            ]
        );


        $this->end_controls_section();
    }

    public function section_chart_setting()
    {
        $this->start_controls_section(
            'chart_settings',
            [
                'label' => esc_html__('Settings ', 'dnetor'),
            ]
        );
        $this->add_control(
            'chart_cutout_percent',
            [
                'label' => esc_html__('Cutout Percent', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['%'],
                'range' => [
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'condition' => ['chart_style' => ['doughnut']],
            ]
        );


        // gridline options
        $this->add_control(
            'charts_grid_lines',
            [
                'label' => esc_html__('Grid Lines', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
                'condition' => ['chart_style!' => ['doughnut', 'pie', 'polarArea', 'radar']],
            ]
        );
        $this->add_control(
            'chart_grid_draw_border',
            [
                'label' => esc_html__('Draw Border', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
                'condition' => [
                    'chart_style!' => ['doughnut', 'pie', 'polarArea', 'radar'],
                    'charts_grid_lines!' => 'yes'
                ],

            ]
        );
        $this->add_control(
            'charts_grid_color',
            [
                'label' => esc_html__('Grid Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'conditions' => [
                    'relation' => 'and',
                    'terms' => [
                        [
                            'name' => 'chart_style',
                            'operator' => '!in',
                            'value' => ['doughnut', 'pie', 'polarArea']
                        ],
                        [
                            'relation' => 'or',
                            'terms' => [
                                [
                                    'name' => 'charts_grid_lines',
                                    'operator' => '==',
                                    'value' => 'yes'
                                ],
                                [
                                    'name' => 'chart_grid_draw_border',
                                    'operator' => '==',
                                    'value' => 'yes'
                                ]
                            ]
                        ]
                    ]
                ]
            ]
        );

        $this->add_control(
            'charts_show_label',
            [
                'label' => esc_html__('Enable Label', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
                'condition' => ['chart_style!' => ['doughnut', 'pie', 'polarArea', 'radar']],
            ]
        );

        $this->add_control(
            'charts_show_legend',
            [
                'label' => esc_html__('Enable Legends', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'charts_show_tooltips',
            [
                'label' => esc_html__('Show Tooltip', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'chart_height',
            [
                'label' => esc_html__('Height', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1000,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],

            ]
        );

        $this->end_controls_section();
    }

    public function section_content_style()
    {
        $this->start_controls_section(
            'section_content_style',
            [
                'label' => esc_html__('Content', 'dnetor'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => ['charts_show_legend' => 'yes']
            ]
        );

        $this->add_control(
            'chart_bar_width',
            [
                'label' => esc_html__('Bar Width', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1000,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'size' => 50,
                    'unit' => 'px',
                ],
            ]
        );

        $this->add_control(
            'charts_legend_align',
            [
                'label' => esc_html__('Position', 'dnetor'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__('Left', 'dnetor'),
                        'icon' => 'eicon-h-align-left',
                    ],
                    'top' => [
                        'title' => esc_html__('Top', 'dnetor'),
                        'icon' => 'eicon-v-align-top',
                    ],
                    'bottom' => [
                        'title' => esc_html__('Bottom', 'dnetor'),
                        'icon' => 'eicon-v-align-bottom',
                    ],
                    'right' => [
                        'title' => esc_html__('Right', 'dnetor'),
                        'icon' => 'eicon-h-align-right',
                    ],
                ],

            ]
        );

        $this->add_control(
            'charts_legend_box_width',
            [
                'label' => esc_html__('Box Width', 'dnetor'),
                'type' => Controls_Manager::NUMBER,
                'min' => 0,
                'max' => 300,
                'step' => 1,
                'condition' => ['charts_legend_point_style!' => 'yes']

            ]
        );

        $this->end_controls_section();
    }


    public function section_point_style()
    {
        $this->start_controls_section(
            'chart_section_style_point',
            [
                'label' => esc_html__('Point', 'dnetor'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => ['chart_style' => ['line', 'radar']],
            ]
        );
        $this->add_control(
            'chart_section_style_chart_point_style',
            [
                'label' => esc_html__('Point Style', 'dnetor'),
                'type' => Controls_Manager::SELECT,
                'default' => '',
                'options' => [
                    '' => esc_html__('Choose Point Style', 'dnetor'),
                    'circle' => esc_html__('Circle', 'dnetor'),
                    'cross' => esc_html__('Cross', 'dnetor'),
                    'crossRot' => esc_html__('Cross Rot', 'dnetor'),
                    'star' => esc_html__('Star', 'dnetor'),
                    'triangle' => esc_html__('Triangle', 'dnetor'),
                    'line' => esc_html__('Line', 'dnetor'),
                    'dash' => esc_html__('Dash', 'dnetor'),
                    'rect' => esc_html__('Rectangle', 'dnetor'),
                    'rectRounded' => esc_html__('Rectangle Rounded', 'dnetor'),
                    'rectRot' => esc_html__('Rectangle Rot', 'dnetor'),
                ],
                'condition' => ['chart_style' => ['line', 'radar', 'bubble']]
            ]
        );
        $this->add_control(
            'chart_point_rotation',
            [
                'label' => esc_html__('Rotation', 'dnetor'),
                'type' => Controls_Manager::NUMBER,
                'min' => -360,
            ]
        );
        $this->start_controls_tabs('chart_point');
        $this->start_controls_tab(
            'chart_point_normal',
            [
                'label' => esc_html__('Normal', 'dnetor'),
            ]
        );

        $this->add_control(
            'chart_point_radius',
            [
                'label' => esc_html__('Radius', 'dnetor'),
                'type' => Controls_Manager::NUMBER,
                'min' => 0,
            ]
        );
        $this->end_controls_tab();
        $this->start_controls_tab(
            'chart_point_hover',
            [
                'label' => esc_html__('Hover', 'dnetor'),
            ]
        );

        $this->add_control(
            'chart_point_radius_hover',
            [
                'label' => esc_html__('Radius', 'dnetor'),
                'type' => Controls_Manager::NUMBER,
                'min' => 0,
            ]
        );
        $this->end_controls_tab();
        $this->end_controls_tabs();

        $this->end_controls_section();
    }

    public function section_label_style()
    {
        $this->start_controls_section(
            'chart_section_style_label',
            [
                'label' => esc_html__('Labels', 'dnetor'),
                'tab' => Controls_Manager::TAB_STYLE,
                'conditions' => [
                    'relation' => 'and',
                    'terms' => [
                        [
                            'name' => 'chart_style',
                            'operator' => '!in',
                            'value' => ['doughnut', 'pie', 'polarArea', 'radar']
                        ],
                        [
                            'name' => 'charts_show_label',
                            'operator' => '==',
                            'value' => 'yes'
                        ]
                    ]
                ]
            ]
        );
        $this->add_control(
            'charts_label_font_color',
            [
                'label' => esc_html__('Font Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,

            ]
        );
        $this->add_control(
            'charts_label_font_size',
            [
                'label' => esc_html__('Font Size', 'dnetor'),
                'type' => Controls_Manager::NUMBER,
                'min' => 0,
                'max' => 100,
                'step' => 1,


            ]
        );

        $this->add_control(
            'charts_label_padding',
            [
                'label' => esc_html__('Padding', 'dnetor'),
                'type' => Controls_Manager::NUMBER,
                'min' => 0,
                'max' => 60,
                'step' => 1,

            ]
        );

        $this->end_controls_section();


        $this->start_controls_section(
            'chart_section_style_tooltip',
            [
                'label' => esc_html__('Tooltip', 'dnetor'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => ['charts_show_tooltips' => 'yes']
            ]
        );
        $this->add_control(
            'charts_tooltips_back_color',
            [
                'label' => esc_html__('Background Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,

            ]
        );
        $this->add_control(
            'charts_tooltips_title_font_color',
            [
                'label' => esc_html__('Title Font Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,

            ]
        );
        $this->add_control(
            'charts_tooltips_title_font_size',
            [
                'label' => esc_html__('Title Font Size', 'dnetor'),
                'type' => Controls_Manager::NUMBER,
                'min' => 0,
                'max' => 100,
                'step' => 1,


            ]
        );

        $this->add_control(
            'charts_tooltips_body_font_color',
            [
                'label' => esc_html__('Body Font Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,

            ]
        );
        $this->add_control(
            'charts_tooltips_body_font_size',
            [
                'label' => esc_html__('Body Font Size', 'dnetor'),
                'type' => Controls_Manager::NUMBER,
                'min' => 0,
                'max' => 100,
                'step' => 1,

            ]
        );

        $this->end_controls_section();
    }

    public function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('chart', $settings);
    }
}
