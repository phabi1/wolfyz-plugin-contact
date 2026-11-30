(function (blocks, blockEditor, components, element, i18n) {
  var el = element.createElement;
  var InspectorControls = blockEditor.InspectorControls;
  var PanelBody = components.PanelBody;
  var TextControl = components.TextControl;
  var __ = i18n.__;

  blocks.registerBlockType('wolf/contact', {
    edit: function (props) {
      var attrs = props.attributes;

      return el(
        element.Fragment,
        null,
        el(
          InspectorControls,
          null,
          el(
            PanelBody,
            { title: __('Parametres Wolf Contact', 'wolf-contact'), initialOpen: true },
            el(TextControl, {
              label: __('Titre du bloc', 'wolf-contact'),
              value: attrs.title || '',
              onChange: function (value) {
                props.setAttributes({ title: value });
              }
            }),
            el(TextControl, {
              label: __('Texte du bouton', 'wolf-contact'),
              value: attrs.buttonLabel || '',
              onChange: function (value) {
                props.setAttributes({ buttonLabel: value });
              }
            }),
            el(TextControl, {
              label: __('Email destinataire', 'wolf-contact'),
              help: __('Si vide, l\'email administrateur WordPress est utilise.', 'wolf-contact'),
              value: attrs.recipientEmail || '',
              onChange: function (value) {
                props.setAttributes({ recipientEmail: value });
              }
            })
          )
        ),
        el(
          'div',
          { className: 'wolf-contact-block' },
          el('h3', { className: 'wolf-contact-title' }, attrs.title || __('Contactez-nous', 'wolf-contact')),
          el('p', null, __('Formulaire de contact affiche cote visiteur.', 'wolf-contact')),
          el('p', null, __('Destinataire: ', 'wolf-contact') + (attrs.recipientEmail || __('Email admin', 'wolf-contact')))
        )
      );
    },
    save: function () {
      return null;
    }
  });
})(window.wp.blocks, window.wp.blockEditor, window.wp.components, window.wp.element, window.wp.i18n);
