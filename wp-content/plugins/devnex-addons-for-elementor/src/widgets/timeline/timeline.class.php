<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Repeater;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Box_Shadow;

class TimeLine extends DnetorWidgetBase
{
	public function get_name()
	{
		return 'dnetor-timeline';
	}

	public function get_title()
	{
		return esc_html__('Timeline', 'dnetor');
	}

	public function get_icon()
	{
		return 'dnetor-badge eicon-time-line';
	}


	public function get_keywords()
	{
		return array('timeline', 'dnetor', 'dnetor timeline');
	}

	public function get_style_depends()
	{
		return [DEVNEX_PLUGIN_PREFIX . 'timeline'];
	}

	protected function register_controls()
	{
		$this->section_content();
		$this->section_style();
	}

	private function section_content()
	{
		$this->start_controls_section('timeline_content_section', [
			'label' => esc_html__('Content', 'dnetor'),
			'tab'   => Controls_Manager::TAB_CONTENT,
		]);

		$this->add_control(
			'style',
			[
				'label'   => esc_html__('Style', 'dnetor'),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'01' => esc_html__('Style 01', 'dnetor'),
					'02' => esc_html__('Style 02', 'dnetor'),
				],
				'default' => '01',
			]
		);

		$this->add_control(
			'dot_position',
			[
				'label'   => esc_html__('Dot Position', 'dnetor'),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'top' => esc_html__('Top', 'dnetor'),
					'center' => esc_html__('Center', 'dnetor'),
					'bottom' => esc_html__('Bottom', 'dnetor')
				],
				'default' => 'center',
			]
		);

		$this->add_control(
			'line_type',
			[
				'label'   => esc_html__('Line Type', 'dnetor'),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'solid' => esc_html__('Solid', 'dnetor'),
					'dashed' => esc_html__('Dashed', 'dnetor'),
				],
				'default' => 'solid',
			]
		);

		$this->add_control(
			'timeline_triangle',
			[
				'label'        => esc_html__('Triangle', 'dnetor'),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'time',
			[
				'label'   => esc_html__('Time', 'dnetor'),
				'type'    => Controls_Manager::TEXT,
				'default' => wp_kses_post(__('June<br/>2020', 'dnetor')),
			]
		);

		$repeater->add_control(
			'title',
			[
				'label' => esc_html__('Title', 'dnetor'),
				'type'  => Controls_Manager::TEXT,
			]
		);

		$repeater->add_control(
			'content_type',
			[
				'label'       => esc_html__('Content type', 'dnetor'),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'content',
				'label_block' => false,
				'options'     => [
					'content'  => esc_html__('Content', 'dnetor'),
					'template' => esc_html__('Saved Template', 'dnetor'),
				],
			]
		);

		$repeater->add_control(
			'content',
			[
				'label'   => esc_html__('Content', 'dnetor'),
				'type'    => Controls_Manager::WYSIWYG,
				'default' => esc_html__('Lorem ipsum dolor sit amet, consectetur adipis icing elit, sed do eiusmod tempor incid ut labore et dolore magna aliqua Ut enim ad min.', 'dnetor'),
				"condition" => [
					"content_type!" => "template"
				]
			]
		);

		$repeater->add_control(
			'content_template',
			[
				'label'     => esc_html__('Choose Template', 'dnetor'),
				'type'      => Controls_Manager::SELECT,
				'options'   => dnetor_get_page_templates(),
				'condition' => [
					'content_type' => 'template'
				]
			]
		);

		$repeater->add_control(
			'use_node_icon',
			[
				'label'        => esc_html__('Use node icon', 'dnetor'),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'no',
				'return_value' => 'yes',
			]
		);

		$repeater->add_control(
			'node_icon',
			[
				'label'       => esc_html__('Title Icon', 'dnetor'),
				'type'        => Controls_Manager::ICONS,
				'label_block' => true,
				'default'     => [
					'value'   => 'fas fa-check-circle',
					'library' => 'fa-solid',
				],
				'condition'   => [
					'use_node_icon' => 'yes'
				]
			]
		);

		$repeater->add_control(
			'active',
			[
				'label'        => esc_html__('Active', 'dnetor'),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
			]
		);

		$repeater->add_control(
			'to_left',
			[
				'label'        => esc_html__('To Left', 'dnetor'),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'content_list',
			[
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[
						'time'    => wp_kses_post(__('Step 1', 'dnetor')),
						'title' 	=> esc_html__('Marketing Plan'),
						'content' => esc_html__('Marketing Plan dolor sit amet, consectetur adipis icing elit, sed do eiusmod tempor incid ut labore et dolore magna aliqua Ut enim ad min.', 'dnetor'),
						'to_left' => '',
					],
					[
						'time' 		=> wp_kses_post(__('Step 2', 'dnetor')),
						'title' 	=> esc_html__('Excution'),
						'content' => esc_html__('Excution ipsum dolor sit amet, consectetur adipis icing elit, sed do eiusmod tempor incid ut labore et dolore magna aliqua Ut enim ad min.', 'dnetor'),
						'to_left' => 'yes',
					],
					[
						'time'    => wp_kses_post(__('Step 3', 'dnetor')),
						'title' 	=> esc_html__('Growth & Scale'),
						'content' => esc_html__('Lorem ipsum dolor sit amet, consectetur adipis icing elit, sed do eiusmod tempor incid ut labore et dolore magna aliqua Ut enim ad min.', 'dnetor'),
						'to_left' => '',
					]

				],
				'title_field' => '{{ time }}',
			]
		);

		$this->end_controls_section();
	}

	private function section_style()
	{
		$this->start_controls_section('card_section', [
			'label' => esc_html__('Card', 'dnetor'),
			'tab'   => Controls_Manager::TAB_STYLE,
		]);


		$this->add_responsive_control(
			'timeline_card_background',
			[
				'label'     => esc_html__('Background Color', 'dnetor'),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .timeline-card' => 'background-color: {{VALUE}};',
					'{{WRAPPER}} .item-left .timeline-triangle' => 'border-left-color: {{VALUE}};',
					'{{WRAPPER}} .item-right .timeline-triangle' => 'border-right-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'timeline_card_margin',
			[
				'label'      => esc_html__('Margin', 'dnetor'),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'selectors'  => [
					'{{WRAPPER}}  .timeline-item' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				]
			]
		);

		$this->add_responsive_control(
			'timeline_card_padding',
			[
				'label'      => esc_html__('Padding', 'dnetor'),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'selectors'  => [
					'{{WRAPPER}}  .timeline-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'tab_nav_border_radius',
			[
				'label' => esc_html__('Border Radius', 'dnetor'),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%'],
				'selectors' => [
					'{{WRAPPER}} .timeline-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section('node_section', [
			'label' => esc_html__('Timeline', 'dnetor'),
			'tab'   => Controls_Manager::TAB_STYLE,
		]);

		$this->add_control(
			'node_color',
			[
				'label'     => esc_html__('Line Color', 'dnetor'),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .timeline-icon-node' => 'color: {{VALUE}};border-color: {{VALUE}}',
					'{{WRAPPER}} .timeline-icon-node svg' => 'fill: {{VALUE}};border-color: {{VALUE}}',
					'{{WRAPPER}} .timeline-dot' => 'color: {{VALUE}};border-color: {{VALUE}};',
					'{{WRAPPER}} .time-line-dot-cricle' => 'background-color: {{VALUE}};border-color: {{VALUE}};',
					'{{WRAPPER}} .timeline-line' => '--line-backgroud-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control("line_size", [
			'label'      => esc_html__('Line Size', 'dnetor'),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => ['px'],
			'range'      => [
				'px' => [
					'min' => 0,
					'max' => 10,
				],
			],
			'default' => [
				'size' => 3,
			],
			'selectors'  => [
				'{{WRAPPER}} .timeline-line' => 'width: {{SIZE}}{{UNIT}}',
			],
		]);

		$this->add_responsive_control("node_size", [
			'label'      => esc_html__('Node Size', 'dnetor'),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => ['px'],
			'range'      => [
				'px' => [
					'min' => 0,
					'max' => 200,
				],
			],
			'default' => [
				'size' => 30,
			],
			'selectors'  => [
				'{{WRAPPER}} .timeline-icon-node' => 'font-size: {{SIZE}}{{UNIT}}',
				'{{WRAPPER}} .timeline-dot' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}',
			],
		]);

		$this->end_controls_section();

		$this->start_controls_section('title_section', [
			'label' => esc_html__('Title', 'dnetor'),
			'tab'   => Controls_Manager::TAB_STYLE,
		]);

		$this->add_control(
			'title_color',
			[
				'label'     => esc_html__('Text Color', 'dnetor'),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .timeline-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .timeline-title',
			]
		);

		$this->add_responsive_control(
			'title_margin',
			[
				'label'      => esc_html__('Margin', 'dnetor'),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'selectors'  => [
					'{{WRAPPER}}  .timeline-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'separator'  => 'before',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section('content_section', [
			'label' => esc_html__('Content', 'dnetor'),
			'tab'   => Controls_Manager::TAB_STYLE,
		]);

		$this->add_control(
			'content_color',
			[
				'label'     => esc_html__('Text Color', 'dnetor'),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .timeline-content' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'content_typography',
				'selector' => '{{WRAPPER}} .timeline-content',
			]
		);

		$this->add_responsive_control(
			'content_padding',
			[
				'label'      => esc_html__('Padding', 'dnetor'),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'selectors'  => [
					'{{WRAPPER}}  .timeline-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'content_margin',
			[
				'label'      => esc_html__('Margin', 'dnetor'),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'selectors'  => [
					'{{WRAPPER}}  .timeline-content' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section('time_section', [
			'label' => esc_html__('Time', 'dnetor'),
			'tab'   => Controls_Manager::TAB_STYLE,
		]);

		$this->add_control(
			'time_color',
			[
				'label'     => esc_html__('Text Color', 'dnetor'),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .timeline-time' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'time_typography',
				'selector' => '{{WRAPPER}} .timeline-time',
			]
		);

		$this->end_controls_section();
	}

	public function render()
	{
		$settings = $this->get_settings_for_display();
		$this->get_render_template('timeline', $settings);
	}
}
