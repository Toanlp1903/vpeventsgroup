<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;

/**
 * DnetorPostGrid
 *
 * @package DEVNEX
 */
class PostGrid extends DnetorWidgetBase
{
    function get_name()
    {
        return 'dnetor-post-grid';
    }

    function get_title()
    {
        return esc_html__('Post Grid', 'dnetor');
    }

    function get_icon()
    {
        return 'dnetor-badge eicon-posts-grid';
    }

    public function get_keywords()
    {
        return ['dnetor', 'post-grid', 'post', 'grid'];
    }

    public function get_style_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'post-grid'];
    }

    protected function register_controls()
    {
        $this->section_content();
        $this->section_query();
        $this->section_grid();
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

        $this->add_control('layout', [
            'label' => esc_html__('Layout', 'dnetor'),
            'type' => Controls_Manager::SELECT,
            'options' => apply_filters('dnetor_layout_post_grid', array(
                'grid-01' => esc_html__('Grid 01', 'dnetor'),
                'grid-02' => esc_html__('Grid 02', 'dnetor'),
                'box-01' => esc_html__('Box', 'dnetor'),
                'overlay-01' => esc_html__('Overlay', 'dnetor'),
            )),
            'default' => 'grid-01',
        ]);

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
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'enable_button',
            [
                'label' => esc_html__('Enable Button', 'dnetor' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Show', 'dnetor' ),
                'label_off' => esc_html__( 'Hide', 'dnetor' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'posts_per_page',
            [
                'label' => esc_html__('Posts Per Page', 'dnetor' ),
                'type' => Controls_Manager::NUMBER,
                'description' => esc_html__('Enter number of posts per page you want to display', 'dnetor'),
                'default' => 10,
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

    private function section_grid()
    {
        register_grid_spacing_section($this);
    }

    private function section_content_style()
    {
        register_post_content_style($this);
        register_post_thumbnail_style($this);
        register_post_title_style($this);
        register_post_cate_style($this);
        register_post_excerpt_style($this);
        register_post_meta_style($this);
        register_post_read_more_style($this);
    }

    private function section_grid_style()
    {
        register_grid_style_section($this);
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('post-grid', $settings);
    }
}
