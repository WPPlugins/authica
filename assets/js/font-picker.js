(function ($) {
  // Which Customizer controls to update
  const CONTROL_IDS = [
    'authica_title_font_family',
    'authica_form_text_font',
    'authica_input_font',
    'authica_button_font_family',
    'authica_footer_font_family'
  ];

  // Helpers from PHP (with safe fallbacks)
  const SYS = (window.AuthicaFonts && AuthicaFonts.system_fonts) ? Object.keys(AuthicaFonts.system_fonts) : [
    'Arial', 'Verdana', 'Helvetica', 'Georgia', 'Times New Roman', 'Courier New', 'Tahoma', 'Trebuchet MS', 'Impact'
  ];
  const GF  = (window.AuthicaFonts && AuthicaFonts.google_fonts) ? Object.keys(AuthicaFonts.google_fonts) : [
    'Roboto', 'Open Sans', 'Lato', 'Montserrat', 'Oswald', 'Poppins', 'Raleway', 'Merriweather', 'Ubuntu', 'Pacifico',
    'Dancing Script', 'Shadows Into Light', 'Lobster', 'Bangers', 'Indie Flower', 'Great Vibes', 'Caveat', 'Chewy',
    'Bebas Neue', 'Permanent Marker', 'Gloria Hallelujah', 'Fredericka the Great', 'Amatic SC', 'Architects Daughter',
    'Sacramento', 'Satisfy', 'Courgette', 'Cinzel', 'Poiret One'
  ];

  // Build label for a given family
  function labelForFont(fam, googleEnabled) {
    const isGoogle = GF.indexOf(fam) !== -1;
    if (googleEnabled && isGoogle) {
      const base = (window.AuthicaFonts && AuthicaFonts.google_fonts && AuthicaFonts.google_fonts[fam]) || fam;
      return base + ' (Google)'; // decorate label only
    }
    return fam;
  }

  // Populate a single dropdown
  function populateDropdown(controlId, googleEnabled) {
    const $sel = $('#customize-control-' + controlId + ' select');
    if (!$sel.length) return;

    const current = $sel.val();
    $sel.empty();

    const all = googleEnabled ? SYS.concat(GF) : SYS;

    all.forEach(function (fam) {
      const $opt = $('<option>')
        .val(fam)                    // value = canonical key (important!)
        .text(labelForFont(fam, googleEnabled));
      $sel.append($opt);
    });

    // Restore selection if still present; otherwise keep first item
    if (current && all.indexOf(current) !== -1) {
      $sel.val(current);
    } else {
      $sel.prop('selectedIndex', 0);
    }

    // Trigger change so live preview updates if you listen to it
    $sel.trigger('change');
  }

  // Update all target controls
  function updateAllFontDropdowns(googleEnabled) {
    CONTROL_IDS.forEach(function (id) {
      populateDropdown(id, googleEnabled);
    });
  }

  // Optional: a compact font preview under the toggle control
  function mountPreview(googleEnabled) {
    const controlContainer = $('#customize-control-authica_enable_google_fonts');
    if (!controlContainer.length) return;

    let $preview = $('#authica-google-font-preview');
    if (!$preview.length) {
      $preview = $('<div id="authica-google-font-preview" class="authica-font-preview" style="display:none;font-size:13px;padding-top:10px;max-height:800px;overflow:auto;"></div>');
      controlContainer.append($preview);
    }

    if (!googleEnabled) {
      $preview.hide();
      return;
    }

    const listHtml = GF.map(f => `${f}`).join('<br>');
    $preview.html(listHtml).show();
  }

  // Wire up to the toggle
  wp.customize('authica_enable_google_fonts', function (setting) {
    // Initial
    const initialEnabled = !!setting();
    updateAllFontDropdowns(initialEnabled);
    mountPreview(initialEnabled);

    // React to changes
    setting.bind(function (enabled) {
      updateAllFontDropdowns(!!enabled);
      mountPreview(!!enabled);
    });
  });

  // Also run once in case the setting isn’t bound yet
  $(function () {
    try {
      const api = wp.customize && wp.customize('authica_enable_google_fonts');
      const enabled = api ? !!api() : false;
      updateAllFontDropdowns(enabled);
      mountPreview(enabled);
    } catch (e) {
      // noop
    }
  });
})(jQuery);
