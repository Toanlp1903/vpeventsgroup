<# var wrapper_class=['dnetor-fancy-text']; var option={}; if (settings.animation_type) { wrapper_class.push('dnetor-fancy-text-' + settings.animation_type); } if (settings.fancy_text_class) { wrapper_class.push(settings.fancy_text_class); } if (settings.pause_time) { option.animationDelay=settings.pause_time; } if (settings.animated_background) { wrapper_class.push('dnetor-fancy-text-animate-bg'); } if (settings.animation_type==='typing' ) { var data_text=settings.text_animated; view.addRenderAttribute('fancy_attr', 'data-text' , JSON.stringify(data_text)); if (settings.typing_speed) { option.typingSpeed=settings.typing_speed; } if (settings.typing_delay) { option.typingDelay=settings.typing_delay; } option.typingLoop=settings.typing_loop; option.typingCursor=settings.typing_cursor; } view.addRenderAttribute('fancy_attr', { 'data-additional-options' : JSON.stringify(option), 'class' : wrapper_class, }); var tag_html=settings.text_tag; var key=0; var fancy_text_animated_classes=['dnetor-fancy-text-animated']; if (settings.fancy_text_animated_class) { fancy_text_animated_classes.push(settings.fancy_text_animated_class); } view.addRenderAttribute('fancy_text_animated_attr', 'class' , fancy_text_animated_classes); print('<' + tag_html + ' ' + view.getRenderAttributeString('fancy_attr') + '>' ); if (settings.text_before) { print('
<span class="dnetor-fancy-text-before">' + settings.text_before + '</span>');
}
#>
<span {{{ view.getRenderAttributeString('fancy_text_animated_attr') }}}>
<# if (settings.text_animated && settings.animation_type !=='typing' ) { #>
<# _.each(settings.text_animated, function(item, i) { #>
<# key++; #>
<# var items_class=['dnetor-fancy-text-item']; #>
<# if (key===1) { items_class.push('dnetor-fancy-text-show'); } #>
<b {{{ view.getRenderAttributeString('fancy_text_item' + key) }}}>{{{ item.fancy_text_field_animated }}}</b>
<# }); #>
<# } #>
</span>
<# if (settings.text_after) { print('<span
        class="dnetor-fancy-text-after">' + settings.text_after + '</span>');
}

print('</' + tag_html + '>' ); #>
