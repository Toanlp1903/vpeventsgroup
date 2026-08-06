<# var wrapper_class=[ 'dnetor-btn' , 'btn-' + settings.button_shape, (settings.button_type !=='' ) ? 'btn-' + settings.button_type : null, (settings.hover_animation) ? 'elementor-animation-' + settings.hover_animation : null, ((settings.icon && settings.icon.value) && (settings.icon_align==='left' )) ? 'btn-icon-' + settings.icon_align : null, ]; var iconHTML=elementor.helpers.renderIcon( view, settings.icon, { 'aria-hidden' : true }, 'i' , 'object' ); wrapper_class=wrapper_class.filter(Boolean); view.addRenderAttribute('wrapper', 'class' , wrapper_class.join(' '));
view.addRenderAttribute(' text', 'class' , 'dnetor-btn-text' ); view.addInlineEditingAttributes('text', 'none' ); if ((settings.button_link && settings.button_link.url !=='' )) { view.addRenderAttribute('wrapper', 'href' , settings.button_link.url); } #>
<a {{{ view.getRenderAttributeString('wrapper') }}}>
<# if (settings.icon && settings.icon.value && settings.icon_align==='left' ) { #>
<span class="dnetor-btn-icon" aria-hidden="true">
                                {{{ iconHTML.value }}}
                        </span>
<# } #>
<span {{{ view.getRenderAttributeString('text') }}}>{{{ settings.button_text }}}</span>
<# if (settings.icon && settings.icon.value && settings.icon_align==='right' ) { #>
<span class="dnetor-btn-icon" aria-hidden="true">
                                                {{{ iconHTML.value }}}
                                        </span>
<# } #>
</a>
