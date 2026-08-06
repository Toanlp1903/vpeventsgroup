<# var wrapper_class=[ 'dnetor-flip-box' , 'dnetor-flip-effect-' + settings.flip_effect, 'direction-' + settings.flip_direction, ]; var front_class=[ 'dnetor-flip-box-front' , settings.alignment_front, ]; var back_class=[ 'dnetor-flip-box-back' , settings.alignment_back, ]; var link_class=[ 'dnetor-link' , ]; if (settings.view_front !=='' ) { front_class.push('elementor-view-' + settings.view_front); } if (settings.shape_front !=='' ) { front_class.push('elementor-shape-' + settings.shape_front); } if (settings.view_back !=='' ) { back_class.push('elementor-view-' + settings.view_back); } if (settings.shape_back !=='' ) { back_class.push('elementor-shape-' + settings.shape_back); } var flipBoxWrapperClass=wrapper_class.join(' ');
var dneFrontClass = front_class.join(' ');
var dneBackClass = back_class.join(' ');
var dneLink = link_class.join(' ');

if (settings.flip_box_3d === ' yes') { flipBoxWrapperClass +=' dnetor-flip-3d' ; } var dneFlipContentClass='dnetor-flip-content' ; var linkAttributes='' ; if (settings.link.url) { linkAttributes='href="' + settings.link.url + '"' ; } var titleClassFront='dnetor-flip-box-title' ; if (settings.title_class_front) { titleClassFront +=' ' + settings.title_class_front; } var descClassFront='dnetor-flip-box-description' ; if (settings.desc_class_front) { descClassFront +=' ' + settings.desc_class_front; } var titleClassBack='dnetor-flip-box-title' ; if (settings.title_class_back) { titleClassBack +=' ' + settings.title_class_back; } var descClassBack='dnetor-flip-box-description' ; if (settings.desc_class_back) { descClassBack +=' ' + settings.desc_class_back; } var iconFront=elementor.helpers.renderIcon( view, settings.icon_front, { 'aria-hidden' : true }, 'i' , 'object' ); var iconBack=elementor.helpers.renderIcon( view, settings.icon_back, { 'aria-hidden' : true }, 'i' , 'object' ); #>

<div class="{{ flipBoxWrapperClass }}">
    <div class="{{ dneFrontClass }}">
        <div class="{{ dneFlipContentClass }}">
            <# if ('image'===settings.flip_box_graphic && settings.image_front.url) { var image_front={ id:
            settings.image_front.id, url: settings.image_front.url, size: settings.image_front_size_size, dimension:
            settings.image_front_size_custom_dimension, model: view.getEditModel() }; var
            image_front_url=elementor.imagesManager.getImageUrl( image_front ); #>
            <div class="dnetor-flip-box-image">
                <img src="{{{image_front_url}}}">
            </div>
            <# } #>
            <# if ('icon'===settings.flip_box_graphic && settings.icon_front.value) { #>
            <div class="dnetor-flip-box-icon">
                <div class="elementor-icon">
                    {{{ iconFront.value }}}
                </div>
            </div>
            <# } #>
            <# if (settings.title_front) { #>
            <{{ settings.title_tag_front }} class="{{ titleClassFront }}">
            {{{ settings.title_front }}}
        </
        {{ settings.title_tag_front }}>
        <# } #>
        <# if (settings.description_front) { #>
        <div class="{{ descClassFront }}">
            {{{ settings.description_front }}}
        </div>
        <# } #>
    </div>
</div>
<div class="{{ dneBackClass }}">
    <div class="{{ dneFlipContentClass }}">
        <# if ('image'===settings.flip_box_graphic_back && settings.image_back.url) { var image_back={ id:
        settings.image_back.id, url: settings.image_back.url, size: settings.image_back_size_size, dimension:
        settings.image_back_size_custom_dimension, model: view.getEditModel() }; var
        image_back_url=elementor.imagesManager.getImageUrl( image_back ); #>
        <div class="dnetor-flip-box-image">
            <img src="{{{image_back_url}}}">
        </div>
        <# } #>
        <# if ('icon'===settings.flip_box_graphic_back && settings.icon_back.value) { #>
        <div class="dnetor-flip-box-icon">
            <div class="elementor-icon">
                {{{ iconBack.value }}}
            </div>
        </div>
        <# } #>
        <# if (settings.title_back) { #>
        <{{ settings.title_tag_back }} class="{{ titleClassBack }}">
        <a class="{{ dneLink }}" {{ linkAttributes }}>
            {{{ settings.title_back }}}
        </a>
    </
    {{ settings.title_tag_back }}>
    <# } #>
    <# if (settings.description_back) { #>
    <div class="{{ descClassBack }}">
        {{{ settings.description_back }}}
    </div>
    <# } #>
</div>
</div>
</div>
