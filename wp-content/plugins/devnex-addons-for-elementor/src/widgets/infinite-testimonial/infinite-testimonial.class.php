<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Image_Size;
use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Group_Control_Background;

class InfiniteTestimonial extends DnetorWidgetBase
{
    public function get_name()
    {
        return 'dnetor-infinite-testimonial';
    }

    public function get_title()
    {
        return esc_html__('Infinite Testimonial', 'dnetor');
    }

    public function get_icon()
    {
        return 'dnetor-badge eicon-testimonial';
    }

    public function get_keywords()
    {
        return array('infinite testimonial', 'dnetor', 'blockquote', 'dnetor infinite testimonial');
    }

    public function get_style_depends()
    {
        return ['swiper', DEVNEX_PLUGIN_PREFIX . 'infinite-slider', DEVNEX_PLUGIN_PREFIX . 'infinite-testimonial'];
    }

    protected function register_controls()
    {
        $this->section_content_layout();
        $this->section_content_slider();
        $this->section_style_controls();
    }

    protected function section_style_controls()
    {
        $this->register_style_slide_section();
        $this->content_style_section_controls();
        $this->style_image_section_controls();
        $this->style_name_section_controls();
        $this->style_position_section_controls();
        $this->style_rating_section_controls();
        $this->style_quote_section_controls();
    }

    protected function section_content_layout()
    {
        $this->start_controls_section(
            'section_layout',
            [
                'label' => esc_html__('Layout', 'dnetor')
            ]
        );

        $this->add_control(
            "layout",
            [
                'label' => esc_html__('Layout', 'dnetor'),
                'type' => Controls_Manager::SELECT,
                'default' => 'layout-01',
                'options' => [
                    'layout-01' => esc_html__('Layout 01', 'dnetor'),
                    'layout-02' => esc_html__('Layout 02', 'dnetor'),
                ],
            ]
        );

        infinite_slider_control($this);

        $this->end_controls_section();
    }

    protected function section_content_slider()
    {
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__('Items', 'dnetor')
            ]
        );

        $this->add_control(
            'quote_icon_show',
            [
                'label'        => esc_html__('Quote icon', 'dnetor'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Show', 'dnetor'),
                'label_off'    => esc_html__('Hide', 'dnetor'),
                'return_value' => 'yes',
                'default'      => '',
            ]
        );

        $this->add_control(
            'quote_icon',
            [
                'label' => esc_html__('Choose Quote icon', 'dnetor'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    "quote_icon_show" => "yes"
                ]
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'client_say',
            [
                'label'       => esc_html__('Content', 'dnetor'),
                'type'        => Controls_Manager::WYSIWYG,
                'default'     => esc_html__('Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis, pulvinar dapibus leo.', 'dnetor'),
                'placeholder' => esc_html__('Type your description here', 'dnetor'),
            ]
        );

        $repeater->add_control(
            'avatar',
            [
                'label' => esc_html__('Choose Image', 'dnetor'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $repeater->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'avatar_size',
                'default' => 'full',
                'separator' => 'none',
                'condition' => [
                    'avatar[url]!' => '',
                ],
            ]
        );

        $repeater->add_control('author_name', [
            'label' => esc_html__('Name', 'dnetor'),
            'type' => Controls_Manager::TEXT,
            'dynamic' => [
                'active' => true,
            ],
            'default' => esc_html__('John Doe', 'dnetor'),
        ]);

        $repeater->add_control('author_job', [
            'label' => esc_html__('Position', 'dnetor'),
            'type' => Controls_Manager::TEXT,
            'dynamic' => [
                'active' => true,
            ],
            'default' => esc_html__('Designer', 'dnetor'),
        ]);

        $repeater->add_control(
            'rating',
            [
                'label' => esc_html__('Star', 'dnetor'),
                'type' => Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 5,
                'step' => 1,
                'default' => '',
            ]
        );

        $repeater_default = [
            [
                'client_say' => esc_html__('Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis, pulvinar dapibus leo.', 'dnetor'),
                'author_name' => esc_html__('John Doe', 'dnetor'),
                'author_job' => esc_html__('CEO', 'dnetor'),
                'avatar' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ],
            [
                'client_say' => esc_html__('Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis, pulvinar dapibus leo.', 'dnetor'),
                'author_name' => esc_html__('John Doe', 'dnetor'),
                'author_job' => esc_html__('CEO', 'dnetor'),
                'avatar' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ],
            [
                'client_say' => esc_html__('Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis, pulvinar dapibus leo.', 'dnetor'),
                'author_name' => esc_html__('John Doe', 'dnetor'),
                'author_job' => esc_html__('CEO', 'dnetor'),
                'avatar' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ],
        ];

        $this->add_control(
            'slide_content',
            [
                'label' => esc_html__('Items', 'dnetor'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => $repeater_default,
                'title_field' => '{{ author_name }}',
            ]
        );

        $this->end_controls_section();
    }

    function register_style_slide_section()
    {
        infinite_slider_style($this);
        section_separator_icon_style($this);
    }

    function content_style_section_controls()
    {
        register_testimonial_content_style($this);
    }

    function style_image_section_controls()
    {
        register_testimonial_image_style($this);
    }

    function style_name_section_controls()
    {
        register_testimonial_name_style($this);
    }

    function style_position_section_controls()
    {
        register_testimonial_position_style($this);
    }

    function style_rating_section_controls()
    {
        register_testimonial_rating_style($this);
    }

    function style_quote_section_controls()
    {
        register_testimonial_quote_style($this, array('quote_icon_show' => 'yes'));
    }

    public function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('infinite-testimonial', $settings);
    }
}
