<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Icons_Manager;

function register_button_content($element, $condition = '')
{
    $element->start_controls_section(
        'section_button_content',
        [
            'label' => esc_html__('Button', 'dnetor'),
            'condition' => $condition,
        ]
    );

    $element->add_control(
        'button_type',
        [
            'label' => esc_html__('Type', 'dnetor'),
            'type' => Controls_Manager::SELECT,
            'default' => 'simple',
            'options' => array(
                'simple' =>  esc_html__('Simple', 'dnetor'),
                'outline' => esc_html__('Outline', 'dnetor'),
                'link'    => esc_html__('Link', 'dnetor'),
                'line-bottom'   => esc_html__('Line Bottom', 'dnetor'),
            ),
        ]
    );

    $element->add_control(
        'button_shape',
        [
            'label' => esc_html__('Shape', 'dnetor'),
            'type' => Controls_Manager::SELECT,
            'default' => 'rounded',
            'options' => array(
                'rounded' => esc_html__('Rounded', 'dnetor'),
                'square'  => esc_html__('Square', 'dnetor'),
                'round'   => esc_html__('Round', 'dnetor'),
            ),
            'condition' => [
                'button_type[value]!' => array('link', 'line-bottom'),
            ],
        ]
    );

    $element->add_control(
        'button_effect',
        [
            'label' => esc_html__('Effect', 'dnetor'),
            'type' => Controls_Manager::SELECT,
            'options' => array(
                '' => esc_html__('None', 'dnetor'),
                'flat'  => esc_html__('Flat', 'dnetor'),
            ),
            'default' => '',
            'condition' => [
                'button_type[value]' => 'simple',
            ],
        ]
    );

    $element->add_control(
        'button_text',
        [
            'label' => esc_html__('Text', 'dnetor'),
            'type' => Controls_Manager::TEXT,
            'dynamic' => [
                'active' => true,
            ],
            'label_block' => true,
            'default' => esc_html__('Click here', 'dnetor'),
            'placeholder' => esc_html__('Click here', 'dnetor'),
        ]
    );

    $element->add_control(
        'button_link',
        [
            'label' => esc_html__('Link', 'dnetor'),
            'type' => Controls_Manager::URL,
            'dynamic' => [
                'active' => true,
            ],
            'placeholder' => esc_html__('https://your-link.com', 'dnetor'),
            'default' => [
                'url' => '#',
            ],
        ]
    );

    $element->add_control(
        'icon',
        [
            'label' => esc_html__('Icon', 'dnetor'),
            'type' => Controls_Manager::ICONS,
            'separator' => 'before',
        ]
    );

    $element->add_control(
        'icon_align',
        [
            'label' => esc_html__('Icon Position', 'dnetor'),
            'type' => Controls_Manager::SELECT,
            'default' => 'left',
            'options' => [
                'left' => esc_html__('Before', 'dnetor'),
                'right' => esc_html__('After', 'dnetor'),
            ],
            'condition' => [
                'icon[value]!' => '',
            ],
        ]
    );

    $element->end_controls_section();
}

function register_button_style($element, $condition = '')
{
    $element->start_controls_section(
        'section_button_style',
        [
            'label' => esc_html__('Button', 'dnetor'),
            'tab' => Controls_Manager::TAB_STYLE,
            'condition' => $condition,
        ]
    );

    $element->add_responsive_control(
        'align',
        [
            'label' => esc_html__('Alignment', 'dnetor'),
            'type' => Controls_Manager::CHOOSE,
            'options' => dnetor_get_text_align(),
            'prefix_class' => 'elementor%s-align-',
        ]
    );

    button_common_style($element);

    $element->end_controls_section();
}

function register_button_icon_style($element, $condition = '')
{
    $element->start_controls_section(
        'section_button_icon_style',
        [
            'label' => esc_html__('Icon', 'dnetor'),
            'tab' => Controls_Manager::TAB_STYLE,
            'condition' => [
                'icon[value]!' => '',
            ],
        ]
    );

    $element->add_control(
        'icon_indent',
        [
            'label' => esc_html__('Icon Spacing', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'range' => [
                'px' => [
                    'max' => 50,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .btn-icon-right .dnetor-btn-icon' => 'margin-left: {{SIZE}}{{UNIT}};',
                '{{WRAPPER}} .btn-icon-left .dnetor-btn-icon' => 'margin-right: {{SIZE}}{{UNIT}};',
            ],
        ]
    );

    $element->add_responsive_control(
        'icon_size',
        [
            'label'      => esc_html__('Size', 'dnetor'),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => ['px', 'em', 'rem'],
            'range'      => [
                'px' => [
                    'min' => 1,
                    'max' => 200,
                ],
                '%' => [
                    'min' => 0,
                    'max' => 100,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .dnetor-btn-icon i' => 'font-size: {{SIZE}}{{UNIT}}',
                '{{WRAPPER}} .dnetor-btn-icon svg' => 'width: {{SIZE}}{{UNIT}}',
            ],
        ]
    );

    $element->start_controls_tabs('tabs_icon_style');

    $element->start_controls_tab(
        'tab_icon_normal',
        [
            'label' => esc_html__('Normal', 'dnetor'),
        ]
    );

    $element->add_control(
        'icon_color',
        [
            'label' => esc_html__('Color', 'dnetor'),
            'type' => Controls_Manager::COLOR,
            'default' => '',
            'selectors' => [
                '{{WRAPPER}} .dnetor-btn-icon i' => 'color: {{VALUE}}',
                '{{WRAPPER}} .dnetor-btn-icon svg' => 'color: {{VALUE}}',
            ],
        ]
    );

    $element->end_controls_tab();


    $element->start_controls_tab(
        'tab_icon_hover',
        [
            'label' => esc_html__('Hover', 'dnetor'),
        ]
    );

    $element->add_control(
        'icon_color_hover',
        [
            'label' => esc_html__('Color', 'dnetor'),
            'type' => Controls_Manager::COLOR,
            'default' => '',
            'selectors' => [
                '{{WRAPPER}} .dnetor-btn:hover .dnetor-btn-icon i' => 'color: {{VALUE}}',
                '{{WRAPPER}} .dnetor-btn:hover .dnetor-btn-icon svg' => 'color: {{VALUE}}',
            ],
        ]
    );

    $element->end_controls_tab();

    $element->end_controls_tabs();

    $element->end_controls_section();
}

function button_common_style($element)
{
    $element->add_group_control(
        Group_Control_Typography::get_type(),
        [
            'name' => 'typography',
            'selector' => '{{WRAPPER}} .dnetor-btn',
        ]
    );

    $element->add_group_control(
        Group_Control_Box_Shadow::get_type(),
        [
            'name' => 'button_box_shadow',
            'selector' => '{{WRAPPER}} .dnetor-btn',
        ]
    );

    $element->start_controls_tabs('tabs_button_style');

    $element->start_controls_tab(
        'tab_button_normal',
        [
            'label' => esc_html__('Normal', 'dnetor'),
        ]
    );

    $element->add_control(
        'button_text_color',
        [
            'label' => esc_html__('Text Color', 'dnetor'),
            'type' => Controls_Manager::COLOR,
            'default' => '',
            'selectors' => [
                '{{WRAPPER}} .dnetor-btn' => 'fill: {{VALUE}}; color: {{VALUE}};',
                '{{WRAPPER}} .dnetor-btn .dnetor-btn-text' => 'color: {{VALUE}};',
            ],
        ]
    );

    $element->add_control(
        'button_borders_color',
        [
            'label' => esc_html__('Border Color', 'dnetor'),
            'type' => Controls_Manager::COLOR,
            'default' => '',
            'selectors' => [
                '{{WRAPPER}} .dnetor-btn' => 'border-color: {{VALUE}};',
            ],
            'condition' => [
                'button_type!' => 'link',
            ],
        ]
    );

    $element->add_group_control(
        Group_Control_Background::get_type(),
        [
            'name' => 'button_background_gradient_color',
            'types' => ['gradient', 'classic'],
            'selector' => '{{WRAPPER}} .dnetor-btn',
            'condition' => [
                'button_type!' => ['link', 'outline'],
            ],
        ]
    );

    $element->end_controls_tab();

    $element->start_controls_tab(
        'tab_button_hover',
        [
            'label' => esc_html__('Hover', 'dnetor'),
        ]
    );

    $element->add_control(
        'button_text_color_hover',
        [
            'label' => esc_html__('Text Color', 'dnetor'),
            'type' => Controls_Manager::COLOR,
            'default' => '',
            'selectors' => [
                '{{WRAPPER}} .dnetor-btn:hover' => 'fill: {{VALUE}}; color: {{VALUE}};',
                '{{WRAPPER}} .dnetor-btn:hover .dnetor-btn-text' => 'color: {{VALUE}};',
            ],
        ]
    );

    $element->add_control(
        'button_border_color_hover',
        [
            'label' => esc_html__('Border Color', 'dnetor'),
            'type' => Controls_Manager::COLOR,
            'default' => '',
            'selectors' => [
                '{{WRAPPER}} .dnetor-btn:hover' => 'border-color: {{VALUE}};',
            ],
            'condition' => [
                'button_type!' => 'link',
            ],
        ]
    );

    $element->add_group_control(
        Group_Control_Background::get_type(),
        [
            'name' => 'button_background_gradient_color_hover',
            'types' => ['gradient', 'classic'],
            'selector' => '{{WRAPPER}} .dnetor-btn:hover',
            'condition' => [
                'button_type!' => ['link'],
            ],
        ]
    );

    $element->add_control(
        'hover_animation',
        [
            'label' => esc_html__('Hover Animation', 'dnetor'),
            'type' => Controls_Manager::HOVER_ANIMATION,
        ]
    );

    $element->end_controls_tab();

    $element->end_controls_tabs();

    $element->add_responsive_control(
        'button_width',
        [
            'label' => esc_html__('Width', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px', '%'],
            'range' => [
                'px' => [
                    'min' => 1,
                    'max' => 500,
                ],
                '%' => [
                    'min' => 1,
                    'max' => 100,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .dnetor-btn' => 'width: {{SIZE}}px;',
            ],
        ]
    );

    $element->add_responsive_control(
        'button_height',
        [
            'label' => esc_html__('Height', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px', '%'],
            'range' => [
                'px' => [
                    'min' => 1,
                    'max' => 500,
                ],
                '%' => [
                    'min' => 1,
                    'max' => 100,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .dnetor-btn' => 'height: {{SIZE}}px;',
            ],
        ]
    );

    $element->add_group_control(
        Group_Control_Border::get_type(),
        [
            'name' => 'button_border',
            'selector' => '{{WRAPPER}} .dnetor-btn',
            'separator' => 'before',
        ]
    );

    $element->add_responsive_control(
        'button_border_radius',
        [
            'label' => esc_html__('Border Radius', 'dnetor'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em', '%'],
            'selectors' => [
                '{{WRAPPER}} .dnetor-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );

    $element->add_responsive_control(
        'button_padding',
        [
            'label' => esc_html__('Padding', 'dnetor'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em', '%'],
            'selectors' => [
                '{{WRAPPER}} .dnetor-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );

    $element->add_responsive_control(
        'button_margin',
        [
            'label' => esc_html__('Margin', 'dnetor'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em', '%'],
            'selectors' => [
                '{{WRAPPER}} .dnetor-btn' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );
}

function register_tpl_button($btn_element, $settings)
{
    $wrapper_btn = [
        'dnetor-btn',
        !empty($settings['button_effect']) ? "btn-effect-{$settings['button_effect']}" : null,
        !empty($settings['button_shape']) ? "btn-{$settings['button_shape']}" : null,
        !empty($settings['button_type']) ? "btn-{$settings['button_type']}" : null,
        !empty($settings['hover_animation']) ? "elementor-animation-{$settings['hover_animation']}" : null,
        (!empty($settings['icon']) && !empty($settings['icon']['value'])) ? "btn-icon-{$settings['icon_align']}" : null,
    ];

    $wrapper_btn = array_filter($wrapper_btn);
    $btn_element->add_render_attribute('wrapper', 'class', implode(' ', $wrapper_btn));
    $btn_element->add_render_attribute('text', 'class', 'dnetor-btn-text');

    if (!empty($settings['button_link']['url'])) {
        $btn_element->add_link_attributes('wrapper', $settings['button_link']);
    }
?>
    <a <?php $btn_element->print_render_attribute_string('wrapper'); ?>>
        <?php
        if (!empty($settings['icon']) && !empty($settings['icon']['value']) && ($settings['icon_align'] === 'left')) : ?>
            <span class="dnetor-btn-icon dnetor-icons">
                <?php Icons_Manager::render_icon($settings['icon'], ['aria-hidden' => 'true']); ?>
            </span>
        <?php endif; ?>

        <?php if (!empty($settings['button_text'])) : ?>
            <span <?php $btn_element->print_render_attribute_string('text'); ?>><?php echo esc_html($settings['button_text']); ?></span>
        <?php endif; ?>

        <?php if (!empty($settings['icon']) && !empty($settings['icon']['value']) && ($settings['icon_align'] === 'right')) : ?>
            <span class="dnetor-btn-icon dnetor-icons">
                <?php Icons_Manager::render_icon($settings['icon'], ['aria-hidden' => 'true']); ?>
            </span>
        <?php endif; ?>
    </a>
<?php }

function register_repeater_tpl_button($element, $settings, $item, $show_link = true)
{
    if ($settings['enable_button'] !== 'yes') return;

    $item_id = $item['_id'];
    $item_key = 'item_' . $item_id;

    $btn_class = [
        'dnetor-btn',
        !empty($settings['button_effect']) ? "btn-effect-{$settings['button_effect']}" : null,
        !empty($settings['button_shape']) ? "btn-{$settings['button_shape']}" : null,
        !empty($settings['button_type']) ? "btn-{$settings['button_type']}" : null,
        !empty($settings['hover_animation']) ? "elementor-animation-{$settings['hover_animation']}" : null,
        (!empty($settings['icon']) && !empty($settings['icon']['value'])) ? "btn-icon-{$settings['icon_align']}" : null,
    ];

    $btn_class = array_filter($btn_class);
    $element->add_render_attribute("button{$item_key}", 'class', implode(' ', $btn_class));
    $element->add_render_attribute("text{$item_key}", 'class', 'dnetor-btn-text');

    if (!empty($item['link']['url']) && $show_link) {
        $element->add_link_attributes("button{$item_key}", $item['link']);
    }
?>
    <?php if ($show_link) : ?>
        <a <?php $element->print_render_attribute_string("button{$item_key}"); ?>>
        <?php else : ?>
            <span <?php $element->print_render_attribute_string("button{$item_key}"); ?>>
            <?php endif; ?>
            <?php
            if (!empty($settings['icon']) && !empty($settings['icon']['value']) && ($settings['icon_align'] === 'left')) : ?>
                <span class="dnetor-btn-icon dnetor-icons">
                    <?php Icons_Manager::render_icon($settings['icon'], ['aria-hidden' => 'true']); ?>
                </span>
            <?php endif; ?>

            <?php if (!empty($item['button_text'])) : ?>
                <span <?php $element->print_render_attribute_string("text{$item_key}"); ?>><?php echo esc_html($item['button_text']); ?></span>
            <?php endif; ?>

            <?php if (!empty($settings['icon']) && !empty($settings['icon']['value']) && ($settings['icon_align'] === 'right')) : ?>
                <span class="dnetor-btn-icon dnetor-icons">
                    <?php Icons_Manager::render_icon($settings['icon'], ['aria-hidden' => 'true']); ?>
                </span>
            <?php endif; ?>
            <?php if ($show_link) : ?>
        </a>
    <?php else : ?>
        </span> <?php endif; ?>
<?php }
