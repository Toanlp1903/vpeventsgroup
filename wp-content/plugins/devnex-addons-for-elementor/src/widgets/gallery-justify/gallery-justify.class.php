<?php

namespace Dnetor\Widgets;

/**
 * DnetorGalleryJustify
 *
 * @package DEVNEX
 */

use Elementor\Controls_Manager;
use Elementor\Group_Control_Image_Size;

class GalleryJustify extends DnetorWidgetBase
{
    function get_name()
    {
        return 'dnetor-gallery-justify';
    }

    function get_title()
    {
        return esc_html__('Gallery Justify', 'dnetor');
    }

    function get_icon()
    {
        return 'dnetor-badge eicon-gallery-justified';
    }

    public function get_keywords()
    {
        return ['dnetor', 'image', 'photo', 'justify', 'gallery'];
    }

    public function get_style_depends()
    {
        return ['justifiedGallery'];
    }

    public function get_script_depends()
    {
        return ['justifiedGallery', 'imagesloadeds', DEVNEX_PLUGIN_PREFIX . 'gallery-justify'];
    }

    protected function register_controls()
    {
        $this->section_content();
        $this->section_image_style();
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

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'thumbnail',
                'default'   => 'full',
                'separator' => 'none',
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

        $this->add_control(
            'hover_effect',
            [
                'label'   => esc_html__('Hover Effect', 'dnetor'),
                'type'    => Controls_Manager::SELECT,
                'default' => '',
                'options' => dnetor_get_image_effect(),
            ]
        );

        $this->add_control(
            'last_row',
            [
                'label'     => esc_html__('Last Row', 'dnetor'),
                'type'      => Controls_Manager::SELECT,
                'default'   => 'nojustify',
                'options'   => [
                    'justify'   => esc_html__('Justify', 'dnetor'),
                    'nojustify' => esc_html__('No Justify', 'dnetor'),
                    'hide'      => esc_html__('Hide', 'dnetor'),
                    'center'    => esc_html__('Center', 'dnetor'),
                    'left'      => esc_html__('Left', 'dnetor'),
                    'right'     => esc_html__('Right', 'dnetor'),
                ],
            ]
        );

        $this->add_control(
            'max_row',
            [
                'label' => esc_html__('Max Row', 'dnetor'),
                'type'  => Controls_Manager::NUMBER,
                'min'   => 0,
                'max'   => 100,
                'step'  => 1,
            ]
        );

        $this->add_control(
            'height_row',
            [
                'label'      => esc_html__('Height Row', 'dnetor'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 1000,
                        'step' => 1,
                    ],
                ],
            ]
        );

        $this->add_control(
            'item_margin',
            [
                'label'      => esc_html__('Spacing', 'dnetor'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'max'  => 100,
                        'step' => 1,
                    ],
                ],
            ]
        );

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

    private function section_image_style()
    {
        register_gallery_image_style($this);
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('gallery-justify', $settings);
    }
}
