(function ($) {

(function bootAuthicaCustomizerPreload() {
  const minVisibleMs = 260;
  const maxVisibleMs = 3600;
  const fadeMs = 280;
  const startedAt = Date.now();
  let finished = false;

  function isAuthicaCustomizer() {
    try {
      const url = new URL(window.location.href);
      if (url.searchParams.get('authica') === '1') {
        return true;
      }
    } catch (e) {}

    const body = document.body;
    return !!(body && (
      body.classList.contains('authica-customizer') ||
      document.querySelector('#sub-accordion-panel-authica_panel')
    ));
  }

  function finishPreload() {
    if (finished || !document.body || !isAuthicaCustomizer()) {
      return;
    }

    finished = true;
    const remaining = Math.max(0, minVisibleMs - (Date.now() - startedAt));

    window.setTimeout(function () {
      document.body.classList.add('authica-customizer-ready');

      window.setTimeout(function () {
        document.body.classList.remove('authica-customizer-preload');
      }, fadeMs);
    }, remaining);
  }

  function bindPreviewIframe() {
    const iframe = document.querySelector('#customize-preview iframe');
    if (!iframe) {
      return false;
    }

    iframe.addEventListener('load', function () {
      window.setTimeout(finishPreload, 180);
    }, { once: true });

    try {
      if (iframe.contentDocument && iframe.contentDocument.readyState === 'complete') {
        window.setTimeout(finishPreload, 320);
      }
    } catch (e) {}

    return true;
  }

  function watchPreviewIframe() {
    if (bindPreviewIframe()) {
      return;
    }

    const target = document.body || document.documentElement;
    if (!target || typeof MutationObserver !== 'function') {
      return;
    }

    const observer = new MutationObserver(function () {
      if (bindPreviewIframe()) {
        observer.disconnect();
      }
    });

    observer.observe(target, { childList: true, subtree: true });
  }

  function boot() {
    if (!document.body || !isAuthicaCustomizer()) {
      return;
    }

    document.body.classList.add('authica-customizer', 'authica-customizer-preload');
    watchPreviewIframe();

    if (window.wp && wp.customize && typeof wp.customize.bind === 'function') {
      wp.customize.bind('ready', function () {
        watchPreviewIframe();
        window.setTimeout(finishPreload, 900);
      });
    }

    window.setTimeout(finishPreload, maxVisibleMs);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot, { once: true });
  } else {
    boot();
  }
})();


// --- Show range value (supports px, %, none; display scaling for opacity/glass) ---
(function () {
  // Per-setting fallbacks (optional; data-* on control/input takes precedence)
  const UNIT_BY_SETTING = {
    // sizes
    'authica_form_width': 'px',
    'authica_input_height': 'px',
    'authica_input_border_radius_tl': 'px',
    'authica_input_border_radius_tr': 'px',
    'authica_input_border_radius_br': 'px',
    'authica_input_border_radius_bl': 'px',
    'authica_input_border_radius': 'px',
    'authica_button_height_px': 'px',
    'authica_button_radius_tl': 'px',
    'authica_button_radius_tr': 'px',
    'authica_button_radius_br': 'px',
    'authica_button_radius_bl': 'px',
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
    'authica_css_background_opacity': '%',
    'authica_footer_bg_opacity':    '%',
    'authica_form_text_shadow_opacity': '%',
    'authica_title_shadow_opacity': '%',
    'authica_logo_shadow_opacity':  '%'
    ,
    'authica_form_overlay_border_opacity': '%',
    'authica_form_shadow_opacity': '%',
    'authica_message_border_opacity': '%'
    ,
    // message/captcha bar spacing
    'authica_messages_gap': 'px'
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

    // Push range updates to the setting on *input* so postMessage previews update while dragging.
    // Core often updates range settings on "change" (mouse-up) only.
    const settingId = id;
    if (settingId && window.wp && wp.customize && typeof wp.customize.value === 'function') {
      const setting = wp.customize.value(settingId);
      if (setting && typeof setting.set === 'function') {
        let setRaf = 0;
        const pushSetting = () => {
          if (setRaf) return;
          setRaf = requestAnimationFrame(() => {
            setRaf = 0;
            try { setting.set($range.val()); } catch (e) {}
          });
        };
        $range.off('input.authicaLive').on('input.authicaLive', pushSetting);
      }
    }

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

/* Authica Customizer: remove WordPress block-theme Site Editor notice and collapse its reserved space */
(function () {
  function isAuthicaCustomizer() {
    try {
      const url = new URL(window.location.href);
      if (url.searchParams.get('authica') === '1') {
        return true;
      }
    } catch (e) {}

    const body = document.body;
    return !!(body && (
      body.classList.contains('authica-customizer') ||
      document.querySelector('#sub-accordion-panel-authica_panel')
    ));
  }

  function getHeaderHeight() {
    const header = document.getElementById('customize-header-actions');
    return header ? Math.ceil(header.getBoundingClientRect().height) : 45;
  }

  function collapseSiteEditorNotice() {
    if (!isAuthicaCustomizer()) {
      return;
    }

    document.body.classList.add('authica-customizer');

    const notificationsArea = document.getElementById('customize-notifications-area');
    if (!notificationsArea) {
      return;
    }

    const siteEditorNotice = notificationsArea.querySelector('li[data-code="site_editor_block_theme_notice"]');
    if (siteEditorNotice) {
      siteEditorNotice.style.display = 'none';
    }

    const remainingVisible = Array.from(notificationsArea.querySelectorAll('li')).filter(function (item) {
      if (!item) return false;
      const style = window.getComputedStyle(item);
      return style.display !== 'none' && style.visibility !== 'hidden';
    });

    if (remainingVisible.length === 0) {
      notificationsArea.style.display = 'none';
      notificationsArea.style.minHeight = '0';
      notificationsArea.style.height = '0';
      notificationsArea.style.margin = '0';
      notificationsArea.style.padding = '0';
      notificationsArea.setAttribute('aria-hidden', 'true');

      const sidebarContents = document.querySelectorAll('.wp-full-overlay-sidebar-content');
      const top = getHeaderHeight() + 'px';
      sidebarContents.forEach(function (el) {
        el.style.top = top;
      });
    }
  }

  function bootAuthicaCustomizerNoticeFix() {
    if (!isAuthicaCustomizer()) {
      return;
    }

    collapseSiteEditorNotice();

    let raf = 0;
    const rerun = function () {
      if (raf) return;
      raf = window.requestAnimationFrame(function () {
        raf = 0;
        collapseSiteEditorNotice();
      });
    };

    const observer = new MutationObserver(rerun);
    observer.observe(document.body, { childList: true, subtree: true, attributes: true, attributeFilter: ['style', 'class'] });

    window.addEventListener('resize', rerun, { passive: true });
    document.addEventListener('DOMContentLoaded', rerun, { passive: true });

    if (window.wp && wp.customize && typeof wp.customize.bind === 'function') {
      wp.customize.bind('pane-contents-reflowed', rerun);
      wp.customize.bind('section-expanded', rerun);
      wp.customize.bind('panel-expanded', rerun);
      wp.customize.bind('pane-visible', rerun);
      wp.customize.bind('ready', rerun);
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bootAuthicaCustomizerNoticeFix);
  } else {
    bootAuthicaCustomizerNoticeFix();
  }
})();

(function () {
  const api = (window.wp && typeof wp.customize === 'function') ? wp.customize : null;
  if (!api) return;

  function getSettingValue(id, fallback) {
    if (typeof api.has === 'function' && !api.has(id)) return fallback;
    const setting = api(id);
    if (!setting) return fallback;
    if (typeof setting === 'function') return setting();
    if (typeof setting.get === 'function') return setting.get();
    return fallback;
  }

  function toggleControl(id, visible) {
    const control = api.control(id);
    if (!control || !control.container) return;
    control.container.toggle(!!visible);
  }

  function getControlFields(id) {
    const control = api.control(id);
    if (!control || !control.container) return [];

    return Array.prototype.slice.call(
      control.container.find('input, textarea, select')
    );
  }

  function setControlEnabled(id, enabled) {
    getControlFields(id).forEach(function (field) {
      field.disabled = !enabled;
      field.setAttribute('aria-disabled', enabled ? 'false' : 'true');

      if (enabled) {
        field.removeAttribute('tabindex');
      } else {
        field.setAttribute('tabindex', '-1');
      }
    });
  }

  function syncSettingFromControl(id) {
    if (typeof api.has === 'function' && !api.has(id)) return;

    api(id, function (setting) {
      getControlFields(id).forEach(function (field) {
        if (field.dataset.authicaLiveInputBound === '1') return;

        field.dataset.authicaLiveInputBound = '1';
        field.addEventListener('input', function () {
          setting.set(field.value);
        });
      });
    });
  }

  function updateCssBackgroundControls() {
    const selected = getSettingValue('authica_css_background_style', 'authica-default');
    const isCustom = selected === 'custom';
    const hasCssBackground = selected !== 'none';

    toggleControl('authica_css_background_style', true);
    toggleControl('authica_css_background_opacity', hasCssBackground);
    setControlEnabled('authica_css_background_opacity', hasCssBackground);
    toggleControl('authica_custom_css_background', isCustom);
    setControlEnabled('authica_custom_css_background', isCustom);

    if (typeof window.updateAuthicaRangeLabels === 'function') {
      window.updateAuthicaRangeLabels();
    }
  }

  function bindSetting(id) {
    if (typeof api.has === 'function' && !api.has(id)) return;
    api(id, function (setting) {
      setting.bind(updateCssBackgroundControls);
    });
  }

  api.bind('ready', function () {
    bindSetting('authica_enable_bg_image');
    bindSetting('authica_css_background_style');
    syncSettingFromControl('authica_custom_css_background');
    updateCssBackgroundControls();
  });
})();

/* Authica Customizer: Additional CSS/JS editor sizing is handled by CSS so mouse resizing stays available. */

