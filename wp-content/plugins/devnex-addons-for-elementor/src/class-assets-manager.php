<?php

namespace Dnetor;

/**
 * AssetsManager
 *
 * @package DEVNEX
 */
final class AssetsManager
{
    /**
     * Nope constructor
     */
    private function __construct() {}

    /**
     * Singleton
     */
    static function instance($return = false)
    {
        static $self = null;

        if (null === $self) {
            $self = new self;

            add_action('wp_enqueue_scripts', [$self, 'dnetor_register_style']);
            add_action('wp_enqueue_scripts', [$self, 'dnetor_register_scripts']);
            add_action('wp_enqueue_scripts', [$self, 'enqueue_scripts']);

            add_action('wp_enqueue_scripts', array($self, 'dnetor_elementor_register_style'));
            add_action('elementor/editor/before_enqueue_scripts', array($self, 'elementor_editor_scripts'));
        }

        if ($return) {
            return $self;
        }
    }

    public function dnetor_register_style()
    {
        wp_register_style('justifiedGallery', dnetor_get_asset_url('assets/lib/justifiedGallery/justifiedGallery.min.css'), array(), '3.8.0');
        wp_register_style('twentytwenty', dnetor_get_asset_url('assets/lib/twentytwenty/css/twentytwenty.css'), array(), '1.8.0');
        wp_register_style('swiper', dnetor_get_asset_url('assets/lib/swiper/swiper-bundle.min.css'), array(), '11.0.5');
        wp_register_style('mapbox-gl', 'https://api.mapbox.com/mapbox-gl-js/v2.6.1/mapbox-gl.css', array(), '2.6.1');
        wp_register_style('font-awesome', dnetor_get_asset_url('assets/lib/font-awesome/css/fontawesome.min.css'), array(), '5.8.2');
    }

    public function dnetor_register_scripts()
    {
        $scripts_array =  array(
            'fancy-text',
            'gallery-masonry',
            'gallery-justify',
            'counter',
            'countdown',
            'flip-box',
            'icon-box',
            'accordion',
            'image',
            'image-comparison',
            'image-marker',
            'progress',
            'tabs-vertical',
            'tabs-horizontal',
            'canvas-menu',
            'chart',
            'mapbox',
            'slider',
            'team-member',
            'toggle-switch',
            'testimonial',
            'post-zoom',
            'elastic-stack',
            'animated-headline',
            'horizontal-accordion',
            'radial-progress',
        );

        foreach ($scripts_array as $script) {
            $script_name = DEVNEX_PLUGIN_PREFIX . $script;
            $script_url = dnetor_get_asset_url('assets/js/elements/' . $script .  '.min.js');
            wp_register_script($script_name, $script_url, array('jquery'), dnetor_get_plugin_version(), true);
        }

        wp_register_script('imagesloadeds', dnetor_get_asset_url('assets/lib/imagesloaded/imagesloaded.pkgd.min.js'), array('jquery'), '4.1.4', true);
        wp_register_script('isotopes', dnetor_get_asset_url('assets/lib/isotope/isotope.pkgd.min.js'), array('jquery'), '3.0.6', true);
        wp_register_script('justifiedGallery', dnetor_get_asset_url('assets/lib/justifiedGallery/justifiedGallery.min.js'), array('jquery'), '3.8.0', true);
        wp_register_script('jquery-numerator', dnetor_get_asset_url('assets/lib/justifiedGallery/jquery-numerator.min.js'), array('jquery'), '3.8.0', true);
        wp_register_script('typeds', dnetor_get_asset_url('assets/lib/typed/typed.min.js'), array('jquery'), '3.8.0', true);
        wp_register_script('vivus', dnetor_get_asset_url('assets/lib/vivus/vivus.min.js'), array('jquery'), '4.5.0', true);
        wp_register_script('jquery-event-move', dnetor_get_asset_url('assets/lib/twentytwenty/js/jquery.event.move.js'), array('jquery'), '1.8.0', true);
        wp_register_script('twentytwenty', dnetor_get_asset_url('assets/lib/twentytwenty/js/jquery.twentytwenty.js'), array('jquery'), '1.8.0', true);
        wp_register_script('swiper', dnetor_get_asset_url('assets/lib/swiper/swiper-bundle.min.js'), array('jquery'), '11.0.5', true);
        wp_register_script('swiper-config', dnetor_get_asset_url('assets/js/swiper-config.min.js'), array('jquery'), dnetor_get_plugin_version(), true);
        wp_register_script('elastic-stack', dnetor_get_asset_url('assets/lib/elastic-stack/elastiStack.js'), array('jquery'), '1.0.0', true);
        wp_register_script('draggabilly', dnetor_get_asset_url('assets/lib/elastic-stack/draggabilly.pkgd.min.js'), array('jquery'), '1.0.7', true);
        wp_register_script('modernizr', dnetor_get_asset_url('assets/lib/elastic-stack/modernizr.custom.js'), array('jquery'), '3.6.3', true);
        wp_register_script('chart', dnetor_get_asset_url('assets/lib/chart/chart.min.js'), array('jquery'), '4.4.1', true);
        wp_register_script('mapmarker', dnetor_get_asset_url('assets/lib/mapbox/mapmarker.min.js'), array('jquery'), '4.4.1', true);
        wp_register_script('goodshare', dnetor_get_asset_url('assets/lib/goodshare/goodshare.min.js'), array('jquery'), '6.3.0', true);
        wp_register_script('mapbox-gl', 'https://api.mapbox.com/mapbox-gl-js/v2.6.1/mapbox-gl.js', array(), '2.6.1', true);
        wp_localize_script(DEVNEX_PLUGIN_PREFIX . 'mapbox', 'map_box_config', array(
            'accessToken' => "pk.eyJ1IjoidHJ1bmcxMzk0IiwiYSI6ImNtMGhoeTlnazBieWcyaW84YnRmdnBydWUifQ.0gNzOv5rOiviiaNyatwk4A",
        ));
    }

    public function enqueue_scripts()
    {
        wp_enqueue_style(DEVNEX_PLUGIN_PREFIX . 'frontend', dnetor_get_asset_url('assets/scss/frontend.min.css'), array(), dnetor_get_plugin_version(), 'all');
    }

    //Elementor
    public function dnetor_elementor_register_style()
    {
        $style_array = array(
            'accordion',
            'heading',
            'fancy-text',
            'contact-form-7',
            'gallery-metro',
            'counter',
            'countdown',
            'flip-box',
            'icon-box',
            'icon-list',
            'team-member',
            'client-logo',
            'image',
            'image-box',
            'image-slider',
            'image-marker',
            'pricing-table',
            'social-icon',
            'social-share',
            'testimonial',
            'progress',
            'tabs-vertical',
            'tabs-horizontal',
            'timeline',
            'mapbox',
            'breadcrumbs',
            'video-popup',
            'canvas-menu',
            'slider',
            'toggle-switch',
            'custom-swiper',
            'post-grid',
            'elastic-stack',
            'advanced-testimonial',
            'post-zoom',
            'animated-headline',
            'horizontal-accordion',
            'advanced-infinite-text',
            'radial-progress',
            'infinite-testimonial',
            'infinite-text',
            'infinite-slider',
            'infinite-image-box',
            'infinite-image',
            'infinite-image-vertical',
            'rating',
            'advanced-slider',
        );

        foreach ($style_array as $style) {
            $handle = DEVNEX_PLUGIN_PREFIX . $style;
            $url = dnetor_get_asset_url('assets/scss/elements/' . $style . '.min.css');
            wp_register_style($handle, $url, array(), dnetor_get_plugin_version(), 'all');
        }
    }

    public function elementor_editor_scripts()
    {
        wp_enqueue_style(DEVNEX_PLUGIN_PREFIX . 'editor', dnetor_get_asset_url('assets/css/editor.min.css'), array(), dnetor_get_plugin_version(), 'all');
    }
}

AssetsManager::instance();
