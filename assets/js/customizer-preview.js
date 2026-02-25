(function ($) {

  // prevent double init
  if (window.__authicaPreviewInit) return;
  window.__authicaPreviewInit = true;

  // strict guard: Customizer API must be callable
  var api = (window.wp && typeof wp.customize === 'function') ? wp.customize : null;
  if (!api) return;

  // --- helpers ------------------------------------------------------
  function hasSetting(id) {
    return !!(api && typeof api.has === 'function' && api.has(id));
  }
  function val(id, fallback) {
    if (!hasSetting(id)) return fallback;
    var s = api(id);
    if (!s) return fallback;
    if (typeof s === 'function') return s();
    if (typeof s.get === 'function') return s.get();
    return fallback;
  }
  function hexToRgba(hex, alpha) {
    hex = String(hex || '').replace('#', '');
    let r = 0, g = 0, b = 0;
    if (hex.length === 3) {
      r = parseInt(hex[0] + hex[0], 16);
      g = parseInt(hex[1] + hex[1], 16);
      b = parseInt(hex[2] + hex[2], 16);
    } else if (hex.length === 6) {
      r = parseInt(hex.substring(0, 2), 16);
      g = parseInt(hex.substring(2, 4), 16);
      b = parseInt(hex.substring(4, 6), 16);
    }
    return 'rgba(' + r + ', ' + g + ', ' + b + ', ' + (alpha == null ? 1 : alpha) + ')';
  }

  // --- Logo (all forms: login, register, lostpass) ----------------
  function removeDefaultLogosInForm(form, wrapper) {
    form.querySelectorAll('img.authica-logo').forEach(function(node) {
      if (!wrapper.contains(node)) node.remove();
    });
  }

  function ensureLogoWrapper(form, id) {
    // keep wrapper local to THIS form, not global
    let wrapper = form.querySelector('#' + id);
    if (!wrapper) {
      wrapper = document.createElement('div');
      wrapper.id = id;
      wrapper.className = 'authica-header no-bg';
      form.insertBefore(wrapper, form.firstChild);
    } else if (!form.contains(wrapper)) {
      form.insertBefore(wrapper, form.firstChild);
    }

    removeDefaultLogosInForm(form, wrapper);

    let img = wrapper.querySelector('.authica-logo');
    if (!img) {
      img = document.createElement('img');
      img.className = 'authica-logo';
      img.alt = 'Login Logo';
      img.decoding = 'async';
      img.loading = 'eager';
      img.fetchPriority = 'high'; // hint to browser
      wrapper.appendChild(img);
    }
    return { wrapper, img };
  }

  const schedule = (() => {
    let raf = 0;
    return (fn) => {
      if (raf) cancelAnimationFrame(raf);
      raf = requestAnimationFrame(() => { raf = 0; fn(); });
    };
  })();

  function setStyleIfChanged(el, prop, value) {
    if (el.style[prop] !== value) el.style[prop] = value;
  }

  function isOn(v) {
    // WP Customizer often gives '0'/'1'; coerce correctly
    return v === true || v === 1 || v === '1' || v === 'on' || v === 'true';
  }

  function removeAllLogoWrappers() {
    // Remove ANY prior logo wrapper variants, anywhere
    document.querySelectorAll(
      '#authica-logo-wrapper, [id^="authica-logo-wrapper--"], .authica-logo-wrapper'
    ).forEach(n => n.remove());

    // Also remove any server-rendered defaults inside our forms (if any)
    document.querySelectorAll('.authica-form-overlay, .authica-register-overlay, .authica-lostpass-overlay')
      .forEach(form => {
        form.querySelectorAll('img.authica-logo').forEach(n => n.remove());
      });
  }

  function renderLogo() {
    schedule(() => {
      const url     = val('authica_logo_image', '');
      const visible = isOn(val('authica_show_logo', 0)); // correct boolean

      // If hidden or missing URL, nuke ALL logo wrappers (and any defaults) and bail
      if (!visible || !url) {
        removeAllLogoWrappers();
        return;
      }

      // Preload once
      if (!document.querySelector('link[data-authica="logo-preload"][href="' + url + '"]')) {
        const link = document.createElement('link');
        link.rel = 'preload'; link.as = 'image'; link.href = url;
        link.setAttribute('data-authica', 'logo-preload');
        document.head.appendChild(link);
      }

      const size   = parseInt(val('authica_logo_size', 100), 10) || 100;
      const margin = parseInt(val('authica_logo_margin', 0), 10) || 0;
      const padB   = parseInt(val('authica_logo_padding_bottom', 0), 10) || 0;
      const sSize  = parseInt(val('authica_logo_shadow', 0), 10) || 0;
      const sCol   = val('authica_logo_shadow_color', '#000000');
      const sOpac  = parseFloat(val('authica_logo_shadow_opacity', 0.3));

      // Ensure wrappers in ALL three overlays
      document.querySelectorAll('.authica-form-overlay, .authica-register-overlay, .authica-lostpass-overlay')
        .forEach(form => {
          let key = 'login';
          if (form.classList.contains('authica-register-overlay')) key = 'register';
          else if (form.classList.contains('authica-lostpass-overlay')) key = 'lostpass';

          const { wrapper, img } = ensureLogoWrapper(form, 'authica-logo-wrapper--' + key);

          // (Re)set src only if changed
          if (img.dataset.src !== url) {
            const pre = new Image();
            pre.decoding = 'async';
            pre.fetchPriority = 'high';
            pre.src = url;
            const apply = () => { img.src = url; img.dataset.src = url; };
            pre.decode ? pre.decode().then(apply).catch(apply) : apply();
          }

          // Styles
          if (img.style.width         !== `${size}px`)  img.style.width         = `${size}px`;
          if (img.style.margin        !== `${margin}px`)img.style.margin        = `${margin}px`;
          if (img.style.paddingBottom !== `${padB}px`)  img.style.paddingBottom = `${padB}px`;
          const filter = sSize > 0 ? ('drop-shadow(0 0 ' + sSize + 'px ' + hexToRgba(sCol, sOpac) + ')') : 'none';
          if (img.style.filter        !== filter)       img.style.filter        = filter;
        });
    });
  }

  function bindLogo() {
    api.bind('ready', renderLogo);
    [
      'authica_logo_image','authica_show_logo','authica_logo_size','authica_logo_margin',
      'authica_logo_padding_bottom','authica_logo_shadow','authica_logo_shadow_color','authica_logo_shadow_opacity'
    ].forEach(id => api(id, s => s.bind(renderLogo)));

    // Wait ONCE for any overlay to appear, then disconnect
    if (!document.querySelector('.authica-form-overlay, .authica-register-overlay, .authica-lostpass-overlay')) {
      const mo = new MutationObserver((_, obs) => {
        if (document.querySelector('.authica-form-overlay, .authica-register-overlay, .authica-lostpass-overlay')) {
          obs.disconnect(); renderLogo();
        }
      });
      mo.observe(document.documentElement, { childList: true, subtree: true });
    }
  }
  bindLogo();

  // --- Remember me --------------------------------------------------
  function updateRememberMeAlignment() {
    // Apply to both "Remember Me" and "Remember this device"
    const rows = document.querySelectorAll('.authica-remember-me');
    const btn  = document.querySelector('.authica-login-btn');
    if (!rows.length || !btn) return;

    const btnWidth    = btn.offsetWidth;
    const parentWidth = btn.parentElement ? btn.parentElement.offsetWidth : 0;
    const isFullWidth = Math.abs(btnWidth - parentWidth) < 2;

    rows.forEach(function (row) {
      row.classList.remove('centered');
      if (!isFullWidth) {
        row.classList.add('centered');
      }
    });
  }

  function toggleRememberMe(isDisabled) {
    // Only main "Remember Me" row, not the 2FA one.
    const remember = document.querySelector('.authica-remember-me:not(.authica-remember-device)');
    if (!remember) return;

    if (isDisabled) {
      remember.classList.add('authica-remember-hidden');
      remember.classList.remove('centered');
    } else {
      remember.classList.remove('authica-remember-hidden');
      setTimeout(updateRememberMeAlignment, 30);
    }
  }

  api('authica_disable_remember_me', function (setting) {
    setting.bind(function (v) { toggleRememberMe(v); });
    toggleRememberMe(setting.get());
  });

  // --- Custom CSS / JS ----------------------------------------------
  api('authica_custom_css', function (setting) {
    setting.bind(function (css) {
      let tag = document.getElementById('authica-custom-css');
      if (!tag) { tag = document.createElement('style'); tag.id = 'authica-custom-css'; document.head.appendChild(tag); }
      tag.textContent = css || '';
    });
  });
  api('authica_custom_js', function (setting) {
    setting.bind(function (js) {
      let tag = document.getElementById('authica-custom-js');
      if (!tag) { tag = document.createElement('script'); tag.id = 'authica-custom-js'; document.body.appendChild(tag); }
      const fresh = document.createElement('script');
      fresh.id = 'authica-custom-js';
      fresh.textContent = js || '';
      tag.replaceWith(fresh);
    });
  });

  // --- Messages show style, animation & position --------------------
  const animationMap = {
    'none':'', 'fade':'authica-welcome-anim-fade', 'slide':'authica-welcome-anim-slide',
    'zoom':'authica-welcome-anim-zoom', 'bounce':'authica-welcome-anim-bounce', 'pulse':'authica-welcome-anim-pulse'
  };
  const animationClasses = Object.values(animationMap).filter(Boolean);
  const styleMap = {
    'bubble':'authica-welcome-style-bubble','banner':'authica-welcome-style-banner',
    'card':'authica-welcome-style-card','minimal':'authica-welcome-style-minimal'
  };
  const styleClasses = Object.values(styleMap);
  const positionMap = { 'top':'authica-welcome-pos-top', 'below':'authica-welcome-pos-below' };
  const positionClasses = Object.values(positionMap);
  let welcomeTimeout = null;

  function resetAllBars() {
    const topBar = document.getElementById('authica-message-bar');
    const belowBar = document.getElementById('authica-message-bar-below');
    [topBar, belowBar].forEach(bar => {
      if (bar) {
        bar.textContent = '';
        bar.style.display = 'none';
        bar.classList.remove('authica-message-error', ...animationClasses, ...styleClasses, ...positionClasses, 'authica-hide');
      }
    });
    if (welcomeTimeout) { clearTimeout(welcomeTimeout); welcomeTimeout = null; }
  }
  function replayWelcomeMessage(animationKey, styleKey, positionKey) {
    const barId = positionKey === 'below' ? 'authica-message-bar-below' : 'authica-message-bar';
    const welcome = document.getElementById(barId);
    if (!welcome) return;
    welcome.classList.remove(...animationClasses, ...styleClasses, ...positionClasses, 'authica-hide');
    if (styleMap[styleKey])       welcome.classList.add(styleMap[styleKey]);
    if (positionMap[positionKey]) welcome.classList.add(positionMap[positionKey]);
    if (animationMap[animationKey]) {
      void welcome.offsetWidth;
      welcome.classList.add(animationMap[animationKey]);
    }
    if (welcomeTimeout) clearTimeout(welcomeTimeout);
    welcomeTimeout = setTimeout(() => {
      if (animationMap[animationKey]) welcome.classList.remove(animationMap[animationKey]);
      void welcome.offsetWidth;
      welcome.classList.add('authica-hide');
    }, 4000);
  }
  // Track which source last drove the preview: 'welcome' or 'error'
  let authicaLastMessagePreviewSource = null;

  function getValsAndReplay(source) {
    const anim        = val('authica_welcome_animation', 'none');
    const style       = val('authica_welcome_style', 'bubble');
    const pos         = val('authica_welcome_position', 'top');
    const showWelcome = !!val('authica_welcome_enable', false);
    const showError   = !!val('authica_error_enable', false);

    resetAllBars();

    // Decide which mode we're previewing: welcome or error
    let mode = source || authicaLastMessagePreviewSource;

    if (!mode) {
      // If we don't know yet, pick one that is currently enabled
      if (showWelcome) {
        mode = 'welcome';
      } else if (showError) {
        mode = 'error';
      } else {
        // nothing enabled at all
        return;
      }
    }

    // If we're previewing welcome but welcome is OFF → show nothing
    if (mode === 'welcome' && !showWelcome) {
      authicaLastMessagePreviewSource = 'welcome';
      return;
    }

    // If we're previewing error but error is OFF → show nothing
    if (mode === 'error' && !showError) {
      authicaLastMessagePreviewSource = 'error';
      return;
    }

    authicaLastMessagePreviewSource = mode;

    const barId     = (pos === 'below') ? 'authica-message-bar-below' : 'authica-message-bar';
    const activeBar = document.getElementById(barId);
    if (!activeBar) return;

    activeBar.style.display = '';

    // Base preview text – same for both
    activeBar.textContent = 'Message is enabled';

    // Reset + apply error styling only when previewing error
    activeBar.classList.remove('authica-message-error');
    if (mode === 'error') {
      activeBar.classList.add('authica-message-error');
    }

    replayWelcomeMessage(anim, style, pos);
  }

  // Throttle preview updates so Customizer doesn’t feel laggy
  function scheduleWelcomePreview(source) {
    schedule(function () {
      getValsAndReplay(source);
    });
  }

  api('authica_welcome_animation', s => s.bind(() => {
    // Use whatever was last used (welcome/error) when tweaking animation
    scheduleWelcomePreview();
  }));

  api('authica_welcome_style', s => s.bind(() => {
    scheduleWelcomePreview();
  }));

  api('authica_welcome_position', s => s.bind(() => {
    scheduleWelcomePreview();
  }));

  api('authica_welcome_enable', s => s.bind(() => {
    authicaLastMessagePreviewSource = 'welcome';
    scheduleWelcomePreview('welcome');
  }));

  api('authica_error_enable', s => s.bind(() => {
    authicaLastMessagePreviewSource = 'error';
    scheduleWelcomePreview('error');
  }));

  // Error/Welcome checkboxes (show/hide block)
  api('authica_error_enable', s => s.bind(enabled => {
    const msg = document.querySelector('.authica-welcome-message'); if (msg) msg.style.display = enabled ? '' : 'none';
  }));
  api('authica_welcome_enable', s => s.bind(enabled => {
    const msg = document.querySelector('.authica-welcome-message'); if (msg) msg.style.display = enabled ? '' : 'none';
  }));

  // --- Form radius -------------------------------------------------
  api('authica_form_border_radius', function (s) {
    s.bind(function (px) {
      document.querySelectorAll('.authica-form-overlay, .authica-welcome-message').forEach(function(el) {
        el.style.setProperty('--authica-form-border-radius', (parseInt(px,10)||0) + 'px');
      });
    });
  });

  // --- Footer toggles/appearance -----------------------------------
  api('authica_footer_enable', s => s.bind(enabled => { $('.authica-footer-bar').toggle(!!enabled); }));
  api('authica_footer_padding', s => s.bind(p => {
    $('.authica-footer-bar').css({'padding-top': (p||0)+'px', 'padding-bottom': (p||0)+'px'});
  }));
  function updateFooterBg() {
    const color   = val('authica_footer_bg_color', '#000000');
    const opacity = parseFloat(val('authica_footer_bg_opacity', 1));
    $('.authica-footer-bar').css('background', hexToRgba(color, opacity));
  }
  api('authica_footer_bg_color',   s => s.bind(updateFooterBg));
  api('authica_footer_bg_opacity', s => s.bind(updateFooterBg));
  function updateFooterLayout() {
    const leftEnabled  = !!val('authica_custom_html_4_enable', false);
    const rightEnabled = !!val('authica_custom_html_5_enable', false);
    var $row = $('.authica-footer-row').first();
    $('.authica-footer-left').toggle(leftEnabled);
    $('.authica-footer-right').toggle(rightEnabled);
    $row.removeClass('authica-footer-single');
    if ((leftEnabled && !rightEnabled) || (!leftEnabled && rightEnabled)) $row.addClass('authica-footer-single');
    $('.authica-footer-left, .authica-footer-right').css('width', '');
    if (leftEnabled && rightEnabled) {
      $('.authica-footer-left, .authica-footer-right').css('width', '50%');
    } else if (leftEnabled) {
      $('.authica-footer-left').css('width', '100%'); $('.authica-footer-right').css('width', '0');
    } else if (rightEnabled) {
      $('.authica-footer-left').css('width', '0'); $('.authica-footer-right').css('width', '100%');
    }
  }
  api('authica_custom_html_4_enable', s => s.bind(updateFooterLayout));
  api('authica_custom_html_5_enable', s => s.bind(updateFooterLayout));
  api('authica_custom_html_4', s => s.bind(html => { $('.authica-footer-left').html(html); }));
  api('authica_custom_html_5', s => s.bind(html => { $('.authica-footer-right').html(html); }));
  api('authica_custom_html_4_align', s => { $('.authica-footer-left').css('text-align', s.get()); s.bind(a => $('.authica-footer-left').css('text-align', a)); });
  api('authica_custom_html_5_align', s => { $('.authica-footer-right').css('text-align', s.get()); s.bind(a => $('.authica-footer-right').css('text-align', a)); });
  $(document).ready(updateFooterLayout);

  // --- Footer shadow ------------------------------------------------
  function updateFooterShadow() {
    const color   = val('authica_footer_shadow_color', '#000000');
    const size    = parseInt(val('authica_footer_shadow_size', 0), 10);
    const opacity = parseFloat(val('authica_footer_shadow_opacity', 0.3));
    const rgba = hexToRgba(color, opacity);
    var bar = $('.authica-footer-bar')[0];
    if (bar) bar.style.setProperty('box-shadow', '0 -2px ' + size + 'px ' + rgba, 'important');
  }
  api('authica_footer_shadow_color', s => s.bind(updateFooterShadow));
  api('authica_footer_shadow_size',  s => s.bind(updateFooterShadow));
  api('authica_footer_shadow_opacity', s => s.bind(updateFooterShadow));
  $(document).ready(updateFooterShadow);

  // Disable captcha in iframe (visual only)
  if (document.body.classList.contains('customize-preview')) {
    document.querySelectorAll('.authica-recaptcha').forEach(function(div) {
      div.classList.add('authica-captcha-preview');
    });
  }

  // --- Footer text ----------------------------------------------------
  (function (api, d) {
    if (!api || !d) return; // preview only

    var FOOTER_SEL = '.authica-footer-message'; // left + right blocks

    function applyStyles(partial) {
      d.querySelectorAll(FOOTER_SEL).forEach(function (el) {
        if (!el) return;
        if (partial.family !== undefined && partial.family !== null) {
          el.style.fontFamily = partial.family
            ? partial.family + ', system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif'
            : '';
        }
        if (partial.color !== undefined && partial.color !== null) {
          el.style.color = partial.color || '';
        }
        if (partial.size !== undefined && partial.size !== null) {
          var n = parseInt(partial.size, 10);
          if (!isFinite(n)) n = 12;
          if (n < 10) n = 10;
          if (n > 36) n = 36;
          el.style.fontSize = n + 'px';
        }
      });
    }

    function current(id, fallback) {
      try { return api.has(id) ? api(id).get() : fallback; } catch (e) { return fallback; }
    }
    function reapplyAll() {
      applyStyles({
        family: current('authica_footer_font_family', 'Arial'),
        color:  current('authica_footer_text_color', '#444444'),
        size:   current('authica_footer_text_size', 12)
      });
    }

    api('authica_footer_font_family', function (s) {
      if (s.get) applyStyles({ family: s.get() });
      s.bind(function (v) { applyStyles({ family: v }); });
    });

    api('authica_footer_text_color', function (s) {
      if (s.get) applyStyles({ color: s.get() });
      s.bind(function (v) { applyStyles({ color: v }); });
    });

    api('authica_footer_text_size', function (s) {
      if (s.get) applyStyles({ size: s.get() });
      s.bind(function (v) { applyStyles({ size: v }); });
    });

    var mo = new MutationObserver(function () { reapplyAll(); });
    mo.observe(d.body, { childList: true, subtree: true });

    api.bind('ready', reapplyAll);
  })(window.wp && window.wp.customize, document);

  // --- Login Button styling B I U -----------------------------------
  function getButtonTextEls() { return document.querySelectorAll('.authica-btn-text'); }
  api.bind('preview-ready', () => {
    const updateBtn = () => {
      getButtonTextEls().forEach(btnText => {
        btnText.style.fontWeight    = val('authica_button_bold', false) ? 'bold' : 'normal';
        btnText.style.fontStyle     = val('authica_button_italic', false) ? 'italic' : 'normal';
        btnText.style.textDecoration= val('authica_button_underline', false) ? 'underline' : 'none';
      });
    };
    api('authica_button_bold',      s => s.bind(updateBtn));
    api('authica_button_italic',    s => s.bind(updateBtn));
    api('authica_button_underline', s => s.bind(updateBtn));
    updateBtn();
  });

  // --- Title styling B I U (apply to ALL forms) -----------------------
  api.bind('preview-ready', () => {
    const getAllTitleEls = () => document.querySelectorAll('.authica-title-text');

    const applyBIU = () => {
      const isBold   = !!val('authica_title_bold', false);
      const isItalic = !!val('authica_title_italic', false);
      const isUnder  = !!val('authica_title_underline', false);

      getAllTitleEls().forEach(t => {
        t.style.fontWeight     = isBold ? '700' : '400';
        t.style.fontStyle      = isItalic ? 'italic' : 'normal';
        t.style.textDecoration = isUnder ? 'underline' : 'none';
      });
    };

    api('authica_title_bold',      s => s.bind(applyBIU));
    api('authica_title_italic',    s => s.bind(applyBIU));
    api('authica_title_underline', s => s.bind(applyBIU));

    applyBIU();
  });

  // --- Button layout/appearance -------------------------------------
  api('authica_login_btn_margin_vertical', s => s.bind(v => {
    document.querySelectorAll('.authica-login-btn').forEach(btn => { btn.style.marginTop = (v||0) + 'px'; });
  }));
  api('authica_button_text_vertical_offset', s => s.bind(v => {
    document.querySelectorAll('.authica-btn-text').forEach(t => { t.style.transform = 'translateY('+(v||0)+'px)'; });
  }));
  api('authica_button_outline', s => s.bind(v => {
    document.querySelectorAll('.authica-login-btn').forEach(btn => {
      btn.style.borderWidth = (v||0) + 'px';
      btn.style.borderStyle = (v||0) > 0 ? 'solid' : 'none';
    });
  }));
  api('authica_button_outline_color', s => s.bind(v => {
    document.querySelectorAll('.authica-login-btn').forEach(btn => { btn.style.borderColor = v; });
  }));
  function updateButtonGradient() {
    const style  = val('authica_button_gradient_style', 'none');
    const color1 = val('authica_button_gradient_color_1', '#000000');
    const color2 = val('authica_button_gradient_color_2', '#ffffff');
    const bg     = val('authica_button_bg_color', '#333333');
    let grad = bg;
    switch(style){
      case 'top':      grad = 'linear-gradient(180deg,'+color1+' 0%,'+color2+' 100%)'; break;
      case 'bottom':   grad = 'linear-gradient(0deg,'+color1+' 0%,'+color2+' 100%)'; break;
      case 'left':     grad = 'linear-gradient(90deg,'+color1+' 0%,'+color2+' 100%)'; break;
      case 'right':    grad = 'linear-gradient(270deg,'+color1+' 0%,'+color2+' 100%)'; break;
      case 'diagonal': grad = 'linear-gradient(135deg,'+color1+' 0%,'+color2+' 100%)'; break;
      case 'none':     grad = bg; break;
    }
    document.querySelectorAll('.authica-login-btn').forEach(btn => { btn.style.background = (style === 'none') ? bg : grad; });
  }
  api('authica_button_gradient_style',   s => s.bind(updateButtonGradient));
  api('authica_button_gradient_color_1', s => s.bind(updateButtonGradient));
  api('authica_button_gradient_color_2', s => s.bind(updateButtonGradient));
  api('authica_button_bg_color',         s => s.bind(updateButtonGradient));
  $(document).ready(updateButtonGradient);

  // --- Custom HTML text --------------------------------------------------
  api('authica_custom_html_1_enable', s => s.bind(show => {
    document.querySelectorAll('.authica-custom-html-1').forEach(el => { el.style.display = show ? '' : 'none'; });
  }));
  api('authica_custom_html_1', s => s.bind(html => {
    document.querySelectorAll('.authica-custom-html-1').forEach(el => { el.innerHTML = html; });
  }));
  api('authica_custom_html_1_margin', s => s.bind(px => {
    document.querySelectorAll('.authica-custom-html-1').forEach(el => { el.style.marginTop = (px||0) + 'px'; });
  }));

  api('authica_custom_html_2_enable', s => s.bind(show => {
    document.querySelectorAll('.authica-custom-html-2').forEach(el => { el.style.display = show ? '' : 'none'; });
  }));
  api('authica_custom_html_2', s => s.bind(html => {
    document.querySelectorAll('.authica-custom-html-2').forEach(el => { el.innerHTML = html; });
  }));
  api('authica_custom_html_2_margin', s => s.bind(px => {
    document.querySelectorAll('.authica-custom-html-2').forEach(el => { el.style.marginTop = (px||0) + 'px'; });
  }));

  api('authica_custom_html_3_enable', s => s.bind(show => {
    document.querySelectorAll('.authica-custom-html-3').forEach(el => { el.style.display = show ? '' : 'none'; });
  }));
  api('authica_custom_html_3', s => s.bind(html => {
    document.querySelectorAll('.authica-custom-html-3').forEach(el => { el.innerHTML = html; });
  }));
  api('authica_custom_html_3_margin', s => s.bind(px => {
    document.querySelectorAll('.authica-custom-html-3').forEach(el => { el.style.marginTop = (px||0) + 'px'; });
  }));

  // --- Button -------------------------------------------------
  api('authica_button_font_family', s => s.bind(f => {
    const fam = "'" + (f || '') + "', sans-serif";
    document.querySelectorAll('.authica-login-btn').forEach(btn => {
      btn.style.setProperty('font-family', fam, 'important');
    });
  }));

  api('authica_button_text_color', s => s.bind(c => {
    const col = c || '';
    document.querySelectorAll('.authica-login-btn').forEach(btn => {
      btn.style.setProperty('color', col, 'important');
    });
  }));

  api('authica_button_text_size', s => s.bind(px => {
    const n = parseInt(px, 10) || 0;
    document.querySelectorAll('.authica-login-btn').forEach(btn => {
      btn.style.setProperty('font-size', n + 'px', 'important');
    });
  }));

  api('authica_button_width_percent', s => s.bind(p => {
    const n = parseInt(p, 10) || 0;
    document.querySelectorAll('.authica-login-btn').forEach(btn => {
      btn.style.setProperty('width', n + '%', 'important');
    });
    updateRememberMeAlignment();
  }));

  api('authica_button_height_px', s => s.bind(px => {
    const n = parseInt(px, 10) || 0;
    document.querySelectorAll('.authica-login-btn').forEach(btn => {
      btn.style.setProperty('height', n + 'px', 'important');
      // optional: keeps text vertically nice when forcing height
      btn.style.setProperty('line-height', n + 'px', 'important');
    });
  }));
  api('authica_button_radius', function (s) {
    const apply = (px) => {
      const n = parseInt(px, 10) || 0;
      document.querySelectorAll('.authica-login-btn').forEach(btn => {
        btn.style.setProperty('border-radius', n + 'px', 'important');
      });
    };
    apply(s.get ? s.get() : s());
    s.bind(apply);
  });

  // --- Input fields -------------------------------------------------
  api('authica_input_height', s => s.bind(h => {
    const n = parseInt(h, 10) || 0;
    document.querySelectorAll('.authica-input').forEach(el => {
      el.style.setProperty('height', n + 'px', 'important');
      // Optional: if you set a fixed height, this keeps text vertically centered better
      // el.style.setProperty('line-height', n + 'px', 'important');
    });
  }));

  api('authica_input_border_radius', s => s.bind(r => {
    const n = parseInt(r, 10) || 0;
    document.querySelectorAll('.authica-input').forEach(el => {
      el.style.setProperty('border-radius', n + 'px', 'important');
      el.style.setProperty('-webkit-appearance', 'none', 'important');
      el.style.setProperty('appearance', 'none', 'important');
      el.style.setProperty('background-clip', 'padding-box', 'important');
    });
  }));

  api('authica_input_margin_bottom', s => s.bind(m => {
    const n = parseInt(m, 10) || 0;
    document.querySelectorAll('.authica-input, .authica-remember-me').forEach(el => {
      el.style.setProperty('margin-bottom', n + 'px', 'important');
    });
  }));

  api('authica_input_padding_bottom', s => s.bind(p => {
    const n = parseInt(p, 10) || 0;
    document.querySelectorAll('.authica-input').forEach(el => {
      el.style.setProperty('padding-bottom', n + 'px', 'important');
    });
  }));

  api('authica_eye_icon_size', s => s.bind(n => {
    const px = parseInt(n, 10) || 0;
    document.querySelectorAll('.authica-eye').forEach(svg => {
      svg.style.setProperty('width', px + 'px', 'important');
      svg.style.setProperty('height', px + 'px', 'important');
    });
  }));

  api('authica_eye_icon_color', s => s.bind(c => {
    const col = c || '';
    document.querySelectorAll('.authica-eye').forEach(svg => {
      svg.style.setProperty('color', col, 'important');
      svg.style.setProperty('fill', col, 'important');
    });
  }));

  api.bind('preview-ready', function () {
    const settings = [
      'authica_input_font_size', 'authica_input_placeholder_color', 'authica_input_text_color',
      'authica_input_bg_color', 'authica_input_border_empty', 'authica_input_border_filled',
      'authica_input_border_width', 'authica_input_font'
    ];
    function updateAuthicaInputStyles() {
      const fontSize   = parseInt(val('authica_input_font_size', 16), 10);
      const phColor    = val('authica_input_placeholder_color', '#888888');
      const textColor  = val('authica_input_text_color', '#000000');
      const bgColor    = val('authica_input_bg_color', '#ffffff');
      const borderEmpty= val('authica_input_border_empty', '#cccccc');
      const borderFilled=val('authica_input_border_filled', '#666666');
      const borderWidth= parseInt(val('authica_input_border_width', 1),10);
      const fontFamily = String(val('authica_input_font', 'Arial') || '')
        .replace(/\s*\(Google\)\s*$/, '')
        .trim() || 'Arial';

      document.querySelectorAll('.authica-input').forEach(el => {
        const filled = el.value.trim().length > 0;
        el.style.fontSize = fontSize + 'px';
        el.style.color = textColor;
        el.style.backgroundColor = bgColor;
        el.style.fontFamily = "'" + fontFamily + "', sans-serif";
        el.style.border = borderWidth + 'px solid ' + (filled ? borderFilled : borderEmpty);
        el.style.setProperty('--authica-placeholder-color', phColor);
        if (!el._authicaInputListenerAttached) {
          el.addEventListener('input', () => {
            const isFilled = el.value.trim().length > 0;
            el.style.border = borderWidth + 'px solid ' + (isFilled ? borderFilled : borderEmpty);
          });
          el._authicaInputListenerAttached = true;
        }
      });
    }
    settings.forEach(id => { api(id, s => s.bind(updateAuthicaInputStyles)); });
    updateAuthicaInputStyles();
  });

  // --- Form padding and width -------------------------------------------
  api('authica_form_padding_all', function(s){
    s.bind(v => {
      document.querySelectorAll('.authica-form-overlay').forEach(o => {
        o.style.padding = (v||0) + 'px';
      });
    });
  });

  // --- Background / overlay -----------------------------------------
  function updateBackground() {
    const body = document.body;
    const enabled = !!val('authica_enable_bg_image', false);
    const bgUrl   = val('authica_bg_image', '');
    const fallback= val('authica_bg_color', '#f0f0f0');
    if (enabled && bgUrl) {
      body.style.backgroundImage = "url('" + bgUrl + "')";
      body.style.backgroundColor = 'transparent';
      updateBackgroundStyle();
    } else {
      body.style.backgroundImage = 'none';
      body.style.backgroundColor = fallback;
    }
  }
  function updateBackgroundStyle() {
    const repeat   = val('authica_bg_repeat', 'no-repeat');
    const position = val('authica_bg_position', 'center');
    const size     = val('authica_bg_size', 'cover');
    const body = document.body;
    body.style.backgroundRepeat = repeat;
    body.style.backgroundPosition = position;
    body.style.backgroundSize = size;
  }
  function updateOverlayPreview() {
    const overlay = document.querySelector('.authica-overlay-bg');
    if (!overlay) return;
    const style   = val('authica_overlay_style', 'none');
    const hex     = val('authica_bg_overlay_color', '#000000');
    const opacity = parseFloat(val('authica_bg_overlay_opacity', 0.4));
    const rgba = hexToRgba(hex, opacity), transparent = hexToRgba(hex, 0);
    let cssValue = 'none';
    switch(style){
      case 'solid':        cssValue = rgba; break;
      case 'fade-bottom':  cssValue = 'linear-gradient(to bottom,'+rgba+','+transparent+')'; break;
      case 'fade-top':     cssValue = 'linear-gradient(to top,'+rgba+','+transparent+')'; break;
      case 'fade-left':    cssValue = 'linear-gradient(to left,'+rgba+','+transparent+')'; break;
      case 'fade-right':   cssValue = 'linear-gradient(to right,'+rgba+','+transparent+')'; break;
      case 'fade-diagonal':
      case 'soft-diagonal':cssValue = 'linear-gradient(135deg,'+rgba+','+transparent+')'; break;
      case 'radial-focus': cssValue = 'radial-gradient(circle,'+rgba+' 0%,'+transparent+' 70%)'; break;
    }
    overlay.style.display = (style === 'none') ? 'none' : 'block';
    overlay.style.setProperty('--authica-overlay-gradient', cssValue);
    overlay.style.background = cssValue;
  }
  ['authica_enable_bg_image','authica_bg_image','authica_bg_color','authica_bg_repeat','authica_bg_position','authica_bg_size']
    .forEach(id => { api(id, s => s.bind(function(){ updateBackground(); updateBackgroundStyle(); })); });
  ['authica_overlay_style','authica_bg_overlay_color','authica_bg_overlay_opacity']
    .forEach(id => { api(id, s => s.bind(updateOverlayPreview)); });
  api.bind('ready', function () { updateBackground(); updateBackgroundStyle(); updateOverlayPreview(); });

  // --- Animations ----------------------------------------------------
  // BG -> body
  api('authica_bg_animation_style', function (s) {
    function apply(val) {
      const want = (val && val !== 'none') ? ('authica-anim-' + val) : null;
      const cur  = (document.body.className.match(/\bauthica-anim-(?!form-)[^\s]+/) || [null])[0];
      if (cur === want) return;
      document.body.className = document.body.className.replace(/\bauthica-anim-(?!form-)[^\s]+/g, '').trim();
      if (want) { void document.body.offsetWidth; document.body.classList.add(want); }
    }
    if (s.get) apply(s.get());
    s.bind(apply);
  });

  // FORM -> .authica-centerer
  api('authica_form_animation_style', function (s) {
    function apply(val) {
      const el = document.querySelector('.authica-centerer');
      if (!el) return;
      const want = (val && val !== 'none') ? ('authica-anim-' + val) : null;
      const cur  = (el.className.match(/\bauthica-anim-[^\s]+/) || [null])[0];
      if (cur === want) return;
      el.className = el.className.replace(/\bauthica-anim-[^\s]+/g, '').trim();
      if (want) { void el.offsetWidth; el.classList.add(want); }
    }
    if (s.get) apply(s.get());
    s.bind(apply);
  });

  // --- Form Shadow ---------------------------------------------------
  function updateFormShadow() {
    const forms = document.querySelectorAll('.authica-form-overlay');
    if (!forms.length) return;
    const color   = val('authica_form_shadow_color', '#000000');
    const size    = parseInt(val('authica_form_shadow_size', 0), 10);
    const opacity = parseFloat(val('authica_form_shadow_opacity', 1));
    const rgba = hexToRgba(color, opacity);
    const shadow = size > 0 ? ('0 0 ' + size + 'px ' + rgba) : 'none';
    forms.forEach(f => f.style.setProperty('--authica-form-shadow', shadow));
  }
  ['authica_form_shadow_color','authica_form_shadow_size','authica_form_shadow_opacity']
    .forEach(id => api(id, s => s.bind(updateFormShadow)));
  api.bind('preview-ready', () => { updateOverlayPreview(); updateFormShadow(); });

  // --- Form Text -----------------------------------------------------
  function updateFormTextStyles() {
    const color    = val('authica_form_text_color', '#444444');
    const font     = val('authica_form_text_font', 'Arial');
    const size     = parseInt(val('authica_form_text_size', 12), 10);
    const shSize   = parseInt(val('authica_form_text_shadow_size', 0), 10);
    const shColor  = val('authica_form_text_shadow_color', '#000000');
    const shOp     = parseFloat(val('authica_form_text_shadow_opacity', 0.2));
    const rgba     = hexToRgba(shColor, shOp);
    document.querySelectorAll('.authica-form-text, .authica-form-text a, .authica-remember-me, .authica-remember-me label')
      .forEach(el => {
        el.style.color = color;
        el.style.borderColor = color;
        el.style.fontFamily = "'" + font + "', sans-serif";
        el.style.fontSize = size + 'px';
        el.style.textShadow = '0 0 ' + shSize + 'px ' + rgba;
      });
  }
  ['authica_form_text_color','authica_form_text_font','authica_form_text_size','authica_form_text_shadow_size','authica_form_text_shadow_opacity','authica_form_text_shadow_color']
    .forEach(id => api(id, s => s.bind(updateFormTextStyles)));

  // --- Form overlay live --------------------------------------------
  function updateFormOverlayLive() {
    const overlays = document.querySelectorAll('.authica-form-overlay');
    if (!overlays.length) return;
    const style = val('authica_form_overlay_style', 'none');
    const hex   = val('authica_form_overlay_color', '#000000');
    const alpha = parseFloat(val('authica_form_overlay_opacity', 0));
    const blur  = parseInt(val('authica_form_blur_strength', 0), 10);
    const rgba  = hexToRgba(hex, alpha);
    const rgba0 = hexToRgba(hex, 0);
    overlays.forEach(el => {
      switch (style) {
        case 'solid':        el.style.background = rgba; break;
        case 'fade-bottom':  el.style.background = 'linear-gradient(to bottom,'+rgba+','+rgba0+')'; break;
        case 'fade-diagonal':el.style.background = 'linear-gradient(135deg,'+rgba+','+rgba0+')'; break;
        case 'radial-focus': el.style.background = 'radial-gradient(circle,'+rgba+' 0%,'+rgba0+' 70%)'; break;
        case 'fade-top':     el.style.background = 'linear-gradient(to top,'+rgba+','+rgba0+')'; break;
        case 'fade-left':    el.style.background = 'linear-gradient(to left,'+rgba+','+rgba0+')'; break;
        case 'fade-right':   el.style.background = 'linear-gradient(to right,'+rgba+','+rgba0+')'; break;
        default:             el.style.background = '';
      }
      if (blur > 0) {
        el.style.backdropFilter = 'blur(' + blur + 'px)';
        el.style.webkitBackdropFilter = 'blur(' + blur + 'px)';
      } else {
        el.style.backdropFilter = 'none';
        el.style.webkitBackdropFilter = 'none';
      }
    });
  }
  ['authica_form_overlay_style','authica_form_overlay_color','authica_form_overlay_opacity','authica_form_blur_strength']
    .forEach(id => api(id, s => s.bind(updateFormOverlayLive)));

  // --- Title controls (font, text, color, etc.) -----------------------
  api.bind('preview-ready', function () {
    const titles    = () => document.querySelectorAll('.authica-title-text');
    const eachTitle = fn => titles().forEach(fn);

    // FONT FAMILY
    api('authica_title_font_family', function (setting) {
      function applyFont(valFont) {
        let fam = String(valFont || '')
          .replace(/\s*\(Google\)\s*$/, '')
          .trim();

        eachTitle(t => {
          t.style.fontFamily = fam
            ? "'" + fam + "', system-ui, -apple-system, 'Segoe UI', Roboto, Arial, sans-serif"
            : '';
        });
      }
      applyFont(setting());
      setting.bind(applyFont);
    });

    // TEXT
    api('authica_title_text', function (setting) {
      function applyText(v) {
        eachTitle(t => { t.textContent = v; });
      }
      applyText(setting());
      setting.bind(applyText);
    });

    // SHOW / HIDE
    api('authica_show_title', function (setting) {
      function applyShow(v) {
        const show = !!v;
        eachTitle(t => { t.style.display = show ? '' : 'none'; });
      }
      applyShow(setting());
      setting.bind(applyShow);
    });

    // SHADOW (depends on 3 settings)
    ['authica_title_shadow_color','authica_title_shadow_opacity','authica_title_shadow_size']
      .forEach(id => {
        api(id, function (setting) {
          function applyShadow() {
            const size    = parseInt(api('authica_title_shadow_size')(), 10) || 0;
            const color   = api('authica_title_shadow_color')() || '#000000';
            const opacity = parseFloat(api('authica_title_shadow_opacity')() || 0.3);
            const shadow  = '0 0 ' + size + 'px ' + hexToRgba(color, opacity);
            eachTitle(t => { t.style.textShadow = shadow; });
          }
          applyShadow();
          setting.bind(applyShadow);
        });
      });

    // COLOR
    api('authica_title_color', function (setting) {
      function applyColor(v) {
        eachTitle(t => { t.style.color = v; });
      }
      applyColor(setting());
      setting.bind(applyColor);
    });

    // PADDING BOTTOM
    api('authica_title_padding_bottom', function (setting) {
      function applyPad(v) {
        const n = parseInt(v, 10) || 0;
        eachTitle(t => { t.style.paddingBottom = n + 'px'; });
      }
      applyPad(setting());
      setting.bind(applyPad);
    });

    // MARGINS
    api('authica_title_margin_all', function (setting) {
      function applyMargin(v) {
        const n = parseInt(v, 10) || 0;
        eachTitle(t => {
          t.style.removeProperty('margin');
          t.style.marginBlock  = n + 'px';
          t.style.marginInline = '0';
        });
      }
      applyMargin(setting());
      setting.bind(applyMargin);
    });

    // FONT SIZE
    api('authica_title_size', function (setting) {
      function applySize(v) {
        const n = parseInt(v, 10) || 0;
        eachTitle(t => { t.style.fontSize = n + 'px'; });
      }
      applySize(setting());
      setting.bind(applySize);
    });
  });

  // Duplicate-protection blur listener (unchanged)
  api('authica_form_blur_strength', s => s.bind(blur => {
    const overlay = document.querySelector('.authica-form-overlay'); if (!overlay) return;
    const b = parseFloat(blur);
    if (b > 0) { overlay.style.backdropFilter = 'blur('+b+'px)'; overlay.style.webkitBackdropFilter = 'blur('+b+'px)'; }
    else { overlay.style.backdropFilter = 'none'; overlay.style.webkitBackdropFilter = 'none'; }
  }));

  // --- Preview guard (single, consolidated) ---------------------------
  document.addEventListener('DOMContentLoaded', function () {
    if (window.__AUTHICA_PREVIEW_BLOCK__) return;
    var inPreview =
      (window.wp && wp.customize && wp.customize.preview) ||
      (window.self !== window.top) ||
      document.body.classList.contains('authica-in-customizer');
    if (!inPreview) return;
    window.__AUTHICA_PREVIEW_BLOCK__ = true;
    window.__AUTHICA_PREVIEW__ = true;

    // Block real form submits inside the preview iframe
    document.addEventListener('submit', function (e) {
      var f = e.target;
      if (!f) return;
      if (f.matches('#loginform, #authica-registerform, #authica-resetform, .authica-form-overlay form')) {
        e.preventDefault(); e.stopPropagation();
      }
    }, true);

    // Block submit buttons inside the preview iframe
    document.addEventListener('click', function (e) {
      var el = e.target; if (!el) return;
      var isSubmit = el.matches('button[type="submit"], input[type="submit"]') ||
                     (el.closest && el.closest('button[type="submit"], input[type="submit"]'));
      var form = el.closest && el.closest('#loginform, #authica-registerform, #authica-resetform, .authica-form-overlay form');
      if (isSubmit && form) { e.preventDefault(); e.stopPropagation(); }
    }, true);

    // Turnstile/recaptcha: stub visuals only in preview
    if (window.authicaTurnstile) { try { window.authicaTurnstile.enabled = false; } catch (e) {} }
    if (typeof window.turnstile !== 'undefined' && !window.turnstile.__authicaStubbed) {
      var noop = function(){};
      window.turnstile.render = function(){ return null; };
      window.turnstile.reset = noop; window.turnstile.remove = noop;
      window.turnstile.__authicaStubbed = true;
    }
    var bar = document.getElementById('authica-captcha-bar') || document.getElementById('authica-captcha-bar-below');
    if (bar) { bar.innerHTML = ''; bar.style.opacity = '0'; bar.style.pointerEvents = 'none'; }
  });

  // --- Form Position ---------------------------------
  (function (api) {
    if (!api) return;

    function centerers() {
      var list = document.querySelectorAll('.authica-centerer');
      if (list.length) return Array.prototype.slice.call(list);
      var v = document.querySelectorAll('.authica-viewport');
      return Array.prototype.slice.call(v);
    }

    function clampWidth(px) {
      px = parseInt(px, 10) || 420;
      return Math.max(200, Math.min(800, px));
    }

    function clampPct(p) {
      p = parseInt(p, 10) || 0;
      return Math.max(-100, Math.min(100, p));
    }

    function applyWidth(px) {
      px = clampWidth(px);
      centerers().forEach(function (el) {
        el.style.setProperty('--authica-form-width', px + 'px');
      });
    }

    function applyOffsetPercent(pct) {
      pct = clampPct(pct);
      var factor = (pct / 100).toFixed(4); // -1..1
      centerers().forEach(function (el) {
        el.style.setProperty('--authica-form-offset-factor', factor);
      });
    }

    function onDomReady(fn) {
      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', fn, { once: true });
      } else { fn(); }
    }

    api.bind('preview-ready', function () {
      onDomReady(function () {
        if (api('authica_form_width')) {
          applyWidth(api('authica_form_width')());
          api('authica_form_width').bind(applyWidth);
        }
        if (api('authica_form_offset_percent')) {
          applyOffsetPercent(api('authica_form_offset_percent')());
          api('authica_form_offset_percent').bind(applyOffsetPercent);
        }
      });
    });

    var mo = new MutationObserver(function (muts) {
      for (var i = 0; i < muts.length; i++) {
        for (var j = 0; j < muts[i].addedNodes.length; j++) {
          var n = muts[i].addedNodes[j];
          if (n.nodeType !== 1) continue;
          if (n.matches && n.matches('.authica-centerer, .authica-viewport')) {
            if (api('authica_form_width'))           applyWidth(api('authica_form_width')());
            if (api('authica_form_offset_percent'))  applyOffsetPercent(api('authica_form_offset_percent')());
          }
        }
      }
    });
    mo.observe(document.documentElement, { childList: true, subtree: true });

  })(window.wp && window.wp.customize);

  // --- Dynamic font loader (preview iframe) ---------------------------
  (function (api) {
    if (!api) return;

    const SYSTEM_FONTS = [
      'Arial',
      'Helvetica',
      'Georgia',
      'Times New Roman',
      'Courier New',
      'Verdana',
      'Tahoma',
      'Trebuchet MS',
      'Impact',
      'Comic Sans MS'
    ];

    const FONT_SETTINGS = [
      'authica_title_font_family',
      'authica_form_text_font',
      'authica_input_font',
      'authica_button_font_family'
    ];

    const LINK_ID = 'authica-preview-google-fonts';

    function isSystemFont(name) {
      return SYSTEM_FONTS.indexOf(name) !== -1;
    }

    function buildUrl(fonts) {
      if (!fonts.length) return '';
      const families = fonts
        .map(f => String(f).trim().replace(/\s+/g, '+'))
        .join('|');

      return 'https://fonts.googleapis.com/css?family=' + families + '&display=swap';
    }

    function ensureLink(url) {
      let link = document.getElementById(LINK_ID);

      if (!url) {
        if (link && link.parentNode) {
          link.parentNode.removeChild(link);
        }
        return;
      }

      if (!link) {
        link = document.createElement('link');
        link.id = LINK_ID;
        link.rel = 'stylesheet';
        document.head.appendChild(link);
      }

      if (link.href !== url) {
        link.href = url;
      }
    }

    function refreshPreviewGoogleFonts() {
      const selected = new Set();

      FONT_SETTINGS.forEach(id => {
        const setting = api(id);
        if (!setting) return;

        let value = String(setting() || '');
        value = value.replace(/\s*\(Google\)\s*$/, '').trim();
        if (!value) return;

        if (!isSystemFont(value)) {
          selected.add(value);
        }
      });

      const url = buildUrl(Array.from(selected));
      ensureLink(url);
    }

    api.bind('preview-ready', function () {

      refreshPreviewGoogleFonts();

      FONT_SETTINGS.forEach(id => {
        api(id, function (setting) {
          setting.bind(function () {
            refreshPreviewGoogleFonts();
          });
        });
      });
    });

  })(window.wp && window.wp.customize);



  // --- Disable Social Buttons ---------------------------
	function isAuthicaCustomizerPreview() {
		return document.body && document.body.classList.contains('authica-in-customizer');
	}

	function disableSocialLoginClicks() {
		if (!isAuthicaCustomizerPreview()) return;

		// Optional: add a class for styling (cursor, opacity, etc.)
		document.querySelectorAll('.authica-social-btn').forEach(function (a) {
			a.setAttribute('aria-disabled', 'true');
			a.setAttribute('data-authica-disabled', '1');
			a.classList.add('is-disabled');
			// Keep href so hover/tooltips still work; we cancel clicks below.
			// Also remove from tab order (optional):
			a.setAttribute('tabindex', '-1');
		});

		// Capture-phase click cancel (prevents navigation 100%)
		document.addEventListener('click', function (e) {
			var a = e.target && e.target.closest ? e.target.closest('.authica-social-btn') : null;
			if (!a) return;
			e.preventDefault();
			e.stopPropagation();
		}, true);

		// Also cancel "Enter" key activation, just in case
		document.addEventListener('keydown', function (e) {
			if (e.key !== 'Enter' && e.key !== ' ') return;
			var a = e.target && e.target.closest ? e.target.closest('.authica-social-btn') : null;
			if (!a) return;
			e.preventDefault();
			e.stopPropagation();
		}, true);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', disableSocialLoginClicks);
	} else {
		disableSocialLoginClicks();
	}
  // --- Disable Social Buttons END ---------------------------


	// --- Block logo clicks inside the Customizer preview ---------------------------
    function authicaInCustomizerPreview() {
        return (
            document.body.classList.contains('authica-in-customizer') ||
            (window.wp && wp.customize && wp.customize.preview)
        );
    }

    function isAuthicaLogoLink(el) {
        if (!el || !el.closest) return false;
        return !!el.closest(
            'a.authica-logo-link,' +
            '#authica-logo-wrapper a,' +
            '#authica-logo-wrapper-2fa a'
        );
    }

    // Use capture=true so we intercept before any other click handlers.
    document.addEventListener('click', function (e) {
        if (!authicaInCustomizerPreview()) return;

        if (isAuthicaLogoLink(e.target)) {
            e.preventDefault();
            e.stopPropagation();
        }
    }, true);

    // Optional: also block keyboard activation on the logo link
    document.addEventListener('keydown', function (e) {
        if (!authicaInCustomizerPreview()) return;
        if (e.key !== 'Enter' && e.key !== ' ') return;

        if (isAuthicaLogoLink(e.target)) {
            e.preventDefault();
            e.stopPropagation();
        }
    }, true);
	// --- Block logo clicks inside the Customizer preview END ---------------------------


})(jQuery);
