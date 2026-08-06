<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Repeater;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Box_Shadow;

class ToggleSwitch extends DnetorWidgetBase
{
	public function get_name()
	{
		return 'dnetor-toggle-switch';
	}

	public function get_title()
	{
		return esc_html__('Toggle switch', 'dnetor');
	}

	public function get_icon()
	{
		return 'dnetor-badge eicon-tabs';
	}

	public function get_style_depends()
	{
		return [DEVNEX_PLUGIN_PREFIX . 'toggle-switch'];
	}

	public function get_script_depends()
	{
		return [DEVNEX_PLUGIN_PREFIX . 'toggle-switch'];
	}

	protected function register_controls()
	{
		$this->section_content();
		$this->section_content_first();
		$this->section_content_last();
		$this->section_style();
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
				],
			]
		);

		$this->add_control(
			"description",
			[
				'label' => esc_html__('Description', 'dnetor'),
				'type' => Controls_Manager::TEXT,
				'default' => '',
			]
		);

		$this->end_controls_section();
	}

	private function section_content_first()
	{
		$this->start_controls_section(
			'section_content_first',
			[
				'label' => esc_html__('Monthly', 'dnetor'),
			]
		);

		$this->add_control(
			"first_heading",
			[
				'label' => esc_html__('Heading', 'dnetor'),
				'type' => Controls_Manager::TEXT,
				'default' => esc_html('Monthly', 'dnetor'),
			]
		);

		$this->add_control(
			"first_type",
			[
				'label'       => esc_html__('Type', 'dnetor'),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'content',
				'label_block' => false,
				'options'     => [
					'content'  => esc_html__('Content', 'dnetor'),
					'template' => esc_html__('Saved Template', 'dnetor'),
				],
			]
		);

		$this->add_control(
			'first_template',
			[
				'label'     => esc_html__('Choose Template', 'dnetor'),
				'type'      => Controls_Manager::SELECT,
				'options'   => dnetor_get_page_templates(),
				'condition' => [
					'first_type' => 'template'
				]
			]
		);

		$this->add_control(
			'first_content',
			[
				'label'       => esc_html__('Content', 'dnetor'),
				'type'        => Controls_Manager::WYSIWYG,
				'default'     => esc_html__('Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. '),
				'placeholder' => esc_html__('Type your content here', 'dnetor'),
				'condition'   => [
					'first_type' => 'content'
				]
			]
		);

		$this->end_controls_section();
	}

	private function section_content_last()
	{
		$this->start_controls_section(
			'section_content_last',
			[
				'label' => esc_html__('Yearly', 'dnetor'),
			]
		);

		$this->add_control(
			"last_heading",
			[
				'label' => esc_html__('Heading', 'dnetor'),
				'type'        => Controls_Manager::TEXT,
				'default' => esc_html('Yearly', 'dnetor'),
			]
		);

		$this->add_control(
			"last_type",
			[
				'label'       => esc_html__('Type', 'dnetor'),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'content',
				'label_block' => false,
				'options'     => [
					'content'  => esc_html__('Content', 'dnetor'),
					'template' => esc_html__('Saved Template', 'dnetor'),
				],
			]
		);

		$this->add_control(
			'last_template',
			[
				'label'     => esc_html__('Choose Template', 'dnetor'),
				'type'      => Controls_Manager::SELECT,
				'options'   => dnetor_get_page_templates(),
				'condition' => [
					'last_type' => 'template'
				]
			]
		);

		$this->add_control(
			'last_content',
			[
				'label'       => esc_html__('Content', 'dnetor'),
				'type'        => Controls_Manager::WYSIWYG,
				'default'     => esc_html__('Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. '),
				'placeholder' => esc_html__('Type your content here', 'dnetor'),
				'condition'   => [
					'last_type' => 'content'
				]
			]
		);

		$this->end_controls_section();
	}

	private function section_style()
	{
		$this->section_toggle_style();
		$this->section_label_style();
		$this->section_content_style();
	}

	private function section_toggle_style()
	{
		$this->start_controls_section(
			'section_toggle_style',
			[
				'label'     => esc_html__('Toggle', 'dnetor'),
				'tab'       => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'distance_to_border',
			[
				'label'     => esc_html__('Distance To Border', 'dnetor'),
				'type'      => Controls_Manager::SLIDER,
				'size_units' => ['px'],
				'range'     => [
					'px' => [
						'min' => 0,
						'max' => 200,
					],
				],
				'selectors' => [
					"{{WRAPPER}} .dnetor-toggle-switch" => '--distance_to_border: {{SIZE}}{{UNIT}};--distance_to_border_var:{{SIZE}}'
				],
			]
		);

		$this->start_controls_tabs(
			'toggle_size_tabss'
		);

		$this->start_controls_tab(
			'size_dot',
			[
				'label' => esc_html__('Dot', 'dnetor'),
			]
		);

		$this->add_responsive_control(
			'dot_width',
			[
				'label'     => esc_html__('Width', 'dnetor'),
				'type'      => Controls_Manager::SLIDER,
				'size_units' => ['px'],
				'range'     => [
					'px' => [
						'min' => 10,
						'max' => 200,
					],
				],
				'selectors' => [
					"{{WRAPPER}} .dnetor-toggle-switch" => '--dot_width: {{SIZE}}{{UNIT}};--dot_width_var:{{SIZE}}'
				],
			]
		);

		$this->add_responsive_control(
			'dot_height',
			[
				'label'     => esc_html__('Height', 'dnetor'),
				'type'      => Controls_Manager::SLIDER,
				'size_units' => ['px'],
				'range'     => [
					'px' => [
						'min' => 10,
						'max' => 100,
					],
				],
				'selectors' => [
					"{{WRAPPER}} .dnetor-toggle-switch" => '--dot_height: {{SIZE}}{{UNIT}};'
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'size_wrap',
			[
				'label' => esc_html__('Wrap', 'dnetor'),
			]
		);
		$this->add_responsive_control(
			'wrap_width',
			[
				'label'     => esc_html__('Width', 'dnetor'),
				'type'      => Controls_Manager::SLIDER,
				'size_units' => ['px'],
				'range'     => [
					'px' => [
						'min' => 10,
						'max' => 500,
					],
				],
				'selectors' => [
					"{{WRAPPER}} .dnetor-toggle-switch" => '--wrap_width: {{SIZE}}{{UNIT}};--wrap_width_var: {{SIZE}};'
				],
			]
		);
		$this->add_responsive_control(
			'wrap_height',
			[
				'label'     => esc_html__('Height', 'dnetor'),
				'type'      => Controls_Manager::SLIDER,
				'size_units' => ['px'],
				'range'     => [
					'px' => [
						'min' => 10,
						'max' => 100,
					],
				],
				'selectors' => [
					"{{WRAPPER}} .dnetor-toggle-switch" => '--wrap_height: {{SIZE}}{{UNIT}};'
				],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->start_controls_tabs(
			'toggle_style_tabss'
		);

		$this->start_controls_tab(
			'style_normal',
			[
				'label' => esc_html__('Normal', 'dnetor'),
			]
		);

        $this->add_responsive_control(
            'text_color',
            [
                'label'     => esc_html__('Text Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-toggle-switch' => '--color_label_normal: {{VALUE}}',
                ],
                'condition' => [
                    'layout' => 'layout-02'
                ]
            ]
        );

		$this->add_responsive_control(
			'background_color',
			[
				'label'     => esc_html__('Background Color', 'dnetor'),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .dnetor-toggle-switch-checkbox' => 'background-color: {{VALUE}};',
				],
                'condition' => [
                    'layout' => 'layout-01'
                ]
			]
		);

        $this->add_responsive_control(
            'dot_color',
            [
                'label'     => esc_html__('Dot Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-toggle-switch-checkbox::before' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} .dnetor-toggle-slider::before' => 'background-color: {{VALUE}};',
                ],
            ]
        );

		$this->end_controls_tab();

		$this->start_controls_tab(
			'style_active',
			[
				'label' => esc_html__('Active', 'dnetor'),
			]
		);

		$this->add_responsive_control(
			'text_color_active',
			[
				'label'     => esc_html__('Text Color', 'dnetor'),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .dnetor-toggle-switch' => '--color_label_active: {{VALUE}}',
				],

			]
		);

        $this->add_responsive_control(
            'dot_color_active',
            [
                'label'     => esc_html__('Dot Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-toggle-switch-checkbox:checked::before' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} .dnetor-toggle-switch-checkbox:checked + .dnetor-toggle-slider::before' => 'background-color: {{VALUE}};',
                ],
            ]
        );

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	private function section_label_style()
	{
		$this->start_controls_section(
			'section_label_style',
			[
				'label'     => esc_html__('Label', 'dnetor'),
				'tab'       => Controls_Manager::TAB_STYLE,
			]
		);

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'label_typography',
                'selector' => '{{WRAPPER}} .dnetor-toggle-switch-header',
            ]
        );

		$this->add_responsive_control(
			'spacing',
			[
				'label'      => esc_html__('Spacing', 'dnetor'),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => ['px'],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 250,
					],
				],
				'default' => [
					'size' => 20,
				],
				'selectors'  => [
					'{{WRAPPER}} .dnetor-toggle-switch-header' => 'gap: {{SIZE}}{{UNIT}}',
				],
				'condition' => ['layout' => 'layout-01']
			]
		);

		$this->add_responsive_control(
			'label_left_spacing',
			[
				'label'      => esc_html__('Left Spacing', 'dnetor'),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => ['px'],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 250,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .dnetor-toggle-switch-first' => 'left: {{SIZE}}{{UNIT}}',
				],
				'condition' => ['layout' => 'layout-02']
			]
		);

		$this->add_responsive_control(
			'label_right_spacing',
			[
				'label'      => esc_html__('Right Spacing', 'dnetor'),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => ['px'],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 250,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .dnetor-toggle-switch-last' => 'right: {{SIZE}}{{UNIT}}',
				],
				'condition' => ['layout' => 'layout-02']
			]
		);

		$this->end_controls_section();
	}

	private function section_content_style()
	{
		$this->start_controls_section(
			'section_content_style',
			[
				'label' => esc_html__('Content', 'dnetor'),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'tab_content_typography',
				'selector' => '{{WRAPPER}} .dnetor-toggle-content',
			]
		);

		$this->add_responsive_control(
			'tab_content_color',
			[
				'label'     => esc_html__('Color', 'dnetor'),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .dnetor-toggle-content' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_responsive_control(
			'tab_content_background_color',
			[
				'label'      => esc_html__('Background Color', 'dnetor'),
				'type'       => Controls_Manager::COLOR,
				'selectors'  => [
					'{{WRAPPER}} .dnetor-toggle-content' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'      => 'tab_content_border',
				'label'     => esc_html__('Border', 'dnetor'),
				'selector'  => '{{WRAPPER}} .dnetor-toggle-content',
			]
		);

		$this->add_control(
			'tab_content_border_radius',
			[
				'label' => esc_html__('Border Radius', 'dnetor'),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%'],
				'selectors' => [
					'{{WRAPPER}} .dnetor-toggle-content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'tab_content_padding',
			[
				'label'      => esc_html__('Padding', 'dnetor'),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%'],
				'selectors'  => [
					'{{WRAPPER}} .dnetor-toggle-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	public function render()
	{
		$settings = $this->get_settings_for_display();
		$this->get_render_template('toggle-switch', $settings);
	}
}
