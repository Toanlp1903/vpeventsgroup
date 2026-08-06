<# var wrapper_class=['dnetor-image-comparison']; _.each(['image_comparison_label_pos', 'image_comparison_label_pos_ver' ], function(label_pos) { if (settings[label_pos] !=='' && !_.isNull(settings[label_pos])) { wrapper_class.push('dnetor-label-pos-' + settings[label_pos]); } }); if (settings.hover_effect=='yes' ) { wrapper_class.push('dnetor-label-show-on-hover'); wrapper_class.push('dnetor-image-comparison-hover-animation'); } var options={ before_label: settings.before_title, after_label: settings.after_title, default_offset_pct: settings.start_amount, orientation: settings.image_comparison_direction, no_overlay: settings.hover_effect=='yes' ? false : true, }; var handler_move=settings.image_comparison_handler_move; options.move_slider_on_hover=handler_move=='hover' ? true : false; options.move_with_handle_only=handler_move=='handle' ? true : false; options.click_to_move=handler_move=='click' ? true : false; var before_image={ id: settings.before_image.id, url: settings.before_image.url, size: settings.thumbnail_size, dimension: settings.thumbnail_custom_dimension, model: view.getEditModel() }; var image_before_url=elementor.imagesManager.getImageUrl( before_image ); var after_image={ id: settings.after_image.id, url: settings.after_image.url, size: settings.thumbnail_size, dimension: settings.thumbnail_custom_dimension, model: view.getEditModel() }; var after_image_url=elementor.imagesManager.getImageUrl( after_image ); view.addRenderAttribute('dnetor_image_comparison', 'class' , wrapper_class); view.addRenderAttribute('dnetor_image_comparison', 'data-options' , JSON.stringify(options)); #>

    <div {{{ view.getRenderAttributeString('dnetor_image_comparison') }}}>
        <# if (!_.isEmpty(settings.before_image.url)) { #>
            <img src="{{{ image_before_url }}}" />
            <# } #>

                <# if (!_.isEmpty(settings.after_image.url)) { #>
                    <img src="{{{ after_image_url }}}" />
                    <# } #>
    </div>