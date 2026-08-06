<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;

function register_post_wp_query($element) {
    $element->start_controls_section(
        'section_query',
        [
            'label' => esc_html__('Query', 'dnetor'),
        ]
    );

    $element->add_control(
        'source',
        [
            'label'   => esc_html__('Source', 'dnetor' ),
            'type'    => Controls_Manager::SELECT,
            'options' => [
                ''  => esc_html__( 'Default', 'dnetor' ),
                'id' => esc_html__( 'Filter ID', 'dnetor' ),
            ],
            'default' => '',
        ]
    );

    $element->add_control(
        'post__in',
        [
            'label'       => esc_html__('Search & Select', 'dnetor' ),
            'type'        => Controls_Manager::SELECT2,
            'label_block' => true,
            'multiple'    => true,
            'options'     => dnetor_post_title(),
            'condition'   => [
                'source' => 'id',
            ],
        ]
    );

    $element->add_control(
        'author', [
            'label'       => esc_html__( 'Author', 'dnetor' ),
            'type'        => Controls_Manager::SELECT2,
            'label_block' => true,
            'multiple'    => true,
            'options'     => dnetor_post_authors(),
            'condition'   => [
                'source!' => 'id',
            ],
        ]
    );

    $element->add_control(
        'post__not_in',
        [
            'label'       => esc_html__( 'Exclude', 'dnetor' ),
            'type'        => Controls_Manager::SELECT2,
            'options'     => dnetor_post_title(),
            'label_block' => true,
            'multiple'    => true,
            'condition'   => [
                'source!' => 'id',
            ],
        ]
    );

    $element->add_control(
        'orderby',
        [
            'label'   => esc_html__( 'Order By', 'dnetor' ),
            'type'    => Controls_Manager::SELECT,
            'options' => dnetor_post_order_by(),
            'default' => 'date',
        ]
    );

    $element->add_control(
        'order',
        [
            'label'   => esc_html__( 'Order', 'dnetor' ),
            'type'    => Controls_Manager::SELECT,
            'options' => [
                'asc'  => esc_html__( 'Ascending', 'dnetor' ),
                'desc' => esc_html__( 'Descending', 'dnetor' ),
            ],
            'default' => 'desc',
        ]
    );

    $element->end_controls_section();
}

function register_post_content_style($element)
{
    $element->start_controls_section(
        'section_content_style',
        [
            'label' => esc_html__('Content', 'dnetor'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]
    );

    $element->add_responsive_control('content_alignment', [
        'label' => esc_html__('Alignment', 'dnetor'),
        'type' => Controls_Manager::CHOOSE,
        'options' => dnetor_get_text_align(),
        'selectors' => [
            '{{WRAPPER}} .dnetor-post-content' => 'text-align: {{VALUE}};',
        ],
    ]);

    $element->add_group_control(
        Group_Control_Background::get_type(),
        [
            'name'     => 'content_box_background',
            'types'    => ['classic', 'gradient'],
            'selector' => '{{WRAPPER}} .dnetor-post-content',
        ]
    );

    $element->add_group_control(
        Group_Control_Box_Shadow::get_type(),
        [
            'name' => 'content_box_shadow',
            'selector' => '{{WRAPPER}} .dnetor-post-content',
        ]
    );

    $element->add_group_control(
        Group_Control_Border::get_type(),
        [
            'name' => 'content_border',
            'label' => esc_html__('Border Type', 'dnetor'),
            'selector' => '{{WRAPPER}} .dnetor-post-content',
        ]
    );

    $element->add_responsive_control(
        'content_border_radius',
        [
            'label' => esc_html__('Border Radius', 'dnetor'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em', '%'],
            'selectors' => [
                '{{WRAPPER}} .dnetor-post-content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );

    $element->add_responsive_control(
        'content_padding',
        [
            'label' => esc_html__('Padding', 'dnetor'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em', '%'],
            'selectors' => [
                '{{WRAPPER}} .dnetor-post-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );

    $element->add_responsive_control(
        'content_margin',
        [
            'label' => esc_html__('Margin', 'dnetor'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em', '%'],
            'selectors' => [
                '{{WRAPPER}} .dnetor-post-content' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );

    $element->end_controls_section();
}

function register_post_thumbnail_style($element) {
    $element->start_controls_section(
        'section_thumbnail',
        [
            'label'     => esc_html__( 'Thumbnail', 'dnetor' ),
            'tab'       => Controls_Manager::TAB_STYLE,
        ]
    );

    $element->add_group_control(
        Group_Control_Background::get_type(),
        [
            'name'     => 'thumbnail_overlay_color',
            'types'    => ['classic', 'gradient'],
            'selector' => '{{WRAPPER}} .dnetor-post-grid.overlay-01 .dnetor-post-thumbnail:before',
            'condition' => ['layout' => 'overlay-01']
        ]
    );

    $element->add_responsive_control(
        'thumbnail_width',
        [
            'label'      => esc_html__('Width', 'dnetor'),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => ['px','%'],
            'range'      => [
                'px' => [
                    'min' => 1,
                    'max' => 2000,
                ],
                '%' => [
                    'min' => 0,
                    'max' => 100,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .dnetor-post-thumbnail' => 'width: {{SIZE}}{{UNIT}}',
                '{{WRAPPER}} .dnetor-post-thumbnail img' => 'width: {{SIZE}}{{UNIT}}',
            ],
        ]
    );

    $element->add_responsive_control(
        'thumbnail_height',
        [
            'label'      => esc_html__('Height', 'dnetor'),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => ['px','%'],
            'range'      => [
                'px' => [
                    'min' => 1,
                    'max' => 2000,
                ],
                '%' => [
                    'min' => 0,
                    'max' => 100,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .dnetor-post-thumbnail' => 'height: {{SIZE}}{{UNIT}}',
                '{{WRAPPER}} .dnetor-post-thumbnail img' => 'height: {{SIZE}}{{UNIT}}',
            ],
        ]
    );

    $element->end_controls_section();
}

function register_post_title_style($element) {
    $element->start_controls_section(
        'section_title',
        [
            'label'     => esc_html__( 'Title', 'dnetor' ),
            'tab'       => Controls_Manager::TAB_STYLE,
        ]
    );

    $element->add_group_control(
        Group_Control_Typography::get_type(),
        [
            'name'     => 'post_title_typography',
            'label'    => esc_html__( 'Typography', 'dnetor' ),
            'selector' => '{{WRAPPER}} .dnetor-post-title',
        ]
    );

    $element->add_control(
        'title_color',
        [
            'label'     => esc_html__( 'Color', 'dnetor' ),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .dnetor-post-title a' => 'color: {{VALUE}};',
            ],

        ]
    );

    $element->add_control(
        'title_color_hover',
        [
            'label'     => esc_html__( 'Hover Color', 'dnetor' ),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .dnetor-post-title a:hover' => 'color: {{VALUE}};',
            ],

        ]
    );

    $element->end_controls_section();
}

function register_post_cate_style($element) {
    $element->start_controls_section(
        'section_cate',
        [
            'label'     => esc_html__( 'Category', 'dnetor' ),
            'tab'       => Controls_Manager::TAB_STYLE,
            'condition' => [
                'enable_cate' => 'yes',
            ],
        ]
    );

    $element->add_group_control(
        Group_Control_Typography::get_type(),
        [
            'name'     => 'cate_typography',
            'label'    => esc_html__( 'Typography', 'dnetor' ),
            'selector' => '{{WRAPPER}} ul.post-categories li a',
        ]
    );

    $element->start_controls_tabs('tabs_cate_style');

    $element->start_controls_tab(
        'tab_cate_normal',
        [
            'label' => esc_html__('Normal', 'dnetor'),
        ]
    );

    $element->add_control(
        'cate_color',
        [
            'label'     => esc_html__( 'Color', 'dnetor' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '',
            'selectors' => [
                '{{WRAPPER}} ul.post-categories li a' => 'color: {{VALUE}};',
            ],
        ]
    );

    $element->add_control(
        'cate_dot_color',
        [
            'label'     => esc_html__( 'Dot Color', 'dnetor' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '',
            'selectors' => [
                '{{WRAPPER}} ul.post-categories li a:before' => 'background-color: {{VALUE}};',
            ],
        ]
    );

    $element->add_control(
        'cate_border_color',
        [
            'label'     => esc_html__( 'Border Color', 'dnetor' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '',
            'selectors' => [
                '{{WRAPPER}} ul.post-categories li a' => 'border-color: {{VALUE}};',
            ],
        ]
    );

    $element->add_group_control(
        Group_Control_Background::get_type(),
        [
            'name' => 'cate_background_color',
            'types' => ['gradient', 'classic'],
            'selector' => '{{WRAPPER}} ul.post-categories li a',
        ]
    );

    $element->end_controls_tab();

    $element->start_controls_tab(
        'tab_cate_hover',
        [
            'label' => esc_html__('Hover', 'dnetor'),
        ]
    );

    $element->add_control(
        'cate_color_hover',
        [
            'label'     => esc_html__( 'Color', 'dnetor' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '',
            'selectors' => [
                '{{WRAPPER}} ul.post-categories li a:hover' => 'color: {{VALUE}};',
            ],
        ]
    );

    $element->add_control(
        'cate_dot_color_hover',
        [
            'label'     => esc_html__( 'Dot Color', 'dnetor' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '',
            'selectors' => [
                '{{WRAPPER}} ul.post-categories li a:hover:before' => 'background-color: {{VALUE}};',
            ],
        ]
    );

    $element->add_control(
        'cate_border_color_hover',
        [
            'label'     => esc_html__( 'Border Color', 'dnetor' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '',
            'selectors' => [
                '{{WRAPPER}} ul.post-categories li a:hover' => 'border-color: {{VALUE}};',
            ],
        ]
    );

    $element->add_group_control(
        Group_Control_Background::get_type(),
        [
            'name' => 'cate_background_color_hover',
            'types' => ['gradient', 'classic'],
            'selector' => '{{WRAPPER}} ul.post-categories li a:hover',
        ]
    );

    $element->end_controls_tab();

    $element->end_controls_tabs();

    $element->add_control(
        'list_cate_background_color',
        [
            'label' => esc_html__('List Background Color', 'dnetor'),
            'type' => Controls_Manager::COLOR,
            'default' => '',
            'selectors' => [
                '{{WRAPPER}} ul.post-categories' => 'background-color: {{VALUE}};',
            ],
            'condition' => [
                'layout' => 'grid-02'
            ]
        ]
    );

    $element->add_responsive_control(
        'cate_border_radius',
        [
            'label' => esc_html__('Border Radius', 'dnetor'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px','%'],
            'selectors' => [
                '{{WRAPPER}} ul.post-categories li a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
            'separator' => 'before',
        ]
    );

    $element->add_responsive_control(
        'cate_padding',
        [
            'label' => esc_html__('Padding', 'dnetor'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px','%'],
            'selectors' => [
                '{{WRAPPER}} ul.post-categories li a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );

    $element->add_responsive_control(
        'cate_margin',
        [
            'label' => esc_html__('Margin', 'dnetor'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px','%'],
            'selectors' => [
                '{{WRAPPER}} ul.post-categories' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );

    $element->end_controls_section();
}

function register_post_excerpt_style($element) {
    $element->start_controls_section(
        'section_excerpt',
        [
            'label'     => esc_html__( 'Excerpt', 'dnetor' ),
            'tab'       => Controls_Manager::TAB_STYLE,
            'condition' => [
                'enable_excerpt' => 'yes',
            ],
        ]
    );

    $element->add_control(
        'excerpt_trim_words',
        [
            'label' => esc_html__('Trim words', 'dnetor'),
            'type'  => Controls_Manager::NUMBER,
            'min'   => 1,
            'max'   => 30,
            'step'  => 1,
            'default' => 20,
        ]
    );

    $element->add_control(
        'excerpt_color',
        [
            'label'     => esc_html__( 'Color', 'dnetor' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '',
            'selectors' => [
                '{{WRAPPER}} .dnetor-post-excerpt' => 'color: {{VALUE}};',
            ],
        ]
    );

    $element->add_group_control(
        Group_Control_Typography::get_type(),
        [
            'name'     => 'excerpt_typography',
            'label'    => esc_html__( 'Typography', 'dnetor' ),
            'selector' => '{{WRAPPER}} .dnetor-post-excerpt',
        ]
    );

    $element->add_responsive_control(
        'excerpt_margin',
        [
            'label' => esc_html__('Margin', 'dnetor'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px','%'],
            'selectors' => [
                '{{WRAPPER}} .dnetor-post-excerpt' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );

    $element->end_controls_section();
}

function register_post_meta_style($element) {
    $element->start_controls_section(
        'section_meta',
        [
            'label'     => esc_html__( 'Meta', 'dnetor' ),
            'tab'       => Controls_Manager::TAB_STYLE,
        ]
    );

    $element->add_control('author_heading', [
        'label'     => esc_html__('Author', 'dnetor'),
        'type'      => Controls_Manager::HEADING,
    ]);

    $element->add_control(
        'author_color',
        [
            'label'     => esc_html__( 'Color', 'dnetor' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '',
            'selectors' => [
                '{{WRAPPER}} .dnetor-post-author' => 'color: {{VALUE}};',
                '{{WRAPPER}} .dnetor-post-author a' => 'color: {{VALUE}};',
            ],
        ]
    );

    $element->add_control(
        'author_hover_color',
        [
            'label'     => esc_html__( 'Hover Color', 'dnetor' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '',
            'selectors' => [
                '{{WRAPPER}} .dnetor-post-author:hover' => 'color: {{VALUE}};',
                '{{WRAPPER}} .dnetor-post-author:hover a' => 'color: {{VALUE}};',
            ],
        ]
    );

    $element->add_group_control(
        Group_Control_Typography::get_type(),
        [
            'name'     => 'author_typography',
            'label'    => esc_html__( 'Typography', 'dnetor' ),
            'selector' => '{{WRAPPER}} .dnetor-post-author',
        ]
    );

    $element->add_control('date_heading', [
        'label'     => esc_html__('Date', 'dnetor'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
    ]);

    $element->add_control(
        'date_color',
        [
            'label'     => esc_html__( 'Color', 'dnetor' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '',
            'selectors' => [
                '{{WRAPPER}} .dnetor-post-date' => 'color: {{VALUE}};',
            ],
        ]
    );

    $element->add_group_control(
        Group_Control_Typography::get_type(),
        [
            'name'     => 'date_typography',
            'label'    => esc_html__( 'Typography', 'dnetor' ),
            'selector' => '{{WRAPPER}} .dnetor-post-date',
        ]
    );

    $element->add_responsive_control(
        'meta_margin',
        [
            'label' => esc_html__('Margin', 'dnetor'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px','%'],
            'selectors' => [
                '{{WRAPPER}} .dnetor-post-meta' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
            'separator' => 'before',
        ]
    );

    $element->end_controls_section();
}

function register_post_read_more_style($element) {
    $element->start_controls_section(
        'section_button',
        [
            'label'     => esc_html__( 'Button', 'dnetor' ),
            'tab'       => Controls_Manager::TAB_STYLE,
            'condition' => [
                'enable_button' => 'yes',
            ],
        ]
    );

    $element->add_control(
        'button_color',
        [
            'label'     => esc_html__( 'Color', 'dnetor' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '',
            'selectors' => [
                '{{WRAPPER}} .dnetor-btn' => 'color: {{VALUE}};',
            ],
        ]
    );

    $element->add_group_control(
        Group_Control_Typography::get_type(),
        [
            'name'     => 'button_typography',
            'label'    => esc_html__( 'Typography', 'dnetor' ),
            'selector' => '{{WRAPPER}} .dnetor-btn',
        ]
    );

    $element->add_responsive_control(
        'button_margin',
        [
            'label' => esc_html__('Margin', 'dnetor'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px','%'],
            'selectors' => [
                '{{WRAPPER}} .dnetor-btn' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );

    $element->end_controls_section();
}

function dnetor_post_title() {
    $post = get_posts( [
        'post_type'      => 'post',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
    ] );

    $post_list = wp_list_pluck( $post, 'post_title', 'ID');
    if ( ! empty( $post_list ) ) {
        return $post_list;
    }

    return array();
}


function dnetor_post_authors() {
    $authors = get_users( [
        'has_published_posts'  => true,
        'fields'               => [
            'ID',
            'display_name',
        ],
    ] );

    $author_list = wp_list_pluck( $authors, 'display_name', 'ID' );
    if ( ! empty( $author_list ) ) {
        return $author_list;
    }

    return array();
}

function dnetor_post_order_by() {
    $order_by = array(
        'ID'            => esc_html__( 'Post ID', 'dnetor' ),
        'author'        => esc_html__( 'Post Author', 'dnetor' ),
        'title'         => esc_html__( 'Title', 'dnetor' ),
        'date'          => esc_html__( 'Date', 'dnetor' ),
        'modified'      => esc_html__( 'Last Modified Date', 'dnetor' ),
        'parent'        => esc_html__( 'Parent Id', 'dnetor' ),
        'rand'          => esc_html__( 'Random', 'dnetor' ),
        'comment_count' => esc_html__( 'Comment Count', 'dnetor' ),
        'menu_order'    => esc_html__( 'Menu Order', 'dnetor' ),
    );

    return $order_by;
}

function dnetor_post_wp_query($element) {
    $array = array(
        'post_type' => 'post',
        'posts_per_page' => $element['posts_per_page'],
        'orderby' => $element['orderby'],
        'order' => $element['order'],
    );
    if(!empty($element['offset'])){
        $array['offset'] = $element['offset'];
    }
    if(!empty($element['post__in']) && $element['source'] === 'id'){
        $array['post__in'] = $element['post__in'];
    }
    if(!empty($element['author']) && $element['source'] !== 'id'){
        $array['author__in'] = $element['author'];
    }
    if(!empty($element['post__not_in']) && $element['source'] !== 'id'){
        $array['post__not_in'] = $element['post__not_in'];
    }

    return new WP_Query($array);
}