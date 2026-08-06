<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Repeater;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Icons_Manager;
use Elementor\Utils;

class TabsHorizontal extends DnetorWidgetBase
{
    public function get_name()
    {
        return 'dnetor-tabs-horizontal';
    }

    public function get_title()
    {
        return esc_html__('Tabs Horizontal', 'dnetor');
    }

    public function get_icon()
    {
        return 'dnetor-badge eicon-tabs';
    }

    protected function register_controls()
    {
        $this->section_content();
        $this->section_header_items_style();
        $this->section_title_style();
        $this->section_content_style();
    }

    public function get_style_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'tabs-horizontal'];
    }

    public function get_script_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'tabs-horizontal'];
    }

    private function section_content()
    {
        $this->start_controls_section(
            'section_tab',
            [
                'label' => esc_html__('Tab', 'dnetor'),
            ]
        );

        $this->add_control(
            'tab_type',
            [
                'label'   => esc_html__('Type', 'dnetor'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'normal',
                'options' => [
                    'normal'   => esc_html__('Normal', 'dnetor'),
                ],
            ]
        );

        $this->add_control(
            'title_align',
            [
                'label'     => esc_html__('Title Align', 'dnetor'),
                'type'      => Controls_Manager::CHOOSE,
                'options'   => dnetor_get_text_align(),
            ]
        );

        $this->add_control(
            'title_icon_show',
            [
                'label'        => esc_html__('Enable icon', 'dnetor'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Show', 'dnetor'),
                'label_off'    => esc_html__('Hide', 'dnetor'),
                'return_value' => 'yes',
                'default'      => 'no',
            ]
        );

        $repeater = new Repeater();
        $repeater->add_control(
            'title',
            [
                'label'       => esc_html__('Title', 'dnetor'),
                'type'        => Controls_Manager::TEXT,
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'title_description',
            [
                'label' => esc_html__('Description', 'dnetor'),
                'type' => Controls_Manager::TEXTAREA,
                'placeholder' => esc_html__('Enter your description', 'dnetor'),
            ]
        );

        $repeater->add_control(
            'title_icon_type',
            [
                'label'       => esc_html__('Icon Type', 'dnetor'),
                'type'        => Controls_Manager::CHOOSE,
                'label_block' => false,
                'options'     => [
                    'none'  => [
                        'title' => esc_html__('None', 'dnetor'),
                        'icon'  => 'fa fa-ban',
                    ],
                    'icon'  => [
                        'title' => esc_html__('Icon', 'dnetor'),
                        'icon'  => 'fa fa-paint-brush',
                    ],
                ],
                'default'     => 'icon',
            ]
        );
        $repeater->add_control(
            'title_icon',
            [
                'label'       => esc_html__('Choose Icon', 'dnetor'),
                'type'        => Controls_Manager::ICONS,
                'label_block' => true,
                'default'     => [
                    'value'   => 'fas fa-address-book',
                    'library' => 'fa-solid',
                ],
                'condition'   => [
                    'title_icon_type' => 'icon'
                ]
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
                    'image' => esc_html__('Image', 'dnetor'),
                ],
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
            'content',
            [
                'label'       => esc_html__('Content', 'dnetor'),
                'type'        => Controls_Manager::WYSIWYG,
                'placeholder' => esc_html__('Type your description here', 'dnetor'),
                'condition'   => [
                    'content_type' => 'content'
                ]
            ]
        );

        $repeater->add_control(
            'image',
            [
                'label' => esc_html__('Choose Image', 'dnetor'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'condition'   => [
                    'content_type' => 'image'
                ]
            ]
        );

        $this->add_control(
            'tab_items',
            [
                'label'       => esc_html__('Tab content', 'dnetor'),
                'type'        => Controls_Manager::REPEATER,
                'separator'   => 'before',
                'title_field' => '{{ title }}',
                'default'     => [
                    [
                        'title' => esc_html__('WordPress', 'dnetor'),
                        'content' => esc_html__('Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur', 'dnetor'),
                    ],
                    [
                        'title' => esc_html__('Prestashop', 'dnetor'),
                        'content' => esc_html__('Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae; Proin gravida dolor sit amet nunc viverra, quis molestie enim accumsan. Duis porttitor luctus ligula, nec rhoncus eros dignissim sit amet. Integer fringilla', 'dnetor'),
                    ],
                    [
                        'title' => esc_html__('Joomla!', 'dnetor'),
                        'content' => esc_html__('Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus id sem eget ex vestibulum congue. Vestibulum ut tincidunt nunc. Quisque dictum, nunc nec posuere venenatis, nisl felis suscipit risus, sit amet fringilla purus felis nec lacus. Nullam eget magna sed ipsum ullamcorper congue. Vestibulum ante ipsum primis in faucibus orci luctus', 'dnetor'),
                    ],
                ],
                'fields'      => $repeater->get_controls(),
            ]
        );

        $this->end_controls_section();
    }

    private function section_header_items_style()
    {
        $this->start_controls_section(
            'tab_header_items_setting',
            [
                'label' => esc_html__('Tab Header', 'dnetor'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'tab_header_width',
            [
                'label'      => esc_html__('Width', 'dnetor'),
                'type'       => Controls_Manager::SLIDER,
                'default'    => [
                    'unit' => 'px',
                ],
                'size_units' => ['px', '%'],
                'range'      => [
                    '%'  => [
                        'min' => 0,
                        'max' => 100,
                    ],
                    'px' => [
                        'min' => 0,
                        'max' => 1000,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-tabs-list' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'tab_header_spacing',
            [
                'label'      => esc_html__('Spacing', 'dnetor'),
                'type'       => Controls_Manager::SLIDER,
                'default'    => [
                    'unit' => 'px',
                ],
                'size_units' => ['px', '%'],
                'range'      => [
                    '%'  => [
                        'min' => 0,
                        'max' => 100,
                    ],
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-tabs-list' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'tab_header_border_width',
            [
                'label' => esc_html__('Border Width', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 10,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-tabs-nav-item' => 'border-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'tab_header_border_radius',
            [
                'label' => esc_html__('Border Radius', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-tabs-nav-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'tab_header_padding',
            [
                'label'      => esc_html__('Padding', 'dnetor'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-tabs-nav-item'    => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'tab_header_margin',
            [
                'label'      => esc_html__('Margin', 'dnetor'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-tabs-nav-item' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs(
            'tab_header_style_tabs_normal'
        );

        $this->start_controls_tab(
            'style_normal_tab',
            [
                'label' => esc_html__('Normal', 'dnetor'),
            ]
        );

        $this->add_control(
            'tab_title_color',
            [
                'label'     => esc_html__('Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-tabs-nav-item:not(.dnetor-tabs-active):not(:hover) .dnetor-tabs-nav-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'tab_icon_color',
            [
                'label'     => esc_html__('Icon Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-tabs-nav-item:not(.dnetor-tabs-active):not(:hover) .dnetor-tabs-nav-icon' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'title_icon_show' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'tab_description_color',
            [
                'label'     => esc_html__('Description Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-tabs-nav-item:not(.dnetor-tabs-active):not(:hover) .dnetor-tabs-title-description' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'tab_header_background_color',
            [
                'label'     => esc_html__('Background Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-tabs-horizontal .dnetor-tabs-nav-item:not(.dnetor-tabs-active):not(:hover)' => 'background-color: {{VALUE}} !important;',
                ],
            ]
        );

        $this->add_control(
            'tab_header_border_color',
            [
                'label'     => esc_html__('Border Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-tabs-nav-item:not(.dnetor-tabs-active):not(:hover)' => 'border-color: {{VALUE}} !important;',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_header_style_tabs_hover',
            [
                'label' => esc_html__('Hover', 'dnetor'),
            ]
        );

        $this->add_control(
            'tab_title_color_hover',
            [
                'label'     => esc_html__('color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-tabs-horizontal .dnetor-tabs-nav-item:hover .dnetor-tabs-nav-title' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'tab_icon_color_hover',
            [
                'label'     => esc_html__('Icon Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-tabs-nav-item:hover .dnetor-tabs-nav-icon' => 'color: {{VALUE}} !important; ',
                ],
                'condition' => [
                    'title_icon_show' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'tab_description_color_hover',
            [
                'label'     => esc_html__('Description Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-tabs-nav-item:hover .dnetor-tabs-title-description' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'tab_header_background_color_hover',
            [
                'label'     => esc_html__('Background Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-tabs-nav-item:hover' => 'background-color: {{VALUE}} !important;',
                ],
            ]
        );

        $this->add_control(
            'tab_header_border_color_hover',
            [
                'label'     => esc_html__('Border Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-tabs-nav-item:hover' => 'border-color: {{VALUE}} !important;',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_header_style_tabs_active',
            [
                'label' => esc_html__('Active', 'dnetor'),
            ]
        );
        $this->add_control(
            'tab_title_color_active',
            [
                'label'     => esc_html__('Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-tabs-nav-item.dnetor-tabs-active .dnetor-tabs-nav-title' => 'color: {{VALUE}}!important;',
                ],
            ]
        );

        $this->add_control(
            'tab_icon_color_active',
            [
                'label'     => esc_html__('Icon Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-tabs-nav-item.dnetor-tabs-active .dnetor-tabs-nav-icon' => 'color: {{VALUE}}!important;',
                ],
                'condition' => [
                    'title_icon_show' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'tab_description_color_active',
            [
                'label'     => esc_html__('Description Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-tabs-nav-item.dnetor-tabs-active .dnetor-tabs-title-description' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'tab_header_background_color_active',
            [
                'label'     => esc_html__('Background Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-tabs-nav-item.dnetor-tabs-active' => 'background-color: {{VALUE}}!important;',
                ],
            ]
        );


        $this->add_control(
            'tab_header_border_color_active',
            [
                'label'     => esc_html__('Border Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-tabs-nav-item.dnetor-tabs-active' => 'border-color: {{VALUE}} !important;',
                ],
            ]
        );

        $this->end_controls_tab();
        $this->end_controls_tabs();

        $this->end_controls_section();
    }

    private function section_title_style()
    {
        $this->start_controls_section(
            'tab_title_setting',
            [
                'label' => esc_html__('Title', 'dnetor'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'tab_title_typography_group',
                'label'    => esc_html__('Typography', 'dnetor'),
                'selector' =>
                '{{WRAPPER}} .dnetor-tabs-nav-title',
            ]
        );

        $this->add_responsive_control(
            'tab_title_padding',
            [
                'label'      => esc_html__('Padding', 'dnetor'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-tabs-nav-title'    => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'tab_title_margin',
            [
                'label'      => esc_html__('Margin', 'dnetor'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-tabs-nav-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control('tab_title_description', [
            'label'     => esc_html__('Description', 'dnetor'),
            'type'      => Controls_Manager::HEADING,
            'separator' => 'before',
        ]);

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'tab_title_description_typography',
                'label'    => esc_html__('Typography', 'dnetor'),
                'selector' =>
                    '{{WRAPPER}} {{WRAPPER}} .dnetor-tabs-title-description',
            ]
        );

        $this->add_responsive_control('tab_title_description_spacing', [
            'label' => esc_html__('Spacing', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'default' => [
                'unit' => 'px',
            ],
            'size_units' => ['px'],
            'range' => [
                'px' => [
                    'min' => 0,
                    'max' => 200,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .dnetor-tabs-title-description' => 'margin-top : {{SIZE}}{{UNIT}}',
            ],
        ]);

        $this->add_control('tab_title_icon', [
            'label'     => esc_html__('Icon', 'dnetor'),
            'type'      => Controls_Manager::HEADING,
            'separator' => 'before',
        ]);

        $this->add_responsive_control(
            'tab_icon_size',
            [
                'label'      => esc_html__('Icon Size', 'dnetor'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range'      => [
                    'px' => [
                        'min'  => 1,
                        'max'  => 100,
                        'step' => 5,
                    ],
                    '%'  => [
                        'min' => 1,
                        'max' => 100,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-tabs-nav-icon'     => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .dnetor-tabs-nav-icon svg' => 'max-width: {{SIZE}}{{UNIT}}; height: auto',
                ],
                'condition'  => [
                    'title_icon_show' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control('tab_title_description__spacing', [
            'label' => esc_html__('Spacing', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'default' => [
                'unit' => 'px',
            ],
            'size_units' => ['px'],
            'range' => [
                'px' => [
                    'min' => 0,
                    'max' => 200,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .dnetor-tabs-nav-icon' => 'margin-right : {{SIZE}}{{UNIT}}',
            ],
        ]);

        $this->end_controls_section();
    }

    private function section_content_style()
    {
        $this->start_controls_section(
            'tab_section_content_style',
            [
                'label' => esc_html__('Content', 'dnetor'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'tab_content_typography',
                'selector' => '{{WRAPPER}} .dnetor-tabs-panel',
            ]
        );

        $this->add_responsive_control(
            'tab_content_color',
            [
                'label'     => esc_html__('Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-tabs-panel' => 'color: {{VALUE}}',
                ],
            ]
        );
        $this->add_responsive_control(
            'tab_content_background_color',
            [
                'label'      => esc_html__('Background Color', 'dnetor'),
                'type'       => Controls_Manager::COLOR,
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-tabs-panel' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'      => 'tab_content_border',
                'label'     => esc_html__('Border', 'dnetor'),
                'selector'  => '{{WRAPPER}} .dnetor-tabs-panel',
            ]
        );

        $this->add_control(
            'tab_content_border_radius',
            [
                'label' => esc_html__('Border Radius', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-tabs-panel' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .dnetor-tabs-panel' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'tab_content_margin',
            [
                'label'      => esc_html__('Margin', 'dnetor'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-tabs-panel' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'image_heading',
            [
                'label' => esc_html__('Image', 'dnetor'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'image_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'dnetor'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-tab-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    public function dnetor_get_icon($icon, $attributes = [])
    {
        ob_start();
        Icons_Manager::render_icon($icon, $attributes);
        $html = ob_get_clean();
        return $html;
    }

    public function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('tabs-horizontal', $settings);
    }
}
