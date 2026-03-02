(function ($) {

// --- Show range value (supports px, %, none; display scaling for opacity/glass) ---
(function () {
  // Per-setting fallbacks (optional; data-* on control/input takes precedence)
  const UNIT_BY_SETTING = {
    // sizes
    'authica_form_width': 'px',
    'authica_input_height': 'px',
    'authica_input_border_radius': 'px',
    'authica_button_height_px': 'px',
    'authica_button_radius': 'px',
	'authica_button_outline': 'px',
    'authica_title_size': 'px',
    'authica_title_line_height': '',
    'authica_form_border_radius_tl': 'px',
    'authica_form_border_radius_tr': 'px',
    'authica_form_border_radius_br': 'px',
    'authica_form_border_radius_bl': 'px',
    // legacy (pre per-corner)
    'authica_form_border_radius': 'px',
    'authica_form_blur_strength': 'px',       // glass: blur in px
    'authica_form_shadow_size': 'px',
    'authica_form_overlay_border_size': 'px',

    // percents
    'authica_button_width_percent': '%',
    'authica_form_offset_percent': '%',

    // opacities (stored 0–1 but we want to show %)
    'authica_form_overlay_opacity': '%',
    'authica_bg_overlay_opacity':   '%',
    'authica_footer_bg_opacity':    '%',
    'authica_form_text_shadow_opacity': '%',
    'authica_title_shadow_opacity': '%',
    'authica_logo_shadow_opacity':  '%'
    ,
    'authica_form_overlay_border_opacity': '%',
    'authica_form_shadow_opacity': '%',
    'authica_message_border_opacity': '%'
  };

  // If a setting is 0–1 but you want to **display** percentage, set scale 100 here
  const SCALE_BY_SETTING = {
    'authica_form_overlay_opacity': 100,
    'authica_bg_overlay_opacity':   100,
    'authica_footer_bg_opacity':    100,
    'authica_form_text_shadow_opacity': 100,
    'authica_title_shadow_opacity': 100,
    'authica_logo_shadow_opacity':  100
    ,
    'authica_form_overlay_border_opacity': 100,
    'authica_form_shadow_opacity': 100,
    'authica_message_border_opacity': 100
  };

  // Optional label decimal overrides (otherwise inferred from input step)
  const DECIMALS_BY_SETTING = {
    'authica_form_overlay_opacity': 0,
    'authica_bg_overlay_opacity':   0,
    'authica_footer_bg_opacity':    0,
    'authica_form_shadow_opacity': 0,
    'authica_message_border_opacity': 0
  };

  function getSettingId($range) {
    return (
      $range.attr('data-customize-setting-link') ||
      $range.attr('data-setting-link') || ''
    );
  }

  function decimalsFromStep(stepStr) {
    const s = (stepStr || '1') + '';
    const i = s.indexOf('.');
    return i === -1 ? 0 : (s.length - i - 1);
  }

  function detectUnit($control, $range, id) {
    // explicit data-unit wins
    const du = ($control.data('unit') ?? $range.data('unit') ?? '').toString();
    if (du) return du;

    // per-setting fallback
    if (Object.prototype.hasOwnProperty.call(UNIT_BY_SETTING, id)) return UNIT_BY_SETTING[id];

    // heuristic
    if (/percent|opacity|alpha|_pct|_percent/i.test(id)) return '%';
    if (/radius|width|height|size|padding|margin|shadow|blur/i.test(id)) return 'px';
    return ''; // none
  }

  function detectScale($control, $range, id) {
    const ds = $control.data('scale') ?? $range.data('scale');
    if (ds != null && ds !== '') {
      const n = parseFloat(ds);
      return isFinite(n) && n !== 0 ? n : 1;
    }
    return SCALE_BY_SETTING[id] || 1;
  }

  function detectDecimals($control, $range, id, scale) {
    const dd = $control.data('decimals') ?? $range.data('decimals');
    if (dd != null && dd !== '') {
      const n = parseInt(dd, 10);
      return isFinite(n) ? Math.max(0, n) : 0;
    }
    if (DECIMALS_BY_SETTING[id] != null) return DECIMALS_BY_SETTING[id];

    // infer from step; if scaled to %, default to 0 decimals
    if (scale !== 1) return 0;
    return decimalsFromStep($range.attr('step'));
  }

  function formatValue(raw, unit, scale, dp) {
    let n = parseFloat(raw);
    if (!isFinite(n)) return raw;
    n = n * (scale || 1);
    let out = dp > 0 ? n.toFixed(dp) : (Math.round(n) + '');
    // trim trailing zeros
    out = out.replace(/(\.\d*?[1-9])0+$/,'$1').replace(/\.0+$/,'');
    return unit ? (out + unit) : out;
  }

  function setupControl($control) {
    const $label = $control.find('.customize-control-title').first();
    const $range = $control.find('input[type="range"]').first();
    if (!$range.length || !$label.length) return;

    // wrap once for a right-aligned value
    if (!$label.parent().hasClass('authica-flex-row')) {
      $label.wrap('<span class="authica-flex-row" style="display:flex;align-items:center;justify-content:space-between;width:100%;gap:.5rem;"></span>');
    }

    // ensure/insert value element
    let $value = $label.siblings('.authica-range-value');
    if (!$value.length) {
      $value = jQuery('<span class="authica-range-value" style="font-weight:normal;color:#333;padding-left:12px;font-size:12px;"></span>');
      $label.after($value);
    }

    const id   = getSettingId($range);
    const unit = detectUnit($control, $range, id);
    const scl  = detectScale($control, $range, id);
    const dp   = detectDecimals($control, $range, id, scl);

    // render (throttled while dragging)
    const render = () => {
      $value.text(formatValue($range.val(), unit, scl, dp));
    };
    let raf = 0;
    const onInput = () => {
      if (raf) return;
      raf = requestAnimationFrame(() => { raf = 0; render(); });
    };

    render();
    $range.off('input.authica change.authica').on('input.authica change.authica', onInput);
  }

  // scan all range controls
  window.updateAuthicaRangeLabels = function updateAuthicaRangeLabels() {
    jQuery('.customize-control-range').each(function () {
      setupControl(jQuery(this));
    });
  };
})();

jQuery(document).ready(updateAuthicaRangeLabels);
wp.customize.bind('section-expanded', updateAuthicaRangeLabels);
wp.customize.bind('widget-updated',   updateAuthicaRangeLabels);









})(jQuery);