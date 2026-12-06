/* Editor side of the Video gallery block (no build step needed). */
(function (blocks, element, blockEditor, components, ServerSideRender, i18n) {
  var el = element.createElement;
  var __ = i18n.__;

  blocks.registerBlockType('mae-films/video-gallery', {
    edit: function (props) {
      var attrs = props.attributes;
      var blockProps = blockEditor.useBlockProps({ className: 'mae-gallery-editor' });
      return el('div', blockProps,
        el(blockEditor.InspectorControls, null,
          el(components.PanelBody, { title: __('Gallery', 'mae-films') },
            el(components.TextControl, {
              label: __('Label of the "All" filter', 'mae-films'),
              value: attrs.allLabel,
              onChange: function (v) { props.setAttributes({ allLabel: v }); }
            }),
            el(components.TextControl, {
              label: __('Heading above the smaller films', 'mae-films'),
              value: attrs.dividerLabel,
              onChange: function (v) { props.setAttributes({ dividerLabel: v }); }
            })
          )
        ),
        el('div', { className: 'mae-gallery-editor__bar' },
          el('span', null, __('Films are added and edited under Videos in the dashboard.', 'mae-films')),
          el('a', { className: 'components-button is-secondary is-compact', href: 'edit.php?post_type=mae_video', target: '_blank', rel: 'noopener' }, __('Manage videos', 'mae-films'))
        ),
        el(ServerSideRender, { block: 'mae-films/video-gallery', attributes: attrs })
      );
    },
    save: function () { return null; }
  });
})(window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.serverSideRender, window.wp.i18n);
