/* Editor side of the Contact form block (no build step needed). */
(function (blocks, element, blockEditor, components, ServerSideRender, i18n) {
  var el = element.createElement;
  var __ = i18n.__;

  blocks.registerBlockType('mae-films/contact-form', {
    edit: function (props) {
      var a = props.attributes;
      var set = function (key) { return function (v) { var o = {}; o[key] = v; props.setAttributes(o); }; };
      return el('div', blockEditor.useBlockProps(),
        el(blockEditor.InspectorControls, null,
          el(components.PanelBody, { title: __('Form settings', 'mae-films') },
            el(components.TextControl, {
              label: __('Send messages to', 'mae-films'),
              help: __('Email address. Leave empty to use the site admin email.', 'mae-films'),
              type: 'email', value: a.recipient, onChange: set('recipient')
            }),
            el(components.TextareaControl, {
              label: __('Project types (one per line)', 'mae-films'),
              value: a.projectTypes, rows: 6, onChange: set('projectTypes')
            }),
            el(components.TextControl, { label: __('Button text', 'mae-films'), value: a.buttonLabel, onChange: set('buttonLabel') }),
            el(components.TextControl, { label: __('Thank-you heading', 'mae-films'), value: a.thanksHeading, onChange: set('thanksHeading') }),
            el(components.TextareaControl, { label: __('Thank-you message', 'mae-films'), value: a.thanksText, onChange: set('thanksText') })
          )
        ),
        el(components.Disabled, null, el(ServerSideRender, { block: 'mae-films/contact-form', attributes: a }))
      );
    },
    save: function () { return null; }
  });
})(window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.serverSideRender, window.wp.i18n);
