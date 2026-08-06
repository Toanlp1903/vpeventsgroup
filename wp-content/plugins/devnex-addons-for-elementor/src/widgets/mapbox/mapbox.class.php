<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;

class Mapbox extends DnetorWidgetBase
{

    public function get_name()
    {
        return 'dnetor-mapbox';
    }

    public function get_title()
    {
        return esc_html__('Mapbox', 'dnetor');
    }

    public function get_icon()
    {
        return 'dnetor-badge eicon-google-maps';
    }

    public function get_keywords()
    {
        return array('map', 'mapbox', 'dnetor', 'dnetor mapbox');
    }

    public function get_style_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'mapbox', 'mapbox-gl'];
    }

    public function get_script_depends()
    {
        return ["mapbox-gl", DEVNEX_PLUGIN_PREFIX . 'widget-map-box', DEVNEX_PLUGIN_PREFIX . 'mapbox'];
    }

    protected function register_controls()
    {
        $this->section_marker_controls();
        $this->section_map_controls();
        $this->section_marker_style_controls();
        $this->section_content_popup_style_controls();
    }

    protected function section_marker_controls()
    {
        $this->start_controls_section(
            'section_markers',
            [
                'label' => esc_html__('Markers', 'dnetor')
            ]
        );

        $repeater = new Repeater();

        $this->add_repeater_controls($repeater);

        $this->add_control(
            'items',
            [
                'label'     => esc_html__('Items', 'dnetor'),
                'type'      => Controls_Manager::REPEATER,
                'fields'    => $repeater->get_controls(),
                'default'   => [
                    [
                        'address' => '21.0278, 105.8342',
                        'title' => esc_html__('Title', 'dnetor'),
                        'description' =>  esc_html__('Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt...', 'dnetor')
                    ]
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function add_repeater_controls(Repeater $repeater)
    {

        $repeater->start_controls_tabs('tabs_marker');

        $repeater->start_controls_tab('tab_marker', [
            'label' => esc_html__('Marker', 'dnetor'),

        ]);

        $repeater->add_control('address', [
            'label' => esc_html__('Address', 'dnetor'),
            'type' => Controls_Manager::TEXT,
            'description' => esc_html__('Enter address or coordinate. Example: 21.0278, 105.8342', 'dnetor'),
            'default' => '21.0278, 105.8342',
            'label_block' => true,
        ]);

        $repeater->add_control(
            'image_marker',
            [
                'label' => esc_html__('Marker Image', 'dnetor'),
                'type'  => Controls_Manager::MEDIA,
            ]
        );


        $repeater->end_controls_tab();


        $repeater->start_controls_tab('tab_popup', [
            'label' => esc_html__('Popup', 'dnetor'),

        ]);

        $repeater->add_control('title', [
            'label' => esc_html__('Title', 'dnetor'),
            'type' => Controls_Manager::TEXT,
            'default' => esc_html__('Title', 'dnetor'),
            'label_block' => true,
        ]);

        $repeater->add_control(
            'description',
            [
                'label'       => esc_html__('Description', 'dnetor'),
                'type'        => Controls_Manager::WYSIWYG,
                'label_block' => true,
            ]
        );
        $repeater->add_control(
            'image',
            [
                'label' => esc_html__('Image', 'dnetor'),
                'type'  => Controls_Manager::MEDIA,
            ]
        );

        $repeater->end_controls_tab();

        $repeater->end_controls_tabs();
    }

    protected function section_map_controls()
    {
        $this->start_controls_section('section_map', [
            'label' => esc_html__('Map Configs', 'dnetor')
        ]);

        $this->add_control(
            'map_style',
            [
                'label'   => esc_html__('Map Style', 'dnetor'),
                'type'    => Controls_Manager::SELECT,
                'options' => apply_filters('dnetor_mapbox_style', [
                    'skin1'     => esc_html__('Streets', 'dnetor'),
                    'skin2'     => esc_html__('Outdoors', 'dnetor'),
                    'skin3'     => esc_html__('Light', 'dnetor'),
                    'skin4'     => esc_html__('Dark', 'dnetor'),
                    'skin6'     => esc_html__('Satellite', 'dnetor'),
                    'skin7'     => esc_html__('Nav Day', 'dnetor'),
                    'skin8'     => esc_html__('Nav Night', 'dnetor'),
                    'skin9'     => esc_html__('Guide Day', 'dnetor'),
                    'skin10'    => esc_html__('Guide Night', 'dnetor'),
                    'skin12'    => esc_html__('Standard', 'dnetor'),
                ]),
                'default' => 'skin1',
            ]
        );

        $this->add_control(
            'map_zoom',
            [
                'label'   => esc_html__('Map Zoom', 'dnetor'),
                'type'    => Controls_Manager::NUMBER,
                'min'     => 0,
                'max'     => 24,
                'step'    => 1,
                'default' => 13,
            ]
        );

        $this->add_control(
            'zoom_mouse_wheel',
            [
                'label'        => esc_html__('Zoom by MouseWheel', 'dnetor'),
                'type'         => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'marker_effect',
            [
                'label'        => esc_html__('Marker Effect', 'dnetor'),
                'type'         => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_responsive_control(
            'map_height',
            [
                'label' => esc_html__('Map Height', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1000,
                        'step' => 5,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 350,
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-map-box' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control('map_border_radius', [
            'label'       => esc_html__('Border Radius', 'dnetor'),
            'type'        => Controls_Manager::DIMENSIONS,
            'size_units'  => ['px', '%'],
            'selectors'   => [
                '{{WRAPPER}} .dnetor-map-box .mapboxgl-canvas' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]);

        $this->end_controls_section();
    }

    protected function section_marker_style_controls()
    {
        $this->start_controls_section('style_marker_section', [
            'label' => esc_html__('Markers', 'dnetor'),
            'tab' => Controls_Manager::TAB_STYLE,
            'condition'    => ['marker_effect' => 'yes'],
        ]);

        $this->add_control('marker_effect_color_primary', [
            'label'     => esc_html__('Effect Color Primary', 'dnetor'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .dnetor-map-box-effect' => '--dnetor-map-box-effect-primary: {{VALUE}};',
            ],
        ]);

        $this->add_control('marker_effect_color_secondary', [
            'label'     => esc_html__('Effect Color Secondary', 'dnetor'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .dnetor-map-box-effect' => '--dnetor-map-box-effect-secondary: {{VALUE}};',
            ],
        ]);

        $this->end_controls_section();
    }

    protected function section_content_popup_style_controls()
    {
        $this->start_controls_section('style_popup_section', [
            'label' => esc_html__('Popup', 'dnetor'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_responsive_control('markers_popup_width', [
            'label'      => esc_html__('Popup Width', 'dnetor'),
            'type'       => Controls_Manager::SLIDER,
            'default'    => [
                'unit' => 'px',
            ],
            'size_units' => ['px', '%', 'em'],
            'range'      => [
                '%'  => [
                    'min' => 0,
                    'max' => 100,
                ],
                'px'  => [
                    'min' => 0,
                    'max' => 1000,
                ],
            ],
            'selectors'  => [
                '{{WRAPPER}} .dnetor-mapbox-inner' => 'width: {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->add_responsive_control('markers_popup_padding', [
            'label'      => esc_html__('Padding', 'dnetor'),
            'type'       => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%', 'em'],
            'selectors'  => [
                '{{WRAPPER}} .dnetor-mapbox-inner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]);

        $this->add_control(
            'content_align',
            [
                'label'     => esc_html__('Text Align', 'dnetor'),
                'type'      => Controls_Manager::CHOOSE,
                'options'   => dnetor_get_text_align(),
                'selectors' => [
                    '{{WRAPPER}} .dnetor-mapbox-content' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_control('markers_popup_image_heading', [
            'label'     => esc_html__('Image', 'dnetor'),
            'type'      => Controls_Manager::HEADING,
            'separator' => 'before',
        ]);

        $this->add_responsive_control('markers_popup_image_spacing', [
            'label'      => esc_html__('Spacing', 'dnetor'),
            'type'       => Controls_Manager::SLIDER,
            'default'    => [
                'unit' => 'px',
            ],
            'size_units' => ['px', '%', 'em'],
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
                '{{WRAPPER}} .dnetor-mapbox-image' => 'margin-bottom: {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->add_control('markers_popup_title_heading', [
            'label'     => esc_html__('Title', 'dnetor'),
            'type'      => Controls_Manager::HEADING,
            'separator' => 'before',
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name'     => 'markers_popup_title',
            'selector' => '{{WRAPPER}} .dnetor-mapbox-title',
        ]);

        $this->add_control('markers_popup_title_color', [
            'label'     => esc_html__('Color', 'dnetor'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .dnetor-mapbox-title' => 'color: {{VALUE}};',
            ],
        ]);
        $this->add_responsive_control('markers_popup_title_spacing', [
            'label'      => esc_html__('Spacing', 'dnetor'),
            'type'       => Controls_Manager::SLIDER,
            'default'    => [
                'unit' => 'px',
            ],
            'size_units' => ['px', '%', 'em'],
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
                '{{WRAPPER}} .dnetor-mapbox-title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
            ],
        ]);


        $this->add_control('markers_popup_description_heading', [
            'label'     => esc_html__('Content', 'dnetor'),
            'type'      => Controls_Manager::HEADING,
            'separator' => 'before',
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name'     => 'markers_popup_description',
            'selector' => '{{WRAPPER}} .mapboxgl-popup-content p',
        ]);

        $this->add_control('markers_popup_description_color', [
            'label'     => esc_html__('Color', 'dnetor'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .mapboxgl-popup-content p' => 'color: {{VALUE}};',
            ],
        ]);

        $this->end_controls_section();
    }

    public function render_popup_item($title, $description, $image)
    {
        if (empty($image['url']) && empty($title) && empty($description)) {
            return '';
        }
        ob_start();
?>
        <div class="dnetor-mapbox-inner">
            <?php if (!empty($image['id'])) : ?>
                <?php echo wp_get_attachment_image($image['id'], 'full', false, array('class' => 'dnetor-mapbox-image')) ?>
            <?php endif; ?>
            <div class="dnetor-mapbox-content">
                <?php if (!empty($title)) : ?>
                    <h5 class="dnetor-mapbox-title"><?php echo esc_html($title) ?></h5>
                <?php endif; ?>
                <?php if (!empty($description)) : ?>
                    <p class="dnetor-mapbox-text"><?php echo wp_kses_post($description) ?></p>
                <?php endif; ?>

            </div>
        </div>
<?php
        return ob_get_clean();
    }

    public function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('mapbox', $settings);
    }
}
