<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Icons_Manager;
use Elementor\Group_Control_Typography;

class Breadcrumbs extends DnetorWidgetBase
{
    public function get_name()
    {
        return 'dnetor-breadcrumbs';
    }

    public function get_title()
    {
        return esc_html__('Breadcrumbs', 'dnetor');
    }

    public function get_icon()
    {
        return 'dnetor-badge eicon-product-breadcrumbs';
    }

    public function get_keywords()
    {
        return array('breadcrumbs', 'dnetor', 'dnetor breadcrumbs');
    }

    public function get_style_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'breadcrumbs'];
    }

    protected function register_controls()
    {
        $this->section_content();
        $this->section_content_style();
        $this->section_separator();
        $this->section_icon();
    }

    private function section_content()
    {

        $this->start_controls_section('content_section', [
            'label' => esc_html__('Content', 'dnetor'),
        ]);


        $this->add_responsive_control(
            'align',
            [
                'label' => esc_html__('Alignment', 'dnetor'),
                'type' => Controls_Manager::CHOOSE,
                'options' => dnetor_get_text_align(),
                'prefix_class' => 'elementor%s-align-',
            ]
        );

        $this->add_control(
            'separator_type',
            [
                'label' => esc_html__('Separator Type', 'dnetor'),
                'type' => Controls_Manager::SELECT,
                'default' => '',
                'options' => [
                    '' => esc_html__('Default', 'dnetor'),
                    'separator-arrow' => esc_html__('Arrow', 'dnetor'),
                ],
            ]
        );

        $this->add_control(
            'enable_archive',
            [
                'label' => esc_html__('Enable Archives', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Show', 'dnetor'),
                'label_off' => esc_html__('Hide', 'dnetor'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'enable_categories',
            [
                'label' => esc_html__('Enable Categories', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Show', 'dnetor'),
                'label_off' => esc_html__('Hide', 'dnetor'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'enable_icon',
            [
                'label' => esc_html__('Enable Icon', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Show', 'dnetor'),
                'label_off' => esc_html__('Hide', 'dnetor'),
                'return_value' => 'yes',
                'default' => '',
            ]
        );

        $this->add_control(
            'icon',
            [
                'label' => esc_html__('Icon', 'dnetor'),
                'type' => Controls_Manager::ICONS,
                'condition' => [
                    'enable_icon' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'enable_label_home',
            [
                'label' => esc_html__('Enable Label', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Show', 'dnetor'),
                'label_off' => esc_html__('Hide', 'dnetor'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'home_label',
            [
                'type' => Controls_Manager::TEXT,
                'dynamic' => [
                    'active' => true,
                ],
                'label_block' => true,
                'default' => esc_html__('Home', 'dnetor'),
                'placeholder' => esc_html__('Home', 'dnetor'),
                'condition' => [
                    'enable_label_home' => 'yes',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function section_content_style()
    {

        $this->start_controls_section(
            'section_content_style',
            [
                'label' => esc_html__('Content', 'dnetor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'typography',
                'selector' => '{{WRAPPER}} .breadcrumb-item',
            ]
        );

        $this->add_control(
            'breadcrumb_text_color',
            [
                'label' => esc_html__('Text Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .breadcrumb-item' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->start_controls_tabs('tabs_breadcrumb_style');

        $this->start_controls_tab(
            'tab_breadcrumb_normal',
            [
                'label' => esc_html__('Normal', 'dnetor'),
            ]
        );

        $this->add_control(
            'breadcrumb_color_link',
            [
                'label' => esc_html__('Link Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .breadcrumb-item a' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_breadcrumb_hover',
            [
                'label' => esc_html__('Hover', 'dnetor'),
            ]
        );

        $this->add_control(
            'breadcrumb_color_link_hover',
            [
                'label' => esc_html__('Link Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .breadcrumb-item a:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();


        $this->end_controls_section();
    }

    private function section_separator()
    {

        $this->start_controls_section(
            'section_breadcrumb_separator',
            [
                'label' => esc_html__('Separator', 'dnetor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'breadcrumb_color_separator',
            [
                'label' => esc_html__('Text Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .breadcrumb-item + .breadcrumb-item::before' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'breadcrumb_bg_color_separator',
            [
                'label' => esc_html__('Background Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .breadcrumb-item + .breadcrumb-item::before' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'breadcrumb_separator_size',
            [
                'label' => esc_html__('Font Size', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .breadcrumb-item + .breadcrumb-item::before' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'breadcrumb_separator_spacing',
            [
                'label' => esc_html__('Spacing', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .breadcrumb-item + .breadcrumb-item' => 'margin-left: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .breadcrumb-item + .breadcrumb-item::before' => 'margin-right: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'breadcrumb_separator_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'dnetor'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .breadcrumb-item + .breadcrumb-item::before' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'breadcrumb_separator_padding',
            [
                'label' => esc_html__('Padding', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .breadcrumb-item + .breadcrumb-item::before' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function section_icon()
    {

        $this->start_controls_section(
            'section_icon',
            [
                'label' => esc_html__('Icon', 'dnetor'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'enable_icon' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'breadcrumb_size_icon',
            [
                'label' => esc_html__('Font Size', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .breadcrumb-icon' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'enable_icon' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_spacing',
            [
                'label' => esc_html__('Spacing', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .breadcrumb-icon' => 'padding-right: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'breadcrumb_color_icon',
            [
                'label' => esc_html__('Text Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .breadcrumb-icon' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .breadcrumb-icon svg path' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    public function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('breadcrumbs', $settings);
    }

    public function dnetor_breadcrumbs_markup()
    {
        $settings = $this->get_settings_for_display();
        $html_markup = '';

        $html_markup .= $this->dnetor_get_home_breadcrumb();

        if (class_exists('WooCommerce') && ((is_woocommerce() && is_archive() && !is_shop()) || is_cart() || is_checkout() || is_account_page())) {
            $html_markup .= $this->dnetor_get_shop_page();
        }

        if (is_singular()) {
            $html_markup .= $this->dnetor_get_post_type_archive();
            if($settings['enable_categories'] === 'yes'){
                $html_markup .= $this->dnetor_get_post_terms();
            }
            $html_markup .= $this->dnetor_get_breadcrumb_leaf_markup();
        } else {
            if (is_home() && !is_front_page()) {
                $html_markup .= $this->dnetor_get_single_breadcrumb_markup(get_the_title(get_option('page_for_posts')));
            } elseif (is_post_type_archive()) {
                $html_markup .= $this->dnetor_get_post_type_archive(false);
                if (is_search()) {
                    $html_markup .= $this->dnetor_get_breadcrumb_leaf_markup('search');
                }
            } elseif (is_tax() || is_tag() || is_category()) {
                if (is_tag()) {
                    $html_markup .= esc_html__('Tag:', 'dnetor');
                }
                $html_markup .= $this->dnetor_get_taxonomies();
                $html_markup .= $this->dnetor_get_breadcrumb_leaf_markup('term');
            } elseif (is_date()) {
                global $wp_locale;
                $year = get_the_date('Y');
                if (is_year()) {
                    $html_markup .= $this->dnetor_get_breadcrumb_leaf_markup('year');
                } elseif (is_month()) {
                    $html_markup .= $this->dnetor_get_single_breadcrumb_markup($year, get_year_link($year));
                    $html_markup .= $this->dnetor_get_breadcrumb_leaf_markup('month');
                } elseif (is_day()) {
                    $month = get_the_date('m');
                    $month_name = $wp_locale->get_month($month);
                    $html_markup .= $this->dnetor_get_single_breadcrumb_markup($year, get_year_link($year));
                    $html_markup .= $this->dnetor_get_single_breadcrumb_markup($month_name, get_month_link($year, $month));
                    $html_markup .= $this->dnetor_get_single_breadcrumb_markup('day');
                }
            } elseif (is_author()) {
                $html_markup .= $this->dnetor_get_breadcrumb_leaf_markup('author');
            } elseif (is_search()) {
                $html_markup .= $this->dnetor_get_breadcrumb_leaf_markup('search');
            } elseif (is_404()) {
                $html_markup .= $this->dnetor_get_breadcrumb_leaf_markup('404');
            }
        }

        if ($html_markup) {
            echo '<ol class="dnetor-breadcrumbs ' . esc_attr($settings['separator_type']) . '">' . wp_kses_post($html_markup) . '</ol>';
        }
    }

    private function dnetor_get_single_breadcrumb_markup($title, $link = '', $micro_data = true)
    {
        $micro_data_url = $micro_data ? 'itemprop="url"' : '';
        $breadcrumb_content = $link ? '<a ' . $micro_data_url . ' href="' . esc_url($link) . '">' . esc_html($title) . '</a>' : esc_html($title);
        return '<li class="breadcrumb-item">' . $breadcrumb_content . '</li>';
    }

    private function dnetor_get_home_breadcrumb()
    {
        $settings = $this->get_settings_for_display();
        if ($settings['enable_label_home'] === 'yes') {
           if (!empty($settings['icon']['value'])) : ?>
		        <span class="breadcrumb-icon dnetor-icons"><?php Icons_Manager::render_icon($settings['icon']); ?></span>
	        <?php endif;
            $home_label = !empty($settings['home_label']) ? $settings['home_label'] : esc_html__('Home', 'dnetor');
            $output = $this->dnetor_get_single_breadcrumb_markup($home_label, get_home_url('/'));
            return $output;
        }
    }

    private function dnetor_get_shop_page($linked = true)
    {
        $settings = $this->get_settings_for_display();
        $post_type = 'product';
        $shop_page_name = wc_get_page_id('shop') ? get_the_title(wc_get_page_id('shop')) : get_post_type_object($post_type)->labels->name;
        $link = $linked ? get_post_type_archive_link($post_type) : '';
        return ($settings['enable_archive'] === 'yes') ? $this->dnetor_get_single_breadcrumb_markup($shop_page_name, $link) : '';
    }

    private function dnetor_get_post_type_archive($linked = true)
    {
        $settings = $this->get_settings_for_display();
        $post = get_post(get_queried_object_id());
        $post_type = isset($post->post_type) ? $post->post_type : (get_post_type() ?: '');
        $post_type_object = get_post_type_object($post_type);
        if (!is_object($post_type_object)) return '';
        $archive_title = isset($post_type_object->label) && !empty($post_type_object->label) ? $post_type_object->label : (isset($post_type_object->labels->menu_name) && !empty($post_type_object->labels->menu_name) ? $post_type_object->labels->menu_name : $post_type_object->name);
        $link = $linked ? get_post_type_archive_link($post_type) : '';
        if ($post_type === 'post') $archive_title = esc_html__('Blogs', 'dnetor');
        return ($settings['enable_archive'] === 'yes') ? $this->dnetor_get_single_breadcrumb_markup($archive_title, $link) : '';
    }

    private function dnetor_get_breadcrumb_leaf_markup($object_type = '')
    {
        global $wp_query, $wp_locale;
        $post = get_post(get_queried_object_id());
        switch ($object_type) {
            case 'term':
                $term = $wp_query->get_queried_object();
                $title = $term->name;
                break;
            case 'year':
                $title = esc_html(get_the_date('Y'));
                break;
            case 'month':
                $title = $wp_locale->get_month(get_the_date('m'));
                break;
            case 'day':
                $title = get_the_date('d');
                break;
            case 'author':
                $user = $wp_query->get_queried_object();
                $title = $user->display_name;
                break;
            case 'search':
                $title = esc_html__('Search:', 'dnetor') . ' ' . esc_html(get_search_query());
                break;
            case '404':
                $title = esc_html__('Page Not Found', 'dnetor');
                break;
            default:
                $title = get_the_title($post->ID);
                break;
        }
        return '<li class="breadcrumb-item active">' . esc_html($title) . '</li>';
    }

    private function dnetor_get_post_terms()
    {
        $terms_markup = '';
        $post = get_post(get_queried_object_id());

        $taxonomy = ($post->post_type === 'post') ? 'category' : $post->post_type . '_cat';
        if (empty($taxonomy)) {
            return $terms_markup;
        }

        $terms = wp_get_object_terms($post->ID, $taxonomy);

        if (empty($terms) || is_wp_error($terms)) {
            return $terms_markup;
        }

        $terms_by_id = [];
        foreach ($terms as $term) {
            $terms_by_id[$term->term_id] = $term;
        }

        foreach ($terms as $term) {
            unset($terms_by_id[$term->parent]);
        }

        if (count($terms_by_id) == 1) {
            $terms = [array_shift($terms_by_id)];
        }

        if (count($terms) == 1) {
            $term_parent = $terms[0]->parent;

            if ($term_parent) {
                $term_tree = get_ancestors($terms[0]->term_id, $taxonomy);
                $term_tree = array_reverse($term_tree);
                $term_tree[] = get_term($terms[0]->term_id, $taxonomy);

                foreach ($term_tree as $term_id) {
                    $term_object = get_term($term_id, $taxonomy);
                    $terms_markup .= $this->dnetor_get_single_breadcrumb_markup($term_object->name, get_term_link($term_object));
                }
            } else {
                $terms_markup = $this->dnetor_get_single_breadcrumb_markup($terms[0]->name, get_term_link($terms[0]));
            }
        } else {
            $terms_markup .= '<li class="breadcrumb-item">';
            $i = 1;

            foreach ($terms as $term) {
                $breadcrumb_content = $term->name;
                if ($i == count($terms)) {
                    $terms_markup .= '<a itemprop="url" href="' . esc_url(get_term_link($term)) . '">' . esc_html($breadcrumb_content) . '</a>';
                } else {
                    $terms_markup .= '<a href="' . esc_url(get_term_link($term)) . '">' . esc_html($breadcrumb_content) . '</a>';
                    $terms_markup .= ',&nbsp;';
                }
                $i++;
            }
            $terms_markup .= '</li>';
        }

        return $terms_markup;
    }

    private function dnetor_get_taxonomies()
    {
        global $wp_query;
        $term = $wp_query->get_queried_object();
        $terms_markup = '';

        if (0 != $term->parent && is_taxonomy_hierarchical($term->taxonomy)) {
            $term_ancestors = get_ancestors($term->term_id, $term->taxonomy);
            $term_ancestors = array_reverse($term_ancestors);
            foreach ($term_ancestors as $term_ancestor) {
                $term_object = get_term($term_ancestor, $term->taxonomy);
                $terms_markup .= $this->dnetor_get_single_breadcrumb_markup($term_object->name, get_term_link($term_object->term_id, $term->taxonomy));
            }
        }

        return $terms_markup;
    }
}
