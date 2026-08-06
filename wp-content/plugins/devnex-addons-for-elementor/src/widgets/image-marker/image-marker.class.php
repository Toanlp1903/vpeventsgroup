<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Image_Size;
use Elementor\Utils;
use Elementor\Repeater;

/**
 * DnetorImageMarker
 *
 * @package DEVNEX
 */
class ImageMarker extends DnetorWidgetBase
{
    function get_name()
    {
        return 'dnetor-image-marker';
    }

    function get_title()
    {
        return esc_html__('Image Marker', 'dnetor');
    }

    function get_icon()
    {
        return 'dnetor-badge eicon-image-hotspot';
    }

    public function get_keywords()
    {
        return ['dnetor', 'hotspot', 'image', 'image marker', 'marker'];
    }

    public function get_style_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'image-marker'];
    }

    public function get_script_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'image-marker'];
    }

    protected function register_controls()
    {
        $this->section_content();
        $this->section_content_style();
        $this->section_title_style();
        $this->section_description_style();
        $this->section_marker_style();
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
            'image',
            [
                'label'   => esc_html__('Choose Image', 'dnetor'),
                'type'    => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'thumbnail',
                'default'   => 'full',
                'separator' => 'none',
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'type_of_marker',
            [
                'label'   => esc_html__('Type', 'dnetor'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'icon',
                'options' => [
                    'icon' => esc_html__('Icon', 'dnetor'),
                    'image' => esc_html__('Image', 'dnetor'),
                    'text' => esc_html__('Text', 'dnetor'),
                ],
            ]
        );

        $repeater->add_control(
            'marker_icon',
            [
                'label'     => esc_html__('Icon', 'dnetor'),
                'type'      => Controls_Manager::ICONS,
                'default'   => [
                    'value'   => 'fas fa-map-marker-alt',
                    'library' => 'fa-solid',
                ],
                'condition' => [
                    'type_of_marker' => 'icon'
                ]
            ]
        );

        $repeater->add_control(
            'marker_image',
            [
                'label'     => esc_html__('Choose Image', 'dnetor'),
                'type'      => Controls_Manager::MEDIA,
                'dynamic'   => [
                    'active' => true,
                ],
                'default'   => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'type_of_marker' => 'image'
                ]
            ]
        );

        $repeater->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'marker_thumbnail',
                'default' => 'full',
                'condition' => [
                    'type_of_marker' => 'image'
                ]
            ]
        );

        $repeater->add_control(
            'marker_text',
            [
                'label'     => esc_html__('Text', 'dnetor'),
                'type'      => Controls_Manager::TEXT,
                'default'   => esc_html__('Marker Text', 'dnetor'),
                'condition' => [
                    'type_of_marker' => 'text'
                ]
            ]
        );

        $repeater->add_control(
            'popup_image',
            [
                'label'     => esc_html__('Choose Image', 'dnetor'),
                'type'      => Controls_Manager::MEDIA,
                'dynamic'   => [
                    'active' => true,
                ],
                'default'   => ['url' => '',],
                'separator' => 'before',
            ]
        );

        $repeater->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'popup_thumbnail',
                'default' => 'full',
            ]
        );

        $repeater->add_control(
            'marker_title',
            [
                'label'   => esc_html__('Title', 'dnetor'),
                'type'    => Controls_Manager::TEXT,
                'default' => esc_html__('Marker #1', 'dnetor'),
            ]
        );

        $repeater->add_control(
            'marker_content',
            [
                'label'   => esc_html__('Content', 'dnetor'),
                'type'    => Controls_Manager::TEXTAREA,
                'default' => esc_html__('Lorem ipsum pisaci volupt atem accusa saes ntisdumtiu loperm asaerks.', 'dnetor'),
            ]
        );

        $repeater->add_control(
            'marker_x_position',
            [
                'label'     => esc_html__('X Position', 'dnetor'),
                'type'      => Controls_Manager::SLIDER,
                'default'   => [
                    'size' => 66,
                    'unit' => '%',
                ],
                'range'     => [
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-image-marker {{CURRENT_ITEM}}' => 'left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $repeater->add_control(
            'marker_y_position',
            [
                'label'     => esc_html__('Y Position', 'dnetor'),
                'type'      => Controls_Manager::SLIDER,
                'default'   => [
                    'size' => 15,
                    'unit' => '%',
                ],
                'range'     => [
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-image-marker {{CURRENT_ITEM}}' => 'top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $repeater->add_control(
            'link',
            [
                'label'         => esc_html__('Link', 'dnetor'),
                'type'          => Controls_Manager::URL,
                'placeholder'   => esc_html__('https://your-link.com', 'dnetor'),
                'show_external' => true,
                'default'       => [
                    'url'         => '',
                    'is_external' => true,
                    'nofollow'    => true,
                ],
            ]
        );

        $this->add_control(
            'image_marker_list',
            [
                'type'        => Controls_Manager::REPEATER,
                'fields'      =>  $repeater->get_controls(),
                'default'     => [
                    [
                        'marker_title'      => esc_html__('Marker #1', 'dnetor'),
                        'marker_content'    => esc_html__('This is content marker.', 'dnetor'),
                        'marker_x_position' => ['size' => 50, 'unit' => '%',],
                        'marker_y_position' => ['size' => 50, 'unit' => '%',],
                    ],
                    [
                        'marker_title'      => esc_html__('Marker #2', 'dnetor'),
                        'marker_content'    => esc_html__('This is content marker.', 'dnetor'),
                        'marker_x_position' => ['size' => 70, 'unit' => '%',],
                        'marker_y_position' => ['size' => 30, 'unit' => '%',],
                    ],
                    [
                        'marker_title'      => esc_html__('Marker #3', 'dnetor'),
                        'marker_content'    => esc_html__('This is content marker.', 'dnetor'),
                        'marker_x_position' => ['size' => 20, 'unit' => '%',],
                        'marker_y_position' => ['size' => 20, 'unit' => '%',],
                    ]
                ],
                'title_field' => '{{{ marker_title }}}',
            ]
        );

        $this->end_controls_section();
    }

    private function section_content_style()
    {
        $this->start_controls_section(
            'section_content_style',
            [
                'label' => esc_html__('Popup Content', 'dnetor'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'content_width',
            [
                'label'      => esc_html__('Width', 'dnetor'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range'      => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 1000,
                        'step' => 1,
                    ],
                    '%'  => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-point-tooltip' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'content_popup_background',
            [
                'label' => esc_html__('Background Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-point-tooltip' => 'background-color: {{VALUE}}',
                    '{{WRAPPER}} .dnetor-point-tooltip:before' => 'border-top-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'content_popup_border',
                'label'    => esc_html__('Border', 'dnetor'),
                'selector' => '{{WRAPPER}} .dnetor-point-tooltip',
            ]
        );

        $this->add_responsive_control(
            'content_popup_border_radius',
            [
                'label'     => esc_html__('Border Radius', 'dnetor'),
                'type'      => Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-point-tooltip' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
                ],
            ]
        );

        $this->add_responsive_control(
            'content_popup_padding',
            [
                'label'      => esc_html__('Padding', 'dnetor'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-point-tooltip' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function section_title_style(){
        $this->start_controls_section(
            'section_title_style',
            [
                'label' => esc_html__('Title', 'dnetor'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label'     => esc_html__('Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-point-tooltip .title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',

                'selector' => '{{WRAPPER}} .dnetor-point-tooltip .title',
            ]
        );

        $this->end_controls_section();
    }

    private function section_description_style(){
        $this->start_controls_section(
            'section_description_style',
            [
                'label' => esc_html__('Description', 'dnetor'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'description_color',
            [
                'label'     => esc_html__('Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-point-tooltip .des' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'description_typography',

                'selector' => '{{WRAPPER}} .dnetor-point-tooltip .des',
            ]
        );

        $this->add_responsive_control(
            'description_spacing',
            [
                'label'      => esc_html__('Spacing', 'dnetor'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-point-tooltip .des' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function section_marker_style()
    {
        $this->start_controls_section(
            'section_marker_style',
            [
                'label' => esc_html__('Marker', 'dnetor'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'marker_typography',
                'selector' => '{{WRAPPER}} .dnetor-point-icon',
            ]
        );

        $this->add_control(
            'image_marker_color',
            [
                'label'     => esc_html__('Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-point-icon' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'image_marker_background',
                'label'    => esc_html__('Background', 'dnetor'),
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .dnetor-point-item',
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'marker_box_shadow',
                'label'    => esc_html__('Box Shadow', 'dnetor'),
                'selector' => '{{WRAPPER}} .dnetor-point-item',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'image_marker_border',
                'label'    => esc_html__('Border', 'dnetor'),
                'selector' => '{{WRAPPER}} .dnetor-point-item',
            ]
        );

        $this->add_responsive_control(
            'image_marker_border_radius',
            [
                'label'     => esc_html__('Border Radius', 'dnetor'),
                'type'      => Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-point-item' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_marker_padding',
            [
                'label'      => esc_html__('Padding', 'dnetor'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-point-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('image-marker', $settings);
    }
}
