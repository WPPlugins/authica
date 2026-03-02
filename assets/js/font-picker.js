(function ($) {
  const GF = (window.AuthicaFonts && AuthicaFonts.google_fonts)
    ? Object.keys(AuthicaFonts.google_fonts)
    : [
        'Roboto', 'Open Sans', 'Lato', 'Montserrat', 'Oswald', 'Poppins', 'Raleway', 'Merriweather', 'Ubuntu', 'Pacifico',
        'Dancing Script', 'Shadows Into Light', 'Lobster', 'Bangers', 'Indie Flower', 'Great Vibes', 'Caveat', 'Chewy',
        'Bebas Neue', 'Permanent Marker', 'Gloria Hallelujah', 'Fredericka the Great', 'Amatic SC', 'Architects Daughter',
        'Sacramento', 'Satisfy', 'Courgette', 'Cinzel', 'Poiret One'
      ];

  function mountPreview(googleEnabled) {
    const controlContainer = $('#customize-control-authica_enable_google_fonts');
    if (!controlContainer.length) return;

    let $preview = $('#authica-google-font-preview');
    if (!$preview.length) {
      $preview = $(
        '<div id="authica-google-font-preview" class="authica-font-preview" style="display:none;font-size:13px;padding-top:10px;max-height:800px;overflow:auto;"></div>'
      );
      controlContainer.append($preview);
    }

    if (!googleEnabled) {
      $preview.hide();
      return;
    }

    const listHtml = GF.map(function (f) {
      return f;
    }).join('<br>');

    $preview.html(listHtml).show();
  }

  wp.customize('authica_enable_google_fonts', function (setting) {
    mountPreview(!!setting());

    setting.bind(function (enabled) {
      mountPreview(!!enabled);
    });
  });
})(jQuery);