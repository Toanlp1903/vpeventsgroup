<?php

namespace Dnetor\Widgets;

/**
 * DnetorGalleryMasonry
 *
 * @package DEVNEX
 */

class GalleryMasonry extends DnetorWidgetBase
{
    function get_name()
    {
        return 'dnetor-gallery-masonry';
    }

    function get_title()
    {
        return esc_html__('Gallery Masonry', 'dnetor');
    }

    function get_icon()
    {
        return 'dnetor-badge eicon-gallery-masonry';
    }

    public function get_keywords()
    {
        return ['dnetor', 'image', 'photo', 'masonry', 'gallery'];
    }

    public function get_script_depends()
    {
        return ['imagesloadeds', 'isotopes', DEVNEX_PLUGIN_PREFIX . 'gallery-masonry'];
    }

    protected function register_controls()
    {
        $this->section_content();
        $this->section_image_style();
        $this->section_caption_style();
    }

    private function section_content()
    {
        register_gallery_content($this);
    }

    private function section_image_style()
    {
        register_gallery_image_style($this);
    }

    private function section_caption_style()
    {
        register_gallery_caption_style($this);
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('gallery-masonry', $settings);
    }
}
