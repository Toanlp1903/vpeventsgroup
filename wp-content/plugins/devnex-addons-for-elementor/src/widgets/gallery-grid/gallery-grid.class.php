<?php

namespace Dnetor\Widgets;

/**
 * DnetorGalleryGrid
 *
 * @package DEVNEX
 */
class GalleryGrid extends DnetorWidgetBase
{
    function get_name()
    {
        return 'dnetor-gallery-grid';
    }

    function get_title()
    {
        return esc_html__('Gallery Grid', 'dnetor');
    }

    function get_icon()
    {
        return 'dnetor-badge eicon-gallery-grid';
    }

    public function get_keywords()
    {
        return ['dnetor', 'image', 'photo', 'grid', 'gallery'];
    }

    protected function register_controls()
    {
        $this->section_content();
        $this->section_image_style();
        $this->section_caption_style();
    }

    private function section_content()
    {
        register_gallery_grid_content($this);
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
        $this->get_render_template('gallery-grid', $settings);
    }
}
