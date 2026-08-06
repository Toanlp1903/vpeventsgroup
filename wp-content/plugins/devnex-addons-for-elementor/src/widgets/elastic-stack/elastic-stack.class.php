<?php

namespace Dnetor\Widgets;

use Dnetor\Widgets\DnetorWidgetBase;
use Dnetor\Controls\Groups\TextGradient;

use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Image_Size;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Utils;

final class ElasticStack extends DnetorWidgetBase
{

	/**
	 * Retrieves the name of the function.
	 *
	 * @return string The name of the function.
	 */
	public function get_name()
	{
		return 'dnetor-elastic-stack';
	}

	/**
	 * Retrieves the title of the testimonials.
	 *
	 * @return string The title of the testimonials.
	 */
	public function get_title()
	{
		return esc_html__('Elastic Stack', 'dnetor-elementor');
	}

	/**
	 * Retrieves the icon part for the given function.
	 *
	 * @return string The icon part.
	 */

	function get_icon()
	{
		return 'dnetor-badge eicon-parallax';
	}

	/**
	 * Get the keywords.
	 *
	 * @return array The keywords.
	 */
	public function get_keywords()
	{
		return ['dnetor', 'elastic'];
	}

	/**
	 * Retrieves the script dependencies for the PHP function.
	 *
	 * @return array The script dependencies.
	 */
	public function get_script_depends()
	{

		return ['modernizr', 'draggabilly', 'elastic-stack', DEVNEX_PLUGIN_PREFIX . 'elastic-stack'];
	}

	public function get_style_depends()
	{
		return [DEVNEX_PLUGIN_PREFIX . 'elastic-stack'];
	}

	/**
	 * Register the controls for the class.
	 *
	 * @return void
	 */
	protected function register_controls()
	{
		$this->add_content_section();
		$this->style_content_section();
		$this->style_navigation_section();
	}

	/**
	 * Adds a carousel section to the elementor controls.
	 *
	 * @throws Some_Exception_Class description of exception
	 * @return Some_Return_Value
	 */
	private function add_content_section()
	{
		$this->start_controls_section('content_section', [
			'label' => esc_html__('Content', 'dnetor-elementor'),
		]);


		$repeater = new Repeater();

		$repeater->add_control(
			'content_heading',
			[
				'label' => esc_html__('Content', 'dnetor'),
				'type' => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$repeater->add_control('title', [
			'label' => esc_html__('Title', 'dnetor'),
			'type' => Controls_Manager::TEXT,
			'dynamic' => [
				'active' => true,
			],
			'default' => esc_html__('This is title', 'dnetor'),
		]);

		$repeater->add_control(
			'description',
			[
				'label' => esc_html__('Description', 'dnetor'),
				'type' => Controls_Manager::TEXTAREA,
				'dynamic' => [
					'active' => true,
				],
				'rows' => 10,
			]
		);

		$repeater->add_control(
			'button_heading',
			[
				'label' => esc_html__('Button', 'dnetor'),
				'type' => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
		$repeater->add_control(
			'button_text',
			[
				'label' => esc_html__('Button Text', 'dnetor'),
				'type' => Controls_Manager::TEXT,
				'dynamic' => [
					'active' => true,
				],
				'label_block' => true,
				'default' => esc_html__('Click Here', 'dnetor'),
			]
		);

		$repeater->add_control(
			'button_link',
			[
				'label' => esc_html__('Button Link', 'dnetor'),
				'type' => Controls_Manager::URL,
				'dynamic' => [
					'active' => true,
				],
				'placeholder' => esc_html__('https://your-link.com', 'dnetor'),
			]
		);

		$repeater->add_control(
			'image_heading',
			[
				'label' => esc_html__('Image', 'dnetor'),
				'type' => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$repeater->add_control('image', [
			'label'   => esc_html__('Choose Image', 'dnetor-elementor'),
			'type'    => Controls_Manager::MEDIA,
			'dynamic' => [
				'active' => true,
			],
			'default' => [
				'url' => Utils::get_placeholder_image_src(),
			],
		]);

		$repeater->add_group_control(
			Group_Control_Image_Size::get_type(),
			[
				'name' => 'image_size',
				'default' => 'full',
				'condition' => [
					'image[url]!' => '',
				],
			]
		);

		$this->add_control('items', [
			'label'       => esc_html__('Items', 'dnetor-elementor'),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $repeater->get_controls(),
			'default'     => [
				[
					'title' => esc_html__('Project Manager', 'dnetor-elementor'),
					'button_text' => esc_html__('Explore More', 'dnetor-elementor'),
					'description' => esc_html__('Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut.', 'dnetor-elementor'),
				],
				[
					'title' => esc_html__('Deadline Reminders', 'dnetor-elementor'),
					'button_text' => esc_html__('Explore More', 'dnetor-elementor'),
					'description' => esc_html__('Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut.', 'dnetor-elementor'),
				],
				[
					'title' => esc_html__('Task Rescheduling', 'dnetor-elementor'),
					'button_text' => esc_html__('Explore More', 'dnetor-elementor'),
					'description' => esc_html__('Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut.', 'dnetor-elementor'),
				]
			],
			'title_field' => '{{{ title }}}',
		]);

		$this->end_controls_section();
	}

	private function style_content_section()
	{
		$this->start_controls_section(
			'section_style_content',
			[
				'label' => esc_html__('Content', 'dnetor'),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'content_padding',
			[
				'label' => esc_html__('Padding', 'dnetor'),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%', 'em'],
				'selectors' => [
					'{{WRAPPER}} .grid-item-inner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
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

		$this->add_responsive_control(
			'title_spacing',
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
					'{{WRAPPER}} .dnetor-elastic-stack-title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'title_color',
			[
				'label' => esc_html__('Color', 'dnetor'),
				'type' => Controls_Manager::COLOR,
				'default' => '',
				'selectors' => [
					'{{WRAPPER}} .dnetor-elastic-stack-title' => 'color: {{VALUE}};',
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
					'{{WRAPPER}} .dnetor-elastic-stack-title:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'selector' => '{{WRAPPER}} .dnetor-elastic-stack-title, {{WRAPPER}} .dnetor-elastic-stack-title a',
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
					'{{WRAPPER}} .dnetor-elastic-stack-description' => 'margin-bottom: {{SIZE}}{{UNIT}};',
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
					'{{WRAPPER}} .dnetor-elastic-stack-description' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'description_typography',
				'selector' => '{{WRAPPER}} .dnetor-elastic-stack-description',
			]
		);

		$this->add_control(
			'button_heading',
			[
				'label' => esc_html__('Button', 'dnetor'),
				'type' => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'button_typography',
				'selector' => '{{WRAPPER}} .dnetor-elastic-stack-btn',
			]
		);

		$this->add_responsive_control(
			'button_margin',
			[
				'label' => esc_html__('Margin', 'dnetor'),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%', 'em'],
				'selectors' => [
					'{{WRAPPER}} .dnetor-elastic-stack-btn' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'button_pading',
			[
				'label' => esc_html__('Margin', 'dnetor'),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%', 'em'],
				'selectors' => [
					'{{WRAPPER}} .dnetor-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs(
			'button_color'
		);

		$this->start_controls_tab(
			'button_normal',
			[
				'label' => esc_html__('Normal', 'dnetor'),
			]
		);

		$this->add_control(
			'button_color_normal',
			[
				'label' => esc_html__('Color', 'dnetor'),
				'type' => Controls_Manager::COLOR,
				'default' => '',
				'selectors' => [
					'{{WRAPPER}} .dnetor-btn-text' => 'color: {{VALUE}} !important;',
				],
			]
		);

		$this->add_control(
			'button_background_color',
			[
				'label' => esc_html__('Background Color', 'dnetor'),
				'type' => Controls_Manager::COLOR,
				'default' => '',
				'selectors' => [
					'{{WRAPPER}} .dnetor-btn' => 'background-color: {{VALUE}} !important;',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'button_hover',
			[
				'label' => esc_html__('Hover', 'dnetor'),
			]
		);

		$this->add_control(
			'button_color_hover',
			[
				'label' => esc_html__('Color', 'dnetor'),
				'type' => Controls_Manager::COLOR,
				'default' => '',
				'selectors' => [
					'{{WRAPPER}} .dnetor-btn:hover .dnetor-btn-text' => 'color: {{VALUE}} !important;',
				],
			]
		);
		$this->add_control(
			'button_background_color_hover',
			[
				'label' => esc_html__('Background Color', 'dnetor'),
				'type' => Controls_Manager::COLOR,
				'default' => '',
				'selectors' => [
					'{{WRAPPER}} .dnetor-btn:hover' => 'background-color: {{VALUE}} !important;',
				],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->end_controls_section();
	}


	function style_navigation_section()
	{

		$this->start_controls_section(
			'navigation_arrows_style',
			[
				'label'     => esc_html__('Navigation', 'dnetor'),
				'tab'       => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'navigation_width',
			[
				'label' => esc_html__('Size', 'dnetor'),
				'type' => Controls_Manager::SLIDER,
				'size_units' => ['px'],
				'range' => [
					'px' => [
						'min' => 1,
						'max' => 200,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .elastic-stack-button' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],

			]
		);

		$this->add_responsive_control(
			'navigation_padding',
			[
				'label' => esc_html__('Padding', 'dnetor'),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em'],
				'selectors' => [
					'{{WRAPPER}} .elastic-stack-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'navigation_previuos_icon',
			[
				'label' => esc_html__('Previuos Icon', 'dnetor'),
				'type' => Controls_Manager::ICONS,
				'label_block' => true,
				'default' => [
					'value' => 'fas fa-chevron-left',
					'library' => 'fa-solid',
				],
			]
		);

		$this->add_control(
			'navigation_next_icon',
			[
				'label' => esc_html__('Next Icon', 'dnetor'),
				'type' => Controls_Manager::ICONS,
				'label_block' => true,
				'default' => [
					'value' => 'fas fa-chevron-right',
					'library' => 'fa-solid',
				],
			]
		);

		$this->start_controls_tabs(
			'arrows_tabs'
		);

		$this->start_controls_tab(
			'arrows_normal_tab',
			[
				'label' => esc_html__('Normal', 'dnetor'),
			]
		);
		$this->add_control(
			'arrow_color',
			[
				'label'     => esc_html__('Color', 'dnetor'),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .elastic-stack-button' => 'color: {{VALUE}} !important',
					'{{WRAPPER}} .elastic-stack-button svg' => 'fill: {{VALUE}} !important',
				],
			]
		);
		$this->add_control(
			'arrow_background',
			[
				'label'    => esc_html__('Background Color', 'dnetor'),
				'type'      => Controls_Manager::COLOR,
				'types'    => ['classic', 'gradient'],
				'selectors' => [
					'{{WRAPPER}} .elastic-stack-button' => 'background-color: {{VALUE}} !important',
				]
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'arrow_border',
				'label'    => esc_html__('Border', 'dnetor'),
				'selector' => '{{WRAPPER}} .custom-navigation',
			]
		);
		$this->end_controls_tab();

		$this->start_controls_tab(
			'slider_arrows_hover_tab',
			[
				'label' => esc_html__('Hover', 'dnetor'),
			]
		);
		$this->add_control(
			'arrow_hover_color',
			[
				'label'     => esc_html__('Color', 'dnetor'),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .elastic-stack-button:hover' => 'color: {{VALUE}} !important;',
					'{{WRAPPER}} .elastic-stack-button:hover svg' => 'fill: {{VALUE}} !important;',
				],

			]
		);
		$this->add_control(
			'arrow_background_hover',
			[
				'label'    => esc_html__('Background Color', 'dnetor'),
				'type'      => Controls_Manager::COLOR,
				'types'    => ['classic', 'gradient'],
				'selectors' => [
					'{{WRAPPER}} .elastic-stack-button:hover' => 'background-color: {{VALUE}} !important'
				]
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'arrow_border_hover',
				'label'    => esc_html__('Border', 'dnetor'),
				'selector' => '{{WRAPPER}} .elastic-stack-button:hover'
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}


	protected function render()
	{
		$settings = $this->get_settings_for_display();
		$this->get_render_template('elastic-stack', $settings);
	}
}
