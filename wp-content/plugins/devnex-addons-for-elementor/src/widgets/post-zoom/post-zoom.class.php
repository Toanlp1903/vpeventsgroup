<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;

/**
 * DnetorPostZoom
 *
 * @package DEVNEX
 */

class PostZoom extends DnetorWidgetBase
{
    function get_name()
    {
        return 'dnetor-post-zoom';
    }

    function get_title()
    {
        return esc_html__('Post Zoom', 'dnetor');
    }

    function get_icon()
    {
        return 'dnetor-badge eicon-slider-3d';
    }

    public function get_keywords()
    {
        return ['dnetor', 'post-zoom', 'post', 'zoom'];
    }

    public function get_style_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'post-zoom'];
    }

    public function get_script_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'post-zoom'];
    }

    protected function register_controls()
    {
        $this->section_content();
        $this->section_query();
        $this->section_content_style();
        $this->section_grid_style();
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
            'enable_cate',
            [
                'label' => esc_html__('Enable Category', 'dnetor' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Show', 'dnetor' ),
                'label_off' => esc_html__( 'Hide', 'dnetor' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'enable_excerpt',
            [
                'label' => esc_html__('Enable Excerpt', 'dnetor' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Show', 'dnetor' ),
                'label_off' => esc_html__( 'Hide', 'dnetor' ),
                'return_value' => 'yes',
                'default' => '',
            ]
        );

        $this->add_control(
            'posts_per_page',
            [
                'label' => esc_html__('Posts Per Page', 'dnetor' ),
                'type' => Controls_Manager::NUMBER,
                'min'   => 3,
                'max'   => 5,
                'step'  => 1,
                'description' => esc_html__('Enter number of posts per page you want to display', 'dnetor'),
                'default' => 4,
            ]
        );

        $this->add_control(
            'offset',
            [
                'label' => esc_html__('Offset Posts', 'dnetor' ),
                'type' => Controls_Manager::NUMBER,
                'description' => esc_html__('Start the count with an offset.', 'dnetor'),
                'default' => '',
            ]
        );

        $this->end_controls_section();
    }

    private function section_query()
    {
        register_post_wp_query($this);
    }

    private function section_content_style()
    {
        register_post_content_style($this);
        register_post_thumbnail_style($this);
        register_post_title_style($this);
        register_post_cate_style($this);
        register_post_excerpt_style($this);
        register_post_meta_style($this);
    }

    private function section_grid_style()
    {
        register_grid_style_section($this);
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('post-zoom', $settings);
    }
}
