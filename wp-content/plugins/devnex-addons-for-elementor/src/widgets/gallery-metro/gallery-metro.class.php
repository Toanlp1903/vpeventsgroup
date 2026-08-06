<?php

namespace Dnetor\Widgets;

/**
 * DnetorGalleryMetro
 *
 * @package DEVNEX
 */

use Elementor\Controls_Manager;
use Elementor\Repeater;

class GalleryMetro extends DnetorWidgetBase
{
    function get_name()
    {
        return 'dnetor-gallery-metro';
    }

    function get_title()
    {
        return esc_html__('Gallery Metro', 'dnetor');
    }

    function get_icon()
    {
        return 'dnetor-badge eicon-gallery-group';
    }

    public function get_keywords()
    {
        return ['dnetor', 'image', 'photo', 'metro', 'gallery'];
    }

    public function get_style_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'gallery-metro'];
    }

    protected function register_controls()
    {
        $this->section_content();
        $this->section_option();
        $this->section_image_style();
        $this->section_caption_style();
    }

    private function section_content()
    {
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__('Content', 'dnetor')
            ]
        );

        $this->add_control(
            'gallery',
            [
                'label' => esc_html__('Add Images', 'dnetor'),
                'type' => Controls_Manager::GALLERY,
                'show_label' => false,
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        $this->add_control(
            'gallery_lightbox',
            [
                'label' => esc_html__('Lightbox', 'dnetor'),
                'type' => Controls_Manager::SELECT,
                'default' => 'yes',
                'options' => [
                    'yes' => esc_html__('Yes', 'dnetor'),
                    'no' => esc_html__('No', 'dnetor'),
                ],
            ]
        );

        $this->add_responsive_control(
            'gallery_columns',
            [
                'label'           => esc_html__('Columns', 'dnetor'),
                'type'            => Controls_Manager::SELECT,
                'default' => '3',
                'tablet_default'  => '3',
                'mobile_default'  => '3',
                'options'         => [
                    ''   => esc_html__('Auto', 'dnetor'),
                    '1'  => esc_html__('1', 'dnetor'),
                    '2'  => esc_html__('2', 'dnetor'),
                    '3'  => esc_html__('3', 'dnetor'),
                    '4'  => esc_html__('4', 'dnetor'),
                    '5'  => esc_html__('5', 'dnetor'),
                    '6'  => esc_html__('6', 'dnetor'),
                    '12' => esc_html__('12', 'dnetor'),
                ],
                'selectors'       => [
                    '{{WRAPPER}} .dnetor-gallery-metro ' => 'display: grid;grid-template-columns: repeat({{VALUE}}, 1fr);',
                ],
            ]
        );

        $this->add_responsive_control('gallery_column_gutter', [
            'label'     => esc_html__('Column Spacing', 'dnetor'),
            'type'      => Controls_Manager::NUMBER,
            'min'       => 0,
            'max'       => 200,
            'step'      => 1,
            'default'   => 10,
            'selectors'  => [
                '{{WRAPPER}} .dnetor-gallery-item' => 'padding-left: calc({{SIZE}}px/2);padding-right: calc({{SIZE}}px/2);',
                '{{WRAPPER}} .dnetor-gallery-metro'              => 'margin-left: calc(-{{SIZE}}px/2);margin-right: calc(-{{SIZE}}px/2);',
            ],
        ]);

        $this->add_responsive_control('gallery_row_gutter', [
            'label'     => esc_html__('Row Spacing', 'dnetor'),
            'type'      => Controls_Manager::NUMBER,
            'min'       => 0,
            'max'       => 200,
            'step'      => 1,
            'default'   => 10,
            'selectors'  => [
                '{{WRAPPER}} .dnetor-gallery-item' => 'padding-top: calc({{SIZE}}px/2);padding-bottom: calc({{SIZE}}px/2);',
                '{{WRAPPER}} .dnetor-gallery-metro'              => 'margin-top: calc(-{{SIZE}}px/2);margin-bottom: calc(-{{SIZE}}px/2);',
            ],
        ]);

        $this->add_control(
            'view',
            [
                'label'   => esc_html__('View', 'dnetor'),
                'type'    => Controls_Manager::HIDDEN,
                'default' => 'traditional',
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
            'gallery_loop',
            [
                'label'        => esc_html__('Loop', 'dnetor'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Show', 'dnetor'),
                'label_off'    => esc_html__('Hide', 'dnetor'),
                'return_value' => 'yes',
                'default'      => '',
            ]
        );

        $this->add_control(
            'ratio_width',
            [
                'label'     => esc_html__('Ratio Width', 'dnetor'),
                'type'      => Controls_Manager::NUMBER,
                'min'       => 1,
                'max'       => 100,
                'step'      => 1,
                'default'   => 1,
            ]
        );

        $this->add_control(
            'ratio_height',
            [
                'label'     => esc_html__('Ratio Height', 'dnetor'),
                'type'      => Controls_Manager::NUMBER,
                'min'       => 1,
                'max'       => 100,
                'step'      => 1,
                'default'   => 1,
            ]
        );

        $repeater = new Repeater();

        $repeater->add_responsive_control(
            'number_row',
            [
                'label'           => esc_html__('Number Row', 'dnetor'),
                'type'            => Controls_Manager::SELECT,
                'default' => '1',
                'tablet_default'  => '1',
                'mobile_default'  => '1',
                'options'         => [
                    '1' => esc_html__('1', 'dnetor'),
                    '2' => esc_html__('2', 'dnetor'),
                    '3' => esc_html__('3', 'dnetor'),
                    '4' => esc_html__('4', 'dnetor'),
                    '5' => esc_html__('5', 'dnetor'),
                    '6' => esc_html__('6', 'dnetor'),
                    '7' => esc_html__('7', 'dnetor'),
                    '8' => esc_html__('8', 'dnetor'),
                    '9' => esc_html__('9', 'dnetor'),
                    '10' => esc_html__('10', 'dnetor'),
                    '11' => esc_html__('11', 'dnetor'),
                    '12' => esc_html__('12', 'dnetor'),
                ],
            ]
        );

        $repeater->add_responsive_control(
            'number_column',
            [
                'label'           => esc_html__('Number Column', 'dnetor'),
                'type'            => Controls_Manager::SELECT,
                'default' => '1',
                'tablet_default'  => '1',
                'mobile_default'  => '1',
                'options'         => [
                    '1' => esc_html__('1', 'dnetor'),
                    '2' => esc_html__('2', 'dnetor'),
                    '3' => esc_html__('3', 'dnetor'),
                    '4' => esc_html__('4', 'dnetor'),
                    '5' => esc_html__('5', 'dnetor'),
                    '6' => esc_html__('6', 'dnetor'),
                    '7' => esc_html__('7', 'dnetor'),
                    '8' => esc_html__('8', 'dnetor'),
                    '9' => esc_html__('9', 'dnetor'),
                    '10' => esc_html__('10', 'dnetor'),
                    '11' => esc_html__('11', 'dnetor'),
                    '12' => esc_html__('12', 'dnetor'),
                ],
            ]
        );

        $this->add_control(
            'gallery_item',
            [
                'label'   => esc_html__('Layout', 'dnetor'),
                'type'    => Controls_Manager::REPEATER,
                'default' => [
                    [
                        'number_row'    => '1',
                        'number_column' => '1',
                    ],
                    [
                        'number_row'    => '1',
                        'number_column' => '2',
                    ],
                    [
                        'number_row'    => '1',
                        'number_column' => '2',
                    ],
                    [
                        'number_row'    => '1',
                        'number_column' => '1',
                    ],
                ],

                'fields'      => $repeater->get_controls(),
                'title_field' => '{{{ number_row }}}:{{{ number_column }}}',
            ]
        );

        $this->end_controls_section();
    }

    private function section_image_style()
    {
        register_gallery_image_style($this);
    }

    private function section_caption_style()
    {
        register_gallery_caption_style($this);
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('gallery-metro', $settings);
    }
}
