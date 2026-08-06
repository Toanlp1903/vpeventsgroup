<?php

namespace Dnetor\Widgets;

use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Border;
use \Elementor\Group_Control_Typography;
use \Elementor\Group_Control_Background;
use \Elementor\Repeater;

class Progress extends DnetorWidgetBase
{
	public function get_name()
	{
		return 'dnetor-progress';
	}

	public function get_title()
	{
		return esc_html__('Progress', 'dnetor');
	}

	public function get_icon()
	{
		return 'dnetor-badge eicon-skill-bar';
	}

	public function get_keywords()
	{
		return array('progress', 'dnetor', 'dnetor progress');
	}

	public function get_style_depends()
	{
		return [DEVNEX_PLUGIN_PREFIX . 'progress'];
	}

	public function get_script_depends()
	{
		return array(DEVNEX_PLUGIN_PREFIX . 'progress');
	}

	protected function register_controls()
	{
		$this->section_content();
		$this->section_style_progess();
		$this->section_style_fill();
	}

	private function section_content()
	{

		$this->start_controls_section('settings_section', [
			'label' => esc_html__('Progress', 'dnetor'),
		]);

		$this->add_control(
			'layout',
			[
				'label'     => esc_html__('Layout', 'dnetor'),
				'type'      => Controls_Manager::SELECT,
				'default'   => '01',
				'options'   => [
					'01' => esc_html__('Layout 01', 'dnetor'),
				],
			]
		);

		$this->add_control(
			'display_value',
			[
				'label'        => esc_html__('Display Value', 'dnetor'),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__('Show', 'dnetor'),
				'label_off'    => esc_html__('Hide', 'dnetor'),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'item_label',
			[
				'label'       => esc_html__('Label', 'dnetor'),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [
					'active' => true,
				],
				'label_block' => true,
				'placeholder' => esc_html__('UI/UX', 'dnetor'),
				'default'     => esc_html__('UI/UX', 'dnetor'),
			]
		);


		$repeater->add_control(
			'multiple_bar_value',
			[
				'label' => esc_html__('Value', 'dnetor'),
				'type'  => Controls_Manager::NUMBER,
				'min'   => 0,
				'max'   => 100,
				'step'  => 5,
			]
		);

		$repeater->add_control(
			'bar_speed',
			[
				'label' => esc_html__('Speed (milliseconds)', 'dnetor'),
				'type'  => Controls_Manager::NUMBER,
			]
		);


		$repeater->add_control(
			'label_switcher',
			[
				'label'        => esc_html__('Custom Color', 'dnetor'),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__('Show', 'dnetor'),
				'label_off'    => esc_html__('Hide', 'dnetor'),
				'return_value' => 'yes',
				'default'      => '',
				'description'  => esc_html__('Please enable if you want to customize color', 'dnetor'),
				'separator'    => 'before',
			]
		);


		$repeater->add_control(
			'value_item_color',
			[
				'label'     => esc_html__('Color', 'dnetor'),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} {{CURRENT_ITEM}} .dnetor-progress-value' => 'color: {{VALUE}}'
				],
				'condition' => [
					'label_switcher' => 'yes'
				],
			]
		);

		$repeater->add_control(
			'value_item_bg_color',
			[
				'label'     => esc_html__('Background Color', 'dnetor'),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} {{CURRENT_ITEM}} .progress' => 'background-color: {{VALUE}}'
				],
				'condition' => [
					'label_switcher' => 'yes'
				],
			]
		);

		$repeater->add_control(
			'fill_item_bg_color',
			[
				'label'     => esc_html__('Fill Color', 'dnetor'),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} {{CURRENT_ITEM}}' => 'background-color: {{VALUE}}'
				],
				'condition' => [
					'label_switcher' => 'yes'
				],
			]
		);

		$repeater->add_control(
			'value_arrow_item_color',
			[
				'label'     => esc_html__('Arrows Color', 'dnetor'),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} {{CURRENT_ITEM}} .dnetor-progress-value:after' => 'border-top-color: {{VALUE}};border-bottom-color: {{VALUE}};',
				],
				'condition' => [
					'label_switcher' => 'yes'
				],
			]
		);


		$this->add_control(
			'bar_multiple',
			[
				'label'   => esc_html__('Label', 'dnetor'),
				'type'    => Controls_Manager::REPEATER,
				'default' => [
					[
						'item_label'              => esc_html__('WordPress', 'dnetor'),
						'progress_lable_color'    => '#6ec1e2',
						'multiple_bar_value' 			=> 70,
						'bar_speed'          	 		=> '1000',
					],
					[
						'item_label'              => esc_html__('Laravel', 'dnetor'),
						'multiple_bar_value' 			=> 80,
						'progress_lable_color'    => '#28a743',
						'bar_speed'           		=> '1500',
					],
					[
						'multiple_bar_value' 			=> 90,
						'item_label'              => esc_html__('Symfony', 'dnetor'),
						'progress_lable_color'    => '#17a2b7',
						'bar_speed'           		=> '2000',
					]
				],
				'fields'  => $repeater->get_controls(),
			]
		);

		$this->end_controls_section();
	}

	private function section_style_progess()
	{
		$this->start_controls_section(
			'section_progress-style',
			[
				'label' => esc_html__('Progress', 'dnetor'),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'align_content',
			[
				'label'        => esc_html__('Alignment', 'dnetor'),
				'type'         => Controls_Manager::CHOOSE,
				'options'      => dnetor_get_text_align(),
				'prefix_class' => 'elementor%s-align-',
				'default'      => '',
			]
		);

		$this->add_responsive_control(
			'bar_spacing',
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
					'{{WRAPPER}} .dnetor-progress-content + .dnetor-progress-content' => 'margin-top: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'background_color',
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
			'height',
			[
				'label'     => esc_html__('Height', 'dnetor'),
				'type'      => Controls_Manager::SLIDER,
				'selectors' => [
					'{{WRAPPER}} .progress' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'border_radius',
			[
				'label'      => esc_html__('Border Radius', 'dnetor'),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => ['px', '%'],
				'selectors'  => [
					'{{WRAPPER}} .progress' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_section();
	}

	private function section_style_fill()
	{

		$this->start_controls_section(
			'fill_progress-style',
			[
				'label' => esc_html__('Fill', 'dnetor'),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'fill_background_color',
			[
				'label'     => esc_html__('Background Color', 'dnetor'),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .progress .progress-bar' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'lable_heading',
			[
				'label'     => esc_html__('Label', 'dnetor'),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'label_spacing',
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
					'{{WRAPPER}} .dnetor-progress-label' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'label_typography',
				'selector' => '{{WRAPPER}} .dnetor-progress-label',
			]
		);

		$this->add_control(
			'label_color',
			[
				'label'     => esc_html__('Text Color', 'dnetor'),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .dnetor-progress-label' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'value_heading',
			[
				'label'     => esc_html__('Value', 'dnetor'),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => [
					'display_value' => 'yes'
				],
			]
		);

		$this->add_control(
			'value_arrow_switcher',
			[
				'label'        => esc_html__('Value Arrows', 'dnetor'),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__('Show', 'dnetor'),
				'label_off'    => esc_html__('Hide', 'dnetor'),
				'return_value' => 'yes',
				'default'      => '',
				'selectors'    => [
					'{{WRAPPER}} .dnetor-progress-value::after' => 'content:"";',
				],
			]
		);

		$this->add_control(
			'value_arrow_color',
			[
				'label'     => esc_html__('Color', 'dnetor'),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .dnetor-progress-value:after' => 'border-top-color: {{VALUE}};',
				],
				'conditions' => [
					'relation' => 'and',
					'terms'    => [
						[
							'name'     => 'value_arrow_switcher',
							'operator' => '=',
							'value'    => 'yes'
						],
						[
							'name'     => 'display_value',
							'operator' => '==',
							'value'    => 'yes'
						]
					]
				],
			]
		);

		$this->add_responsive_control(
			'value_arrow_size',
			[
				'label'      => esc_html__('Size', 'dnetor'),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => ['px'],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .dnetor-progress-value:after' => 'border-left-width: {{SIZE}}{{UNIT}};border-right-width: {{SIZE}}{{UNIT}};',
				],
				'separator'    => 'after',
				'conditions' => [
					'relation' => 'and',
					'terms'    => [
						[
							'name'     => 'value_arrow_switcher',
							'operator' => '=',
							'value'    => 'yes'
						],
						[
							'name'     => 'display_value',
							'operator' => '==',
							'value'    => 'yes'
						]
					]
				],
			]
		);

		$this->add_responsive_control(
			'value_spacing',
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
					'{{WRAPPER}} .dnetor-progress-value' => 'top: -{{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'value_size',
			[
				'label'     => esc_html__('Icon Size', 'dnetor'),
				'type'      => Controls_Manager::SLIDER,
				'default'   => [
					'size' => '',
				],
				'range'     => [
					'px' => [
						'min' => 6,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .dnetor-progress-value' => 'font-size: {{SIZE}}{{UNIT}};',
				],
				'condition' => [
					'display_value' => 'yes'
				],
			]
		);

		$this->add_control(
			'value_color',
			[
				'label'     => esc_html__('Color', 'dnetor'),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .dnetor-progress-value' => 'color: {{VALUE}};',
				],
				'condition' => [
					'display_value' => 'yes'
				],
			]
		);

		$this->add_control(
			'background_value_color',
			[
				'label'     => esc_html__('Background Color', 'dnetor'),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .dnetor-progress-value' => 'background-color: {{VALUE}};',
				],
				'condition' => [
					'display_value' => 'yes'
				],
			]
		);

		$this->add_responsive_control(
			'value_border_radius',
			[
				'label'      => esc_html__('Border Radius', 'dnetor'),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%'],
				'selectors'  => [
					'{{WRAPPER}} .dnetor-progress-value' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition' => [
					'display_value' => 'yes'
				],
			]
		);

		$this->add_responsive_control(
			'value_padding',
			[
				'name'       => 'progressbar_items_padding',
				'label'      => esc_html__('Padding', 'dnetor'),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%', 'em'],
				'selectors'  => [
					'{{WRAPPER}} .dnetor-progress-value' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition' => [
					'display_value' => 'yes'
				],
			]
		);

		$this->add_responsive_control(
			'value_margin',
			[
				'name'       => 'progressbar_items_margin',
				'label'      => esc_html__('Margin', 'dnetor'),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%', 'em'],
				'selectors'  => [
					'{{WRAPPER}} .dnetor-progress-value' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition' => [
					'display_value' => 'yes'
				],
			]
		);

		$this->end_controls_section();
	}

	public function render()
	{
		$settings = $this->get_settings_for_display();
		$this->get_render_template('progress', $settings);
	}
}
