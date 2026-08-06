<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;

/**
 * DnetorContactForm7
 *
 * @package DEVNEX
 */
class ContactForm7 extends DnetorWidgetBase
{
    function get_name()
    {
        return 'dnetor-contact-form-7';
    }

    function get_title()
    {
        return esc_html__('Contact Form 7', 'dnetor');
    }

    function get_icon()
    {
        return 'dnetor-badge eicon-form-horizontal';
    }

    public function get_keywords()
    {
        return array('form', 'contact', 'contact form');
    }

    public function get_style_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX. 'contact-form-7'];
    }

    private function select_contact_form()
    {
        $options = array();

        if (function_exists('wpcf7')) {
            $wpcf7_form_list = get_posts(array(
                'post_type' => 'wpcf7_contact_form',
                'showposts' => 999,
            ));
            $options[0] = esc_html__('Select a Contact Form', 'dnetor');
            if (!empty($wpcf7_form_list) && !is_wp_error($wpcf7_form_list)) {
                foreach ($wpcf7_form_list as $post) {
                    $options[$post->ID] = $post->post_title;
                }
            } else {
                $options[0] = esc_html__('Create a Form First', 'dnetor');
            }
        }

        return $options;
    }


    protected function register_controls()
    {
        $this->section_content();
        $this->section_form_style();
        $this->section_button_submit_style();
    }

    private function section_content()
    {
        $this->start_controls_section(
            'section_contact',
            [
                'label' => esc_html__('Content', 'dnetor'),
            ]
        );

        $this->add_control(
            'contact_form_select',
            [
                'label' => esc_html__('Select Form', 'dnetor'),
                'type' => Controls_Manager::SELECT,
                'label_block' => true,
                'options' => $this->select_contact_form(),
                'default' => '0',
            ]
        );

        $this->end_controls_section();
    }

    private function section_form_style()
    {
        $this->start_controls_section('form_style_section', [
            'tab' => Controls_Manager::TAB_STYLE,
            'label' => esc_html__('Form Field', 'dnetor'),
        ]);

        $this->add_control(
            'form_color',
            [
                'label' => esc_html__('Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} input' => 'color: {{VALUE}};',
                    '{{WRAPPER}} textarea' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'form_background_color',
            [
                'label' => esc_html__('Background Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} input' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} textarea' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'form_border_color',
            [
                'label' => esc_html__('Border Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} input' => 'border-color: {{VALUE}};',
                    '{{WRAPPER}} textarea' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'form_placeholder_color',
            [
                'label' => esc_html__('Placeholder Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} input::placeholder' => 'color: {{VALUE}};',
                    '{{WRAPPER}} textarea::placeholder' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function section_button_submit_style()
    {
        $this->start_controls_section('button_submit_style_section', [
            'tab' => Controls_Manager::TAB_STYLE,
            'label' => esc_html__('Button Submit', 'dnetor'),
        ]);

        $this->add_control(
            'button_submit_color',
            [
                'label' => esc_html__('Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} input[type="submit"]' => 'color: {{VALUE}};',
                    '{{WRAPPER}} button[type="submit"]' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_submit_background_color',
            [
                'label' => esc_html__('Background Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} input[type="submit"]' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} button[type="submit"]' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('contact-form-7', $settings);
    }
}
