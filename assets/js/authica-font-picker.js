(function ($) {
  const FontData = window.AuthicaFonts || {};

  const SYSTEM_FONTS = FontData.system_fonts || {
    'Arial': 'Arial, "Noto Sans", Helvetica, sans-serif',
    'Helvetica': '"Helvetica Neue", Helvetica, Arial, "Noto Sans", sans-serif',
    'Georgia': 'Georgia, "Noto Serif", serif',
    'Times New Roman': '"Times New Roman", Times, "Noto Serif", "Droid Serif", serif',
    'Courier New': '"Courier New", Courier, "Noto Sans Mono", monospace',
    'Verdana': 'Verdana, "DejaVu Sans", "Noto Sans", sans-serif',
    'Tahoma': 'Tahoma, Verdana, "Noto Sans", sans-serif',
    'Trebuchet MS': '"Trebuchet MS", "Segoe UI", "Noto Sans", sans-serif',
    'Impact': 'Impact, Haettenschweiler, "Arial Narrow Bold", sans-serif',
    'Comic Sans MS': '"Comic Sans MS", "Comic Neue", "Noto Sans", cursive, sans-serif'
  };

  const GOOGLE_FONTS = FontData.google_fonts || {
    'Roboto': 'Roboto',
    'Open Sans': 'Open Sans',
    'Lato': 'Lato',
    'Montserrat': 'Montserrat',
    'Oswald': 'Oswald',
    'Poppins': 'Poppins',
    'Raleway': 'Raleway',
    'Merriweather': 'Merriweather',
    'Ubuntu': 'Ubuntu',
    'Pacifico': 'Pacifico',
    'Dancing Script': 'Dancing Script',
    'Shadows Into Light': 'Shadows Into Light',
    'Lobster': 'Lobster',
    'Bangers': 'Bangers',
    'Indie Flower': 'Indie Flower',
    'Great Vibes': 'Great Vibes',
    'Caveat': 'Caveat',
    'Chewy': 'Chewy',
    'Bebas Neue': 'Bebas Neue',
    'Permanent Marker': 'Permanent Marker',
    'Gloria Hallelujah': 'Gloria Hallelujah',
    'Fredericka the Great': 'Fredericka the Great',
    'Amatic SC': 'Amatic SC',
    'Architects Daughter': 'Architects Daughter',
    'Sacramento': 'Sacramento',
    'Satisfy': 'Satisfy',
    'Courgette': 'Courgette',
    'Cinzel': 'Cinzel',
    'Poiret One': 'Poiret One'
  };

  const FONT_CONTROLS = [
    'authica_title_font_family',
    'authica_form_text_font',
    'authica_input_font',
    'authica_button_font_family',
    'authica_footer_font_family',
    'authica_message_font_family'
  ];

  let documentClickBound = false;
  let previewResizeBound = false;

  function boolValue(value) {
    return value === true || value === '1' || value === 1 || value === 'true';
  }

  function buildFontOptions(googleEnabled) {
    const options = [];

    Object.keys(SYSTEM_FONTS).forEach(function (fontName) {
      options.push({
        value: fontName,
        label: fontName
      });
    });

    if (googleEnabled) {
      Object.keys(GOOGLE_FONTS).forEach(function (fontName) {
        options.push({
          value: fontName,
          label: GOOGLE_FONTS[fontName] + ' (Google)'
        });
      });
    }

    return options;
  }

  function findOption(options, value) {
    const normalizedValue = String(value || '');

    return options.find(function (option) {
      return option.value === normalizedValue;
    }) || null;
  }

  function replaceSelectOptions($select, options, selectedValue) {
    if (!$select.length) {
      return '';
    }

    const currentValue = String(selectedValue || '');
    const fragment = document.createDocumentFragment();
    let effectiveValue = '';

    options.forEach(function (option) {
      const node = document.createElement('option');
      node.value = option.value;
      node.textContent = option.label;

      if (option.value === currentValue) {
        effectiveValue = option.value;
        node.selected = true;
      }

      fragment.appendChild(node);
    });

    $select.empty().append(fragment);

    if (effectiveValue) {
      $select.val(effectiveValue);
    } else if (options.length) {
      effectiveValue = options[0].value;
      $select.prop('selectedIndex', 0);
    }

    return effectiveValue;
  }

  function optionsToChoices(options) {
    const choices = {};

    options.forEach(function (option) {
      choices[option.value] = option.label;
    });

    return choices;
  }

  function getControlIdFromSelect($select) {
    const controlId = String($select.closest('[id^="customize-control-"]').attr('id') || '');

    return controlId.replace(/^customize-control-/, '');
  }

  function isFontControl(controlId) {
    return FONT_CONTROLS.indexOf(controlId) !== -1;
  }

  function getSelectOptions($select) {
    const options = [];

    $select.find('option').each(function () {
      options.push({
        value: this.value,
        label: $(this).text()
      });
    });

    return options;
  }

  function closeFontDropdowns(except) {
    $('.authica-font-select.is-open').each(function () {
      if (except && this === except) {
        return;
      }

      $(this)
        .removeClass('is-open')
        .find('.authica-font-select__trigger')
        .attr('aria-expanded', 'false');
    });
  }

  function bindDocumentClose() {
    if (documentClickBound) {
      return;
    }

    documentClickBound = true;

    $(document).on('mousedown.authicaFontSelect', function (event) {
      if ($(event.target).closest('.authica-font-select').length) {
        return;
      }

      closeFontDropdowns();
    });

    $(document).on('keydown.authicaFontSelect', function (event) {
      if (event.key === 'Escape') {
        closeFontDropdowns();
      }
    });
  }

  function updateCustomSelectState($custom, options, selectedValue) {
    const selectedOption = findOption(options, selectedValue) || options[0] || { value: '', label: '' };

    $custom
      .find('.authica-font-select__value')
      .text(selectedOption.label);

    $custom.find('.authica-font-select__option').each(function () {
      const $option = $(this);
      const isSelected = $option.attr('data-value') === selectedOption.value;

      $option
        .toggleClass('is-selected', isSelected)
        .attr('aria-selected', isSelected ? 'true' : 'false');
    });
  }

  function buildCustomFontSelect(control, $select, options, selectedValue) {
    let $custom = $select.next('.authica-font-select');

    if (!$custom.length) {
      $custom = $(
        '<div class="authica-font-select">' +
          '<button type="button" class="authica-font-select__trigger" aria-haspopup="listbox" aria-expanded="false">' +
            '<span class="authica-font-select__value"></span>' +
            '<span class="authica-font-select__arrow" aria-hidden="true"></span>' +
          '</button>' +
          '<div class="authica-font-select__menu" role="listbox"></div>' +
        '</div>'
      );

      $select
        .addClass('authica-font-select__native')
        .attr('aria-hidden', 'true')
        .after($custom);

      $custom.on('click.authicaFontSelect', '.authica-font-select__trigger', function () {
        const customElement = $custom.get(0);
        const isOpen = $custom.hasClass('is-open');

        closeFontDropdowns(customElement);

        $custom
          .toggleClass('is-open', !isOpen)
          .find('.authica-font-select__trigger')
          .attr('aria-expanded', !isOpen ? 'true' : 'false');

        if (!isOpen) {
          const selected = $custom.find('.authica-font-select__option.is-selected').get(0);
          if (selected) {
            selected.scrollIntoView({ block: 'nearest' });
          }
        }
      });

      $custom.on('click.authicaFontSelect', '.authica-font-select__option', function () {
        const value = $(this).attr('data-value') || '';

        $select.val(value).trigger('change');

        if (control && control.setting) {
          control.setting.set(value);
        }

        updateCustomSelectState($custom, $custom.data('authicaFontOptions') || [], value);
        closeFontDropdowns();
      });

      $custom.on('keydown.authicaFontSelect', '.authica-font-select__trigger', function (event) {
        if (event.key !== 'ArrowDown' && event.key !== 'Enter' && event.key !== ' ') {
          return;
        }

        event.preventDefault();
        $custom.addClass('is-open');
        $custom.find('.authica-font-select__trigger').attr('aria-expanded', 'true');

        const selected = $custom.find('.authica-font-select__option.is-selected').get(0) || $custom.find('.authica-font-select__option').get(0);
        if (selected) {
          selected.focus();
        }
      });

      $custom.on('keydown.authicaFontSelect', '.authica-font-select__option', function (event) {
        const $current = $(this);
        let $target = $();

        if (event.key === 'ArrowDown') {
          $target = $current.next('.authica-font-select__option');
        } else if (event.key === 'ArrowUp') {
          $target = $current.prev('.authica-font-select__option');
        } else if (event.key === 'Enter' || event.key === ' ') {
          event.preventDefault();
          $current.trigger('click');
          return;
        } else if (event.key === 'Escape') {
          event.preventDefault();
          closeFontDropdowns();
          $custom.find('.authica-font-select__trigger').focus();
          return;
        } else {
          return;
        }

        if ($target.length) {
          event.preventDefault();
          $target.focus();
        }
      });
    }

    const $menu = $custom.find('.authica-font-select__menu').empty();
    const fragment = document.createDocumentFragment();

    options.forEach(function (option) {
      const item = document.createElement('button');
      item.type = 'button';
      item.className = 'authica-font-select__option';
      item.setAttribute('role', 'option');
      item.setAttribute('data-value', option.value);
      item.setAttribute('aria-selected', 'false');
      item.textContent = option.label;
      fragment.appendChild(item);
    });

    $menu.append(fragment);
    $custom.data('authicaFontOptions', options);
    updateCustomSelectState($custom, options, selectedValue);
    bindDocumentClose();
  }

  function refreshStaticSelectControl(controlId) {
    if (!controlId || !wp.customize.control(controlId)) {
      return;
    }

    wp.customize.control(controlId, function (control) {
      const $select = control.container.find('select').first();
      if (!$select.length) {
        return;
      }

      const options = getSelectOptions($select);
      const setting = wp.customize(controlId);
      const selectedValue = setting ? setting() : $select.val();

      buildCustomFontSelect(control, $select, options, selectedValue);

      if (setting && !$select.data('authicaStaticSelectSettingBound')) {
        $select.data('authicaStaticSelectSettingBound', true);

        setting.bind(function (value) {
          const $currentSelect = control.container.find('select').first();
          const $custom = $currentSelect.next('.authica-font-select');
          const currentOptions = $custom.data('authicaFontOptions') || options;
          updateCustomSelectState($custom, currentOptions, value);
        });
      }
    });
  }

  function refreshAuthicaStaticSelectControls() {
    $('#customize-controls [id^="customize-control-authica_"] select').each(function () {
      const $select = $(this);
      const controlId = getControlIdFromSelect($select);

      if (!controlId || isFontControl(controlId)) {
        return;
      }

      refreshStaticSelectControl(controlId);
    });
  }

  function refreshFontControls(googleEnabled) {
    const options = buildFontOptions(googleEnabled);
    const choices = optionsToChoices(options);

    FONT_CONTROLS.forEach(function (controlId) {
      if (!wp.customize.control(controlId)) {
        return;
      }

      wp.customize.control(controlId, function (control) {
        control.params.choices = choices;

        const $select = control.container.find('select');
        const setting = wp.customize(controlId);
        const selectedValue = setting ? setting() : $select.val();
        const effectiveValue = replaceSelectOptions($select, options, selectedValue);

        buildCustomFontSelect(control, $select, options, effectiveValue);

        if (setting && !$select.data('authicaFontSettingBound')) {
          $select.data('authicaFontSettingBound', true);
          setting.bind(function (value) {
            const $currentSelect = control.container.find('select');
            const $custom = $currentSelect.next('.authica-font-select');
            const currentOptions = $custom.data('authicaFontOptions') || options;
            updateCustomSelectState($custom, currentOptions, value);
          });
        }
      });
    });
  }

  function resizeGoogleFontPreview() {
    const preview = document.getElementById('authica-google-font-preview');

    if (!preview || preview.style.display === 'none') {
      return;
    }

    const rect = preview.getBoundingClientRect();
    const bottomPadding = 16;
    const availableHeight = Math.max(320, window.innerHeight - rect.top - bottomPadding);

    preview.style.height = availableHeight + 'px';
    preview.style.maxHeight = 'none';
  }

  function bindPreviewResize() {
    if (previewResizeBound) {
      return;
    }

    previewResizeBound = true;

    $(window).on('resize.authicaFontPreview', resizeGoogleFontPreview);
  }

  function mountPreview(googleEnabled) {
    const controlContainer = $('#customize-control-authica_enable_google_fonts');
    if (!controlContainer.length) return;

    let $preview = $('#authica-google-font-preview');
    if (!$preview.length) {
      $preview = $('<div id="authica-google-font-preview" class="authica-font-preview"></div>');
      controlContainer.append($preview);
    }

    if (!googleEnabled) {
      $preview.hide().css({
        height: '',
        maxHeight: ''
      });
      return;
    }

    const listHtml = Object.keys(GOOGLE_FONTS).map(function (fontName) {
      return GOOGLE_FONTS[fontName];
    }).join('<br>');

    $preview.html(listHtml).show();
    bindPreviewResize();
    resizeGoogleFontPreview();
  }

  function syncGoogleFontState(enabled) {
    const googleEnabled = boolValue(enabled);

    refreshFontControls(googleEnabled);
    mountPreview(googleEnabled);
  }

  wp.customize.bind('ready', function () {
    refreshAuthicaStaticSelectControls();

    wp.customize.bind('section-expanded', function () {
      window.setTimeout(refreshAuthicaStaticSelectControls, 0);
    });

    wp.customize('authica_enable_google_fonts', function (setting) {
      syncGoogleFontState(setting());

      setting.bind(function (enabled) {
        syncGoogleFontState(enabled);
      });
    });
  });
})(jQuery);
