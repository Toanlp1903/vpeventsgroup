<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Embed;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Css_Filter;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Core\Kits\Documents\Tabs\Global_Colors;
use Elementor\Modules\DynamicTags\Module as TagsModule;

/**
 * DnetorVideoPopup
 *
 * @package DEVNEX
 */
class videoPopup extends DnetorWidgetBase
{
    function get_name()
    {
        return 'dnetor-video-popup';
    }

    function get_title()
    {
        return esc_html__('Video Popup', 'dnetor');
    }

    function get_icon()
    {
        return 'dnetor-badge eicon-youtube';
    }

    public function get_keywords()
    {
        return ['dnetor', 'video', 'player', 'embed', 'youtube', 'vimeo', 'dailymotion'];
    }

    public function get_style_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'video-popup'];
    }


    protected function register_controls()
    {
        $this->section_button();
        $this->section_video();

        $this->register_button_style();
        $this->register_button_icon_style();
    }

    private function section_button()
    {

        $this->start_controls_section(
            'section_button_content',
            [
                'label' => esc_html__('Button', 'dnetor')
            ]
        );

        $this->add_control(
            'button_type',
            [
                'label' => esc_html__('Type', 'dnetor'),
                'type' => Controls_Manager::SELECT,
                'default' => 'classic',
                'options' => array(
                    'classic' => esc_html__('Classic', 'dnetor'),
                    'outline' => esc_html__('Outline', 'dnetor'),
                    'link'    => esc_html__('Link', 'dnetor'),
                ),
                'condition' => [
                    'button_shape!' => 'circle',
                ],
            ]
        );

        $this->add_control(
            'button_shape',
            [
                'label' => esc_html__('Shape', 'dnetor'),
                'type' => Controls_Manager::SELECT,
                'default' => 'rounded',
                'options' => array(
                    'rounded' => esc_html__('Rounded', 'dnetor'),
                    'square'  => esc_html__('Square', 'dnetor'),
                    'round'   => esc_html__('Round', 'dnetor'),
                    'circle'   => esc_html__('Circle', 'dnetor'),
                ),
                'condition' => [
                    'button_type[value]!' => 'link',
                ],
            ]
        );
        $this->add_control(
            'button_effect',
            [
                'label' => esc_html__('Effect', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'label_off' => esc_html__('Hide', 'dnetor'),
                'label_on' => esc_html__('Show', 'dnetor'),
                'default' => 'yes',
                'condition' => [
                    "button_shape" => "circle"
                ]
            ]
        );

        $this->add_control('button_effect_color', [
            'label'     => esc_html__('Effect Color', 'dnetor'),
            'type'      => Controls_Manager::COLOR,
            'global' => [
                'default' => Global_Colors::COLOR_ACCENT,
            ],
            'selectors' => [
                '{{WRAPPER}} .dnetor-btn-video-popup' => '--ripple-effect-color: {{VALUE}};',
            ],
            'condition' => [
                "button_effect" => "yes"
            ]
        ]);

        $this->add_control(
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

        $this->add_control(
            'icon',
            [
                'label' => esc_html__('Icon', 'dnetor'),
                'type' => Controls_Manager::ICONS,
                'separator' => 'before',
            ]
        );

        $this->add_control(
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

        $this->end_controls_section();
    }

    private function section_video()
    {
        $this->start_controls_section(
            'section_video',
            [
                'label' => esc_html__('Video', 'dnetor')
            ]
        );

        $this->add_control(
            'video_type',
            [
                'label' => esc_html__('Source', 'dnetor'),
                'type' => Controls_Manager::SELECT,
                'default' => 'youtube',
                'options' => [
                    'youtube' => esc_html__('YouTube', 'dnetor'),
                    'vimeo' => esc_html__('Vimeo', 'dnetor'),
                    'dailymotion' => esc_html__('Dailymotion', 'dnetor'),
                    'hosted' => esc_html__('Self Hosted', 'dnetor'),
                ],
                'frontend_available' => true,
            ]
        );

        $this->add_control(
            'youtube_url',
            [
                'label' => esc_html__('Link', 'dnetor'),
                'type' => Controls_Manager::TEXT,
                'dynamic' => [
                    'active' => true,
                    'categories' => [
                        TagsModule::POST_META_CATEGORY,
                        TagsModule::URL_CATEGORY,
                    ],
                ],
                'placeholder' => esc_html__('Enter your URL', 'dnetor') . ' (YouTube)',
                'default' => 'https://www.youtube.com/watch?v=XHOmBV4js_E',
                'label_block' => true,
                'condition' => [
                    'video_type' => 'youtube',
                ],
                'frontend_available' => true,
            ]
        );

        $this->add_control(
            'vimeo_url',
            [
                'label' => esc_html__('Link', 'dnetor'),
                'type' => Controls_Manager::TEXT,
                'dynamic' => [
                    'active' => true,
                    'categories' => [
                        TagsModule::POST_META_CATEGORY,
                        TagsModule::URL_CATEGORY,
                    ],
                ],
                'placeholder' => esc_html__('Enter your URL', 'dnetor') . ' (Vimeo)',
                'default' => 'https://vimeo.com/235215203',
                'label_block' => true,
                'condition' => [
                    'video_type' => 'vimeo',
                ],
            ]
        );

        $this->add_control(
            'dailymotion_url',
            [
                'label' => esc_html__('Link', 'dnetor'),
                'type' => Controls_Manager::TEXT,
                'dynamic' => [
                    'active' => true,
                    'categories' => [
                        TagsModule::POST_META_CATEGORY,
                        TagsModule::URL_CATEGORY,
                    ],
                ],
                'placeholder' => esc_html__('Enter your URL', 'dnetor') . ' (Dailymotion)',
                'default' => 'https://www.dailymotion.com/video/x6tqhqb',
                'label_block' => true,
                'condition' => [
                    'video_type' => 'dailymotion',
                ],
            ]
        );

        $this->add_control(
            'insert_url',
            [
                'label' => esc_html__('External URL', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'condition' => [
                    'video_type' => 'hosted',
                ],
            ]
        );

        $this->add_control(
            'hosted_url',
            [
                'label' => esc_html__('Choose File', 'dnetor'),
                'type' => Controls_Manager::MEDIA,
                'dynamic' => [
                    'active' => true,
                    'categories' => [
                        TagsModule::MEDIA_CATEGORY,
                    ],
                ],
                'media_type' => 'video',
                'condition' => [
                    'video_type' => 'hosted',
                    'insert_url' => '',
                ],
            ]
        );

        $this->add_control(
            'external_url',
            [
                'label' => esc_html__('URL', 'dnetor'),
                'type' => Controls_Manager::URL,
                'autocomplete' => false,
                'options' => false,
                'label_block' => true,
                'show_label' => false,
                'dynamic' => [
                    'active' => true,
                    'categories' => [
                        TagsModule::POST_META_CATEGORY,
                        TagsModule::URL_CATEGORY,
                    ],
                ],
                'media_type' => 'video',
                'placeholder' => esc_html__('Enter your URL', 'dnetor'),
                'condition' => [
                    'video_type' => 'hosted',
                    'insert_url' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'video_options',
            [
                'label' => esc_html__('Video Options', 'dnetor'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'mute',
            [
                'label' => esc_html__('Mute', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'frontend_available' => true,
            ]
        );

        $this->add_control(
            'loop',
            [
                'label' => esc_html__('Loop', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'condition' => [
                    'video_type!' => 'dailymotion',
                ],
                'frontend_available' => true,
            ]
        );

        $this->add_control(
            'controls',
            [
                'label' => esc_html__('Player Controls', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'label_off' => esc_html__('Hide', 'dnetor'),
                'label_on' => esc_html__('Show', 'dnetor'),
                'default' => 'yes',
                'condition' => [
                    'video_type!' => 'vimeo',
                ],
                'frontend_available' => true,
            ]
        );

        $this->add_control(
            'showinfo',
            [
                'label' => esc_html__('Video Info', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'label_off' => esc_html__('Hide', 'dnetor'),
                'label_on' => esc_html__('Show', 'dnetor'),
                'default' => 'yes',
                'condition' => [
                    'video_type' => ['dailymotion'],
                ],
            ]
        );

        $this->add_control(
            'modestbranding',
            [
                'label' => esc_html__('Modest Branding', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'condition' => [
                    'video_type' => ['youtube'],
                    'controls' => 'yes',
                ],
                'frontend_available' => true,
            ]
        );

        $this->add_control(
            'logo',
            [
                'label' => esc_html__('Logo', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'label_off' => esc_html__('Hide', 'dnetor'),
                'label_on' => esc_html__('Show', 'dnetor'),
                'default' => 'yes',
                'condition' => [
                    'video_type' => ['dailymotion'],
                ],
            ]
        );

        $this->add_control(
            'yt_privacy',
            [
                'label' => esc_html__('Privacy Mode', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'description' => esc_html__('When you turn on privacy mode, YouTube won\'t store information about visitors on your website unless they play the video.', 'dnetor'),
                'condition' => [
                    'video_type' => 'youtube',
                ],
                'frontend_available' => true,
            ]
        );

        $this->add_control(
            'rel',
            [
                'label' => esc_html__('Suggested Videos', 'dnetor'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    '' => esc_html__('Current Video Channel', 'dnetor'),
                    'yes' => esc_html__('Any Video', 'dnetor'),
                ],
                'condition' => [
                    'video_type' => 'youtube',
                ],
            ]
        );

        $this->add_control(
            'vimeo_title',
            [
                'label' => esc_html__('Intro Title', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'label_off' => esc_html__('Hide', 'dnetor'),
                'label_on' => esc_html__('Show', 'dnetor'),
                'default' => 'yes',
                'condition' => [
                    'video_type' => 'vimeo',
                ],
            ]
        );

        $this->add_control(
            'vimeo_portrait',
            [
                'label' => esc_html__('Intro Portrait', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'label_off' => esc_html__('Hide', 'dnetor'),
                'label_on' => esc_html__('Show', 'dnetor'),
                'default' => 'yes',
                'condition' => [
                    'video_type' => 'vimeo',
                ],
            ]
        );

        $this->add_control(
            'vimeo_byline',
            [
                'label' => esc_html__('Intro Byline', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'label_off' => esc_html__('Hide', 'dnetor'),
                'label_on' => esc_html__('Show', 'dnetor'),
                'default' => 'yes',
                'condition' => [
                    'video_type' => 'vimeo',
                ],
            ]
        );

        $this->add_control(
            'color',
            [
                'label' => esc_html__('Controls Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'condition' => [
                    'video_type' => ['vimeo', 'dailymotion'],
                ],
            ]
        );

        $this->add_control(
            'download_button',
            [
                'label' => esc_html__('Download Button', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'label_off' => esc_html__('Hide', 'dnetor'),
                'label_on' => esc_html__('Show', 'dnetor'),
                'condition' => [
                    'video_type' => 'hosted',
                ],
            ]
        );

        $this->add_control(
            'poster',
            [
                'label' => esc_html__('Poster', 'dnetor'),
                'type' => Controls_Manager::MEDIA,
                'dynamic' => [
                    'active' => true,
                ],
                'condition' => [
                    'video_type' => 'hosted',
                ],
            ]
        );

        $this->add_control(
            'view',
            [
                'label' => esc_html__('View', 'dnetor'),
                'type' => Controls_Manager::HIDDEN,
                'default' => 'youtube',
            ]
        );

        $this->end_controls_section();
    }

    public function get_embed_params($settings)
    {
        $params = [];

        $params_dictionary = [];

        if ('youtube' === $settings['video_type']) {
            $params_dictionary = [
                'loop',
                'controls',
                'mute',
                'rel',
                'modestbranding',
            ];

            if ($settings['loop']) {
                $video_properties = Embed::get_video_properties($settings['youtube_url']);

                $params['playlist'] = $video_properties['video_id'];
            }
            $params['wmode'] = 'opaque';
        } elseif ('vimeo' === $settings['video_type']) {
            $params_dictionary = [
                'loop',
                'mute' => 'muted',
                'vimeo_title' => 'title',
                'vimeo_portrait' => 'portrait',
                'vimeo_byline' => 'byline',
            ];

            $params['color'] = str_replace('#', '', $settings['color']);

            $params['autopause'] = '0';
        } elseif ('dailymotion' === $settings['video_type']) {
            $params_dictionary = [
                'controls',
                'mute',
                'showinfo' => 'ui-start-screen-info',
                'logo' => 'ui-logo',
            ];

            $params['ui-highlight'] = str_replace('#', '', $settings['color']);
            $params['endscreen-enable'] = '0';
        }

        foreach ($params_dictionary as $key => $param_name) {
            $setting_name = $param_name;

            if (is_string($key)) {
                $setting_name = $key;
            }

            $setting_value = $settings[$setting_name] ? '1' : '0';

            $params[$param_name] = $setting_value;
        }
        return $params;
    }

    public function get_embed_options($settings)
    {
        $embed_options = [];

        if ('youtube' === $settings['video_type']) {
            $embed_options['privacy'] = $settings['yt_privacy'];
        }
        $embed_options['lazy_load'] = '';

        return $embed_options;
    }

    public function get_hosted_params($settings)
    {
        $video_params = [];

        foreach (['loop', 'controls'] as $option_name) {
            if ($settings[$option_name]) {
                $video_params[$option_name] = '';
            }
        }

        if ($settings['mute']) {
            $video_params['muted'] = 'muted';
        }

        if (!$settings['download_button']) {
            $video_params['controlsList'] = 'nodownload';
        }

        if ($settings['poster']['url']) {
            $video_params['poster'] = $settings['poster']['url'];
        }

        return $video_params;
    }

    public function get_hosted_video_url($settings)
    {
        if (!empty($settings['insert_url'])) {
            $video_url = $settings['external_url']['url'];
        } else {
            $video_url = $settings['hosted_url']['url'];
        }

        if (empty($video_url)) {
            return '';
        }

        return $video_url;
    }

    private function register_button_style()
    {
        register_button_style($this);
    }

    private function register_button_icon_style()
    {
        register_button_icon_style($this);
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('video-popup', $settings);
    }
}
