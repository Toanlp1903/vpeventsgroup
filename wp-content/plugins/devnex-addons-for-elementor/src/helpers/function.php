<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Get text align
 *
 */
function dnetor_get_text_align()
{
    return apply_filters(
        'dnetor_get_text_align',
        array(
            'left' => [
                'title' => esc_html__('Left', 'dnetor'),
                'icon' => 'eicon-text-align-left',
            ],
            'center' => [
                'title' => esc_html__('Center', 'dnetor'),
                'icon' => 'eicon-text-align-center',
            ],
            'right' => [
                'title' => esc_html__('Right', 'dnetor'),
                'icon' => 'eicon-text-align-right',
            ]
        )
    );
}

/**
 * Get alignment
 *
 */
function dnetor_get_alignment()
{
    return apply_filters(
        'dnetor_get_alignment',
        array(
            'flex-start' => [
                'title' => esc_html__('Left', 'dnetor'),
                'icon' => 'eicon-h-align-left',
            ],
            'center' => [
                'title' => esc_html__('Center', 'dnetor'),
                'icon' => 'eicon-h-align-center',
            ],
            'flex-end' => [
                'title' => esc_html__('Right', 'dnetor'),
                'icon' => 'eicon-h-align-right',
            ]
        )
    );
}

/**
 * Get vertical
 *
 */
function dnetor_get_vertical()
{
    return apply_filters(
        'dnetor_get_vertical',
        array(
            'start' => [
                'title' => esc_html__('Top', 'dnetor'),
                'icon' => 'eicon-v-align-top',
            ],
            'center' => [
                'title' => esc_html__('Middle', 'dnetor'),
                'icon' => 'eicon-v-align-middle',
            ],
            'end' => [
                'title' => esc_html__('Bottom', 'dnetor'),
                'icon' => 'eicon-v-align-bottom',
            ],
        )
    );
}

/**
 * Get heading tags
 *
 */
function dnetor_get_heading_tags()
{
    return apply_filters('dnetor_get_heading_tags', array(
        'h1' => esc_html__('H1', 'dnetor'),
        'h2' => esc_html__('H2', 'dnetor'),
        'h3' => esc_html__('H3', 'dnetor'),
        'h4' => esc_html__('H4', 'dnetor'),
        'h5' => esc_html__('H5', 'dnetor'),
        'h6' => esc_html__('H6', 'dnetor'),
        'div' => esc_html__('div', 'dnetor'),
        'span' => esc_html__('span', 'dnetor'),
        'p' => esc_html__('p', 'dnetor')
    ));
}

/**
 * Get image effect
 *
 */
function dnetor_get_image_effect()
{
    return apply_filters('dnetor_get_image_effect', array(
        ''             => esc_html__('Choose Animation', 'dnetor'),
        'zoom-in'      => esc_html__('Zoom In', 'dnetor'),
        'zoom-out'     => esc_html__('Zoom Out', 'dnetor'),
        'rotate'       => esc_html__('Rotate', 'dnetor'),
        'slide-left'   => esc_html__('Slide Left', 'dnetor'),
        'slide-right'  => esc_html__('Slide Right', 'dnetor'),
        'slide-top'    => esc_html__('Slide Top', 'dnetor'),
        'slide-bottom' => esc_html__('Slide Bottom', 'dnetor'),
    ));
}

/**
 * Get motion effect
 *
 */
function dnetor_get_motion_effect()
{
    return apply_filters('dnetor_get_motion_effect', array(
        '' => esc_html__('None', 'dnetor'),
        'spin' => esc_html__('Spin', 'dnetor'),
        'jump' => esc_html__('Jump', 'dnetor'),
    ));
}

/**
 * Get scroll effect
 *
 */
function dnetor_get_scroll_effect()
{
    return apply_filters('dnetor_get_scroll_effect', array(
        '' => esc_html__('None', 'dnetor'),
        'vertical' => esc_html__('Vertical', 'dnetor'),
        'horizontal' => esc_html__('Horizontal', 'dnetor'),
        'rotate' => esc_html__('Rotate', 'dnetor'),
        'scale' => esc_html__('Scale', 'dnetor'),
    ));
}

/**
 * Get page templates
 *
 */
function dnetor_get_page_templates($type = null)
{
    $args = ['post_type' => 'elementor_library', 'posts_per_page' => -1,];
    if ($type) {
        $args['tax_query'] = [
            [
                'taxonomy' => 'elementor_library_type',
                'field'    => 'slug',
                'terms'    => $type,
            ],
        ];
    }
    $page_templates = get_posts($args);
    $options        = array();
    if (!empty($page_templates) && !is_wp_error($page_templates)) {
        foreach ($page_templates as $post) {
            $options[$post->ID] = $post->post_title;
        }
    }
    return $options;
}

/**
 *  Fontawesome icon
 */

function dnetor_render_fontawesome_icon($className = '')
{
    return '<i class="' . $className . '"></i>';
}

/**
 * Get template
 */
if (!function_exists('dnetor_get_template')) {
    function dnetor_get_template($template_name, $args = array(), $template_path = '', $default_path = '')
    {
        $locate_template = function ($template_name, $template_path = '', $default_path = '') {
            // $inc_path = str_replace('inc/', '',  plugin_dir_path(__FILE__));
            $inc_path = plugin_dir_path(__FILE__);

            if (!$template_path) {
                $template_path = $inc_path;
            }

            if (!$default_path) {
                $default_path = $inc_path . 'templates/';
            }

            $template = locate_template(
                array(
                    trailingslashit($template_path) . $template_name,
                    $template_name
                )
            );

            return ($template) ? $template : $default_path . $template_name;
        };

        if (!empty($args) && is_array($args)) {
            extract($args);
        }

        $located = $locate_template($template_name, $template_path, $default_path);
        if (!file_exists($located)) {
            _doing_it_wrong(__FUNCTION__, sprintf('<code>%s</code> does not exist.', esc_html($located)), '1.0');
            return;
        }
        include($located);
    }
}
