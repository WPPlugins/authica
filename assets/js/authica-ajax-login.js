// LOGIN HANDLER (login + 2FA steps)
(function () {
  function authicaAjaxUrl() {
    return (window.AuthicaLogin && AuthicaLogin.ajaxUrl)
      || (window.AuthicaRegister && AuthicaRegister.ajaxUrl)
      || (window.AuthicaLost && AuthicaLost.ajaxUrl)
      || (window.AuthicaReset && AuthicaReset.ajaxUrl)
      || '/wp-admin/admin-ajax.php';
  }

  if (typeof window.authicaIsBadNonceResponse !== 'function') {
    window.authicaIsBadNonceResponse = function (res) {
      var code = res && res.data && typeof res.data.code === 'string' ? res.data.code : '';
      var msg  = res && res.data && typeof res.data.message === 'string' ? res.data.message : '';

      return code === 'authica_bad_nonce' || msg === 'Invalid nonce.';
    };
  }

  if (typeof window.authicaApplyFreshNonces !== 'function') {
    window.authicaApplyFreshNonces = function (data) {
      if (!data) return;

      if (data.login) {
        window.AuthicaLogin = Object.assign(window.AuthicaLogin || {}, data.login);
      }
      if (data.register) {
        window.AuthicaRegister = Object.assign(window.AuthicaRegister || {}, data.register);
      }
      if (data.lost) {
        window.AuthicaLost = Object.assign(window.AuthicaLost || {}, data.lost);
      }
      if (data.reset) {
        window.AuthicaReset = Object.assign(window.AuthicaReset || {}, data.reset);
      }
    };
  }

  if (typeof window.authicaRefreshLoginNonces !== 'function') {
    window.authicaRefreshLoginNonces = function () {
      var refreshData = new FormData();
      refreshData.append('action', 'authica_refresh_login_nonces');

      return fetch(authicaAjaxUrl(), {
        method: 'POST',
        body: refreshData,
        credentials: 'same-origin'
      })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (!res || !res.success || !res.data) {
          throw new Error('Unable to refresh Authica nonces.');
        }

        window.authicaApplyFreshNonces(res.data);
        return res.data;
      });
    };
  }
})();

document.addEventListener('DOMContentLoaded', function () {
    var loginForm = document.getElementById('loginform');
    var twofaForm = document.getElementById('authica-2fa-form');

    // --- helpers ----------------------------------------------------
    function setSubmitDisabled(on) {
        var selectors = [
            '.authica-form-overlay button[type="submit"]',
            '.authica-form-overlay input[type="submit"]',
            '.authica-form-overlay .authica-login-btn',
            '.authica-register-overlay button[type="submit"]',
            '.authica-register-overlay input[type="submit"]',
            '.authica-register-overlay .authica-register-btn',
            '.authica-lostpass-overlay button[type="submit"]',
            '.authica-lostpass-overlay input[type="submit"]',
            '.authica-lostpass-overlay .authica-reset-btn'
        ].join(', ');

        document.querySelectorAll(selectors).forEach(function (btn) {
            btn.disabled = !!on;
            btn.setAttribute('aria-disabled', on ? 'true' : 'false');
            btn.classList.toggle('is-disabled', !!on);
        });
    }

    function val(sel) {
        var el = document.querySelector(sel);
        return el ? el.value.trim() : '';
    }

    function captchaEnabled() {
        return !!(window.authicaTurnstile && authicaTurnstile.enabled);
    }

    function needCaptcha() {
        return captchaEnabled() && !window.authicaCaptchaToken;
    }

    // --- Social buttons should follow captcha gating (same as login button) ---
    if (typeof window.authicaSetSocialButtonsDisabled !== 'function') {
        window.authicaSetSocialButtonsDisabled = function (disabled) {
            try {
                document.querySelectorAll('.authica-social-btn').forEach(function (a) {
                    if (!a) return;

                    // In Customizer preview we keep the buttons visually enabled, but still block interaction.
                    // (No .is-disabled class, no tabindex tampering; click is cancelled elsewhere.)
                    if (document.body && document.body.classList.contains('authica-in-customizer')) {
                        a.classList.remove('is-disabled');
                        a.removeAttribute('aria-disabled');
                        a.removeAttribute('disabled');
                        if (disabled) a.setAttribute('data-authica-disabled', '1');
                        else a.removeAttribute('data-authica-disabled');
                        return;
                    }
                    a.classList.toggle('is-disabled', !!disabled);
                    a.setAttribute('aria-disabled', disabled ? 'true' : 'false');

                    if (disabled) {
                        if (typeof a.dataset.authicaPrevTabindex === 'undefined') {
                            a.dataset.authicaPrevTabindex = a.getAttribute('tabindex') || '';
                        }
                        a.setAttribute('tabindex', '-1');
                    } else {
                        if (typeof a.dataset.authicaPrevTabindex !== 'undefined') {
                            if (a.dataset.authicaPrevTabindex === '') a.removeAttribute('tabindex');
                            else a.setAttribute('tabindex', a.dataset.authicaPrevTabindex);
                            delete a.dataset.authicaPrevTabindex;
                        } else {
                            a.removeAttribute('tabindex');
                        }
                    }
                });
            } catch (e) {}
        };

        // Prevent activation while disabled (keyboard edge cases).
        document.addEventListener(
            'click',
            function (e) {
                var a = e.target && e.target.closest ? e.target.closest('.authica-social-btn') : null;
                if (!a) return;
                if (a.classList.contains('is-disabled') || a.getAttribute('aria-disabled') === 'true' || a.getAttribute('data-authica-disabled') === '1') {
                    e.preventDefault();
                    e.stopPropagation();
                }
            },
            true
        );
    }

    // Initial sync (prevents brief window where social buttons are clickable while captcha is required).
    try {
        if (captchaEnabled()) {
            window.authicaSetSocialButtonsDisabled(!!needCaptcha());
        }
    } catch (e) {}

    // --- Social Login bail: refresh captcha on reload without disabling buttons ---
    (function authicaRefreshCaptchaAfterSocialBail(){
        try {
            var url = new URL(window.location.href);

            // Your PHP uses authica_sl_msg (token) and authica_sl_err (legacy msg).
            var socialBail = url.searchParams.has('authica_sl_msg') || url.searchParams.has('authica_sl_err');

            if (
                socialBail &&
                captchaEnabled() &&
                typeof setCaptchaBarVisible === 'function'
            ) {
                // Previous token is effectively "burned" after a reload — force fresh one.
                window.authicaCaptchaToken = '';
                setCaptchaBarVisible(true, { reset: true, disable: false }); // keep login buttons usable
            }
        } catch (e) {}
    })();

    // --- Social Login: prevent navigation when provider is NOT configured ---
    (function authicaBindSocialButtons() {
        function bind() {
            document.querySelectorAll('.authica-social-btn').forEach(function (a) {
                if (a.dataset.authicaBound === '1') return;
                a.dataset.authicaBound = '1';

                a.addEventListener('click', function (e) {
                    // Requires step #2 (data-authica-configured on the <a>)
                    var configured = a.getAttribute('data-authica-configured');
                    if (configured === '1') return;

                    // stop page navigation / reload
                    e.preventDefault();
                    e.stopPropagation();

                    // show message only
                    var provider = a.getAttribute('data-authica-provider') || '';
                    var pretty   = provider ? (provider.charAt(0).toUpperCase() + provider.slice(1)) : 'This provider';

                    var msg =
                        (window.AuthicaMessages && AuthicaMessages.error_social_not_configured) ||
                        (pretty + ' is not configured yet. Please contact the site admin.');

                    if (typeof authicaShowMessage === 'function') {
                        authicaShowMessage(msg, { error: true });
                    }

                    // do NOT touch captcha token here
                    if (typeof setSubmitDisabled === 'function') {
                        setSubmitDisabled(false);
                    }

                    return false;
                }, { passive: false });
            });
        }

        // bind now + rebind after any dynamic UI changes (safe)
        bind();
        document.addEventListener('authica:cards:changed', bind);
    })();

    function attachLoginHandler(form) {
        if (!form) return;

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            authicaShowMessage(''); // clear previous

            var isTwofaForm = (form.id === 'authica-2fa-form');

            // 2FA FRONT-END CHECK:
            // If the 6-digit field is empty, do NOT submit, do NOT touch captcha;
            // just show a message and focus the field.
            if (isTwofaForm) {
                var codeInput = document.getElementById('authica_2fa_code');
                var codeVal   = codeInput ? codeInput.value.replace(/\s+/g, '') : '';

                if (!codeVal) {
                    var msgEmpty2fa =
                        (window.AuthicaMessages && AuthicaMessages.error_2fa_missing) ||
                        'Please enter the 6-digit code from your authenticator app.';

                    authicaShowMessage(msgEmpty2fa, { error: true });

                    if (codeInput) {
                        setTimeout(function () { codeInput.focus(); }, 10);
                    }

                    return; // <-- important: no AJAX, no Turnstile, no disable
                }
            }

            // Cheap checks FIRST: username + password come from the login form
            var username = val('#user_login') || val('[name="log"]') || val('[name="username"]');
            var password = val('#user_pass')  || val('[name="pwd"]') || val('[name="password"]');

            if (!username) {
                // This should never happen on the 2FA step; if it does, treat as a login error.
                if (!isTwofaForm) {
                    authicaShowMessage(
                        (window.AuthicaMessages && AuthicaMessages.error_empty_username) || 'Empty Username',
                        { error: true }
                    );
                }
                return;
            }
            if (!password) {
                if (!isTwofaForm) {
                    authicaShowMessage(
                        (window.AuthicaMessages && AuthicaMessages.error_empty_password) || 'Empty Password',
                        { error: true }
                    );
                }
                return;
            }

            // If captcha is required but we don't have a token yet:
            // Only enforce this on the FIRST (username/password) step.
            if (!isTwofaForm && needCaptcha()) {
                if (typeof setCaptchaBarVisible === 'function') {
                    setCaptchaBarVisible(true, { reset: true, disable: false }); // keep buttons enabled
                }
                authicaShowMessage(
                    (window.AuthicaMessages && AuthicaMessages.error_captcha_required) || 'Please complete the captcha challenge.',
                    { error: true }
                );
                return;
            }

            // === We have data -> NOW disable and submit ===
            setSubmitDisabled(true);

            var formData = new FormData(form);

            // On 2FA step, also include credentials + rememberme from the original login form
            if (isTwofaForm && loginForm) {
                var loginData = new FormData(loginForm);
                ['log', 'pwd', 'rememberme'].forEach(function (field) {
                    if (!formData.has(field) && loginData.has(field)) {
                        formData.append(field, loginData.get(field));
                    }
                });
            }

            formData.append('action', AuthicaLogin.action);
            formData.append('nonce',  AuthicaLogin.nonce);

            // Only send Turnstile token on the *first* step (username/password).
            if (!isTwofaForm && captchaEnabled()) {
                formData.append('turnstile_token', window.authicaCaptchaToken || '');
            }

            fetch(AuthicaLogin.ajaxUrl, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin'
            })
                .then(function (r) { return r.text(); })
                .then(function (txt) {
                    var res;

                    try {
                        // Try to recover JSON even if something is printed before/after it.
                        var start = txt.indexOf('{');
                        var end   = txt.lastIndexOf('}');

                        if (start === -1 || end === -1 || end <= start) {
                            throw new Error('Non-JSON response');
                        }

                        var jsonString = txt.slice(start, end + 1);
                        res = JSON.parse(jsonString);
                    } catch (e) {
                        console.error('Authica AJAX parse error:', e, txt);
                        throw e; // will be handled in .catch()
                    }

                    // >>> NEW: Stealth 404 handling <<<
                    if (res && res.data && res.data.stealth_404) {
                        // IP is in Stealth 404 mode – reload so PHP can serve the 404 page.
                        window.location.reload();
                        return;
                    }
                    // <<< END NEW PART <<<

                    // Successful login with redirect.
                    if (res && res.success && res.data) {
                        var to = res.data.redirect || res.data.redirect_url || '';
                        if (to) {
                            window.location.assign(to);
                            return;
                        }
                    }

                    // If we got here, treat as a login error.
                    var code = (res && res.data && typeof res.data.code === 'string')
                        ? res.data.code
                        : '';

                    var msg;
                    if (res && res.data && typeof res.data.message === 'string') {
                        msg = res.data.message;
                    } else if (code === 'authica_2fa_code_invalid') {
                        msg = (window.AuthicaMessages && AuthicaMessages.error_2fa_invalid)
                            || 'The 2FA code you entered is not valid or has expired.';
                    } else if (code === 'authica_2fa_code_missing') {
                        msg = (window.AuthicaMessages && AuthicaMessages.error_2fa_missing)
                            || 'Please enter the 6-digit code from your authenticator app.';
                    } else {
                        msg = (window.AuthicaMessages && AuthicaMessages.error_incorrect_password)
                            || 'Incorrect password';
                    }

                    // Detect IP restriction so we don’t “burn” captcha
                    var isIpRestricted =
                        code === 'authica_ip_restricted' ||
                        code === 'authica_ip_blocked' ||
                        code === 'authica_user_ip_restricted' ||
                        (typeof msg === 'string' &&
                         msg.indexOf('Your IP address has been restricted') !== -1);

                    // ---- 2FA STEP HANDLING ------------------------------------
                    // Case 1: coming from LOGIN form, server tells us "2FA required" (no code yet).
                    // We just slide to the 2FA card, NO shake.
                    if (!isTwofaForm && code === 'authica_2fa_code_missing') {
                        if (typeof window.showAuthicaCard === 'function') {
                            window.showAuthicaCard('2fa');
                        }
                        if (msg) {
                            authicaShowMessage(msg, { error: true });
                        }
                        setSubmitDisabled(false);

                        var codeInput = document.getElementById('authica_2fa_code');
                        if (codeInput) {
                            setTimeout(function () { codeInput.focus(); }, 10);
                        }
                        return; // important: no shake for first 2FA step
                    }

                    // Case 2: we are already on the 2FA form and something is wrong:
                    // - invalid code, or
                    // - empty code submitted from the 2FA form.
                    // In both cases we ensure the 2FA card is visible,
                    // but we let it fall through to the normal error block (with shake).
                    if (
                        code === 'authica_2fa_code_invalid' ||
                        (isTwofaForm && code === 'authica_2fa_code_missing')
                    ) {
                        if (typeof window.showAuthicaCard === 'function') {
                            window.showAuthicaCard('2fa');
                        }
                        // no return here -> we want the shake below
                    }

                    // ---- Normal errors (bad password, bad 2FA code, IP restricted, etc.) -------
                    form.classList.remove('authica-working');
                    // Small shake animation on error
                    form.classList.remove('authica-shake'); void form.offsetWidth; form.classList.add('authica-shake');
                    setTimeout(function () { form.classList.remove('authica-shake'); }, 500);

                    if (msg) authicaShowMessage(msg, { error: true });

                    if (captchaEnabled()) {
                        if (typeof setCaptchaBarVisible === 'function') {
                            if (isIpRestricted) {
                                // IP is blocked: do NOT burn captcha and hide the bar
                                // (user can’t proceed anyway).
                                setCaptchaBarVisible(false, { reset: false, disable: true });
                            } else {
                                // Normal errors: reset captcha and show the bar as before.
                                setCaptchaBarVisible(true, { reset: true, disable: true });
                            }
                        }
                    } else {
                        setSubmitDisabled(false);
                    }
                })
                .catch(function (err) {
                    console.error('Authica AJAX error:', err);

                    // If this came from the 2FA form, show a 2FA-specific message
                    // instead of the generic "Something went wrong".
                    var isTwofaFormCatch = (form && form.id === 'authica-2fa-form');
                    var msgCatch;

                    if (isTwofaFormCatch) {
                        msgCatch = (window.AuthicaMessages && (
                                    AuthicaMessages.error_2fa_invalid ||
                                    AuthicaMessages.error_generic_twofa
                                )) || 'The 2FA code you entered is not valid or has expired.';
                    } else {
                        msgCatch = (window.AuthicaMessages && AuthicaMessages.error_generic)
                                || 'Something went wrong. Please try again.';
                    }

                    authicaShowMessage(msgCatch, { error: true });

                    if (captchaEnabled()) {
                        if (typeof setCaptchaBarVisible === 'function') {
                            setCaptchaBarVisible(true, { reset: true, disable: true });
                        }
                    } else {
                        setSubmitDisabled(false);
                    }
                });

        });
    }

    // --- URL message bootstrap (Social Login callback, etc.) ----------
    function authicaConsumeUrlParam(name) {
        try {
            var url = new URL(window.location.href);
            var val = url.searchParams.get(name);
            if (!val) return '';

            // Remove it so refresh doesn't re-show the same message
            url.searchParams.delete(name);
            window.history.replaceState({}, document.title, url.toString());

            return String(val);
        } catch (e) {
            return '';
        }
    }

    function authicaBootMessageFromUrl() {
        // Social login error (example param name)
        var msg = authicaConsumeUrlParam('authica_sl_err');
        if (!msg) return;

        // Make sure we are on login card (not 2FA/register/lost)
        if (typeof window.showAuthicaCard === 'function') {
            window.showAuthicaCard('login');
        }

        // Use the SAME renderer as AJAX messages
        authicaShowMessage(msg, { error: true });
    }

    // Run once on load
    authicaBootMessageFromUrl();

    attachLoginHandler(loginForm);
    attachLoginHandler(twofaForm);
});

                                                                               
// REGISTRATION HANDLER
document.addEventListener('DOMContentLoaded', function () {
  var form = document.getElementById('registerform');
  if (!form) return;

  // === helpers ===
  function setSubmitDisabled(f, on) {
    var selectors = [
      '.authica-form-overlay button[type="submit"]',
      '.authica-form-overlay input[type="submit"]',
      '.authica-form-overlay .authica-login-btn',
      '.authica-register-overlay button[type="submit"]',
      '.authica-register-overlay input[type="submit"]',
      '.authica-register-overlay .authica-register-btn',
      '.authica-lostpass-overlay button[type="submit"]',
      '.authica-lostpass-overlay input[type="submit"]',
      '.authica-lostpass-overlay .authica-reset-btn'
    ].join(', ');

    document.querySelectorAll(selectors).forEach(function (btn) {
      btn.disabled = !!on;
      btn.setAttribute('aria-disabled', on ? 'true' : 'false');
      btn.classList.toggle('is-disabled', !!on);
    });
  }
  function captchaEnabled() {
    return !!(window.authicaTurnstile && authicaTurnstile.enabled);
  }
  function needCaptcha() {
    return captchaEnabled() && !window.authicaCaptchaToken;
  }
  function val(sel) {
    var el = form.querySelector(sel);
    return el ? el.value.trim() : '';
  }
  function isEmailLike(s) {
    var emailInput = form.querySelector('#reg_email, [name="reg_email"], [name="user_email"], [name="email"]');
    if (emailInput && typeof emailInput.checkValidity === 'function') return emailInput.checkValidity();
    return /.+@.+\..+/.test(s);
  }

  function authicaRegisterAjaxUrl() {
    return (window.AuthicaRegister && AuthicaRegister.ajaxUrl) || '/wp-admin/admin-ajax.php';
  }

  function authicaIsBadNonceResponse(res) {
    var code = res && res.data && typeof res.data.code === 'string' ? res.data.code : '';
    var msg  = res && res.data && typeof res.data.message === 'string' ? res.data.message : '';

    return code === 'authica_bad_nonce' || msg === 'Invalid nonce.';
  }

  function authicaApplyFreshNonces(data) {
    if (!data) return;

    if (data.login) {
      window.AuthicaLogin = Object.assign(window.AuthicaLogin || {}, data.login);
    }
    if (data.register) {
      window.AuthicaRegister = Object.assign(window.AuthicaRegister || {}, data.register);
    }
    if (data.lost) {
      window.AuthicaLost = Object.assign(window.AuthicaLost || {}, data.lost);
    }
    if (data.reset) {
      window.AuthicaReset = Object.assign(window.AuthicaReset || {}, data.reset);
    }
  }

  function authicaRefreshLoginNonces() {
    var refreshData = new FormData();
    refreshData.append('action', 'authica_refresh_login_nonces');

    return fetch(authicaRegisterAjaxUrl(), {
      method: 'POST',
      body: refreshData,
      credentials: 'same-origin'
    })
    .then(function (r) { return r.json(); })
    .then(function (res) {
      if (!res || !res.success || !res.data) {
        throw new Error('Unable to refresh Authica nonces.');
      }

      authicaApplyFreshNonces(res.data);
      return res.data;
    });
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    authicaShowMessage(''); // Clear previous

    // Cheap checks (do NOT disable here)
    var username = val('#reg_username') || val('[name="reg_username"]') || val('[name="user_login"]') || val('[name="username"]');
    var email    = val('#reg_email')    || val('[name="reg_email"]')    || val('[name="user_email"]') || val('[name="email"]');
    var password = val('#reg_password') || val('[name="reg_password"]') || val('[name="user_pass"]')  || val('[name="password"]');

    if (!username) { authicaShowMessage((window.AuthicaMessages && AuthicaMessages.error_empty_username) || 'Empty Username', { error: true }); return; }
    if (!email)    { authicaShowMessage((window.AuthicaMessages && AuthicaMessages.error_empty_email)    || 'Empty Email',    { error: true }); return; }
    if (!isEmailLike(email)) {
      authicaShowMessage((window.AuthicaMessages && AuthicaMessages.error_invalid_email) || 'Invalid Email', { error: true });
      return;
    }
    if (!password) {
      authicaShowMessage((window.AuthicaMessages && AuthicaMessages.error_empty_password) || 'Empty Password', { error: true });
      return;
    }

    // Need captcha but no token yet → show widget, keep button enabled
    if (needCaptcha()) {
      if (typeof setCaptchaBarVisible === 'function') {
        setCaptchaBarVisible(true, { reset: true, disable: false }); // keep enabled while user solves
      }
      authicaShowMessage(
        (window.AuthicaMessages && AuthicaMessages.error_captcha_required) || 'Please complete the captcha challenge.',
        { error: true }
      );
      return;
    }

    // We have a token (or captcha OFF) → NOW disable and submit
    setSubmitDisabled(form, true);

    var fd = new FormData(form);
    fd.append('action', (window.AuthicaRegister && AuthicaRegister.action) || 'authica_register');
    if (window.AuthicaRegister && AuthicaRegister.nonce) fd.append('nonce', AuthicaRegister.nonce);
    if (captchaEnabled()) fd.append('turnstile_token', window.authicaCaptchaToken || '');

    function sendRegisterRequest(retryNonce) {
      return fetch(authicaRegisterAjaxUrl(), {
        method: 'POST',
        body: fd,
        credentials: 'same-origin'
      })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (authicaIsBadNonceResponse(res) && !retryNonce) {
          return authicaRefreshLoginNonces().then(function () {
            if (window.AuthicaRegister && AuthicaRegister.nonce) {
              fd.set('nonce', AuthicaRegister.nonce);
            }

            return sendRegisterRequest(true);
          });
        }

        if (res && res.success) {
          // Success → swap to login, show success
          if (typeof showAuthicaCard === 'function') showAuthicaCard('login');
          var okMsg =
            (res.data && res.data.message) ||
            (window.AuthicaMessages && AuthicaMessages.success_registration) ||
            'Registration successful!';
          authicaShowMessage(okMsg, { error: false });
          form.reset();

          // Stage a fresh token for the next action; keep disabled until callback
          if (typeof setCaptchaBarVisible === 'function') setCaptchaBarVisible(true, { reset: true, disable: true });
          else if (!captchaEnabled()) setSubmitDisabled(form, false);

          // If captcha is OFF, re-enable now
          if (!captchaEnabled()) setSubmitDisabled(form, false);
          return;
        }

        // Error (shake + message)
        form.classList.remove('authica-shake'); void form.offsetWidth; form.classList.add('authica-shake');
        setTimeout(function () { form.classList.remove('authica-shake'); }, 500);

        var msg = (res && res.data && typeof res.data.message === 'string')
          ? res.data.message
          : (window.AuthicaMessages && AuthicaMessages.error_username_exists) || 'Username already exists';
        if (msg) authicaShowMessage(msg, { error: true });

        if (captchaEnabled()) {
          // Token was used → demand a fresh one and keep disabled
          if (typeof setCaptchaBarVisible === 'function') setCaptchaBarVisible(true, { reset: true, disable: true });
        } else {
          setSubmitDisabled(form, false); // captcha OFF → retry immediately
        }
      })
      .catch(function () {
        authicaShowMessage(
          (window.AuthicaMessages && AuthicaMessages.error_generic) || 'Something went wrong. Please try again.',
          { error: true }
        );
        if (captchaEnabled()) {
          if (typeof setCaptchaBarVisible === 'function') setCaptchaBarVisible(true, { reset: true, disable: true });
        } else {
          setSubmitDisabled(form, false);
        }
      });
    }

    sendRegisterRequest(false);
  });
});


// LOST PASSWORD HANDLER
document.addEventListener('DOMContentLoaded', function () {
  var form = document.getElementById('lostpasswordform');
  if (!form) return;

  // === helpers (same as login/registration) ===
  function setSubmitDisabled(f, on) {
    var selectors = [
      '.authica-form-overlay button[type="submit"]',
      '.authica-form-overlay input[type="submit"]',
      '.authica-form-overlay .authica-login-btn',
      '.authica-register-overlay button[type="submit"]',
      '.authica-register-overlay input[type="submit"]',
      '.authica-register-overlay .authica-register-btn',
      '.authica-lostpass-overlay button[type="submit"]',
      '.authica-lostpass-overlay input[type="submit"]',
      '.authica-lostpass-overlay .authica-reset-btn'
    ].join(', ');

    document.querySelectorAll(selectors).forEach(function (btn) {
      btn.disabled = !!on;
      btn.setAttribute('aria-disabled', on ? 'true' : 'false');
      btn.classList.toggle('is-disabled', !!on);
    });
  }
  function captchaEnabled() {
    return !!(window.authicaTurnstile && authicaTurnstile.enabled);
  }
  function needCaptcha() {
    return captchaEnabled() && !window.authicaCaptchaToken;
  }
  function val(sel) {
    var el = form.querySelector(sel);
    return el ? el.value.trim() : '';
  }
  function isEmailLike(s) {
    var emailInput = form.querySelector('#user_login, #lost_email, [name="email"], [name="user_login"]');
    if (emailInput && typeof emailInput.checkValidity === 'function' && emailInput.type === 'email') {
      return emailInput.checkValidity();
    }
    return /.+@.+\..+/.test(s);
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    authicaShowMessage(''); // Clear previous

    // Cheap checks (do NOT disable on these)
    var email = val('#user_login') || val('#lost_email') || val('[name="email"]') || val('[name="user_login"]');
    if (!email) {
      authicaShowMessage((window.AuthicaMessages && AuthicaMessages.error_empty_email) || 'Empty Email', { error: true });
      return;
    }
    if (!isEmailLike(email)) {
      authicaShowMessage((window.AuthicaMessages && AuthicaMessages.error_invalid_email) || 'Invalid Email', { error: true });
      return;
    }

    // Need captcha but no token yet → show widget, keep button enabled
    if (needCaptcha()) {
      if (typeof setCaptchaBarVisible === 'function') {
        // assumes your helper supports { disable:false } to avoid disabling at show time
        setCaptchaBarVisible(true, { reset: true, disable: false });
      }
      authicaShowMessage(
        (window.AuthicaMessages && AuthicaMessages.error_captcha_required) || 'Please complete the captcha challenge.',
        { error: true }
      );
      return;
    }

    // We have a token (or captcha OFF) → NOW disable and submit
    setSubmitDisabled(form, true);

    var fd = new FormData(form);
    fd.append('action', (window.AuthicaLost && AuthicaLost.action) || 'authica_lostpass');
    if (window.AuthicaLost && AuthicaLost.nonce) fd.append('nonce', AuthicaLost.nonce);
    if (captchaEnabled()) fd.append('turnstile_token', window.authicaCaptchaToken || '');

    function sendLostPasswordRequest(retryNonce) {
      return fetch((window.AuthicaLost && AuthicaLost.ajaxUrl) || '/wp-admin/admin-ajax.php', {
      method: 'POST',
      body: fd,
      credentials: 'same-origin'
    })
    .then(function (r) { return r.json(); })
    .then(function (res) {
      if (window.authicaIsBadNonceResponse(res) && !retryNonce && typeof window.authicaRefreshLoginNonces === 'function') {
        return window.authicaRefreshLoginNonces().then(function () {
          if (window.AuthicaLost && AuthicaLost.nonce) {
            fd.set('nonce', AuthicaLost.nonce);
          }

          return sendLostPasswordRequest(true);
        });
      }

      if (res && res.success) {
        // Success → switch to login, show success, reset form
        if (res.data && res.data.message) authicaShowMessage(res.data.message, { error: false });
        if (typeof showAuthicaCard === 'function') showAuthicaCard('login');
        form.reset();

        // Stage a fresh token for the next action
        if (typeof setCaptchaBarVisible === 'function') {
          setCaptchaBarVisible(true, { reset: true, disable: true }); // keep disabled until callback
        } else if (!captchaEnabled()) {
          setSubmitDisabled(form, false);
        }
        if (!captchaEnabled()) setSubmitDisabled(form, false); // captcha OFF → re-enable now
        return;
      }

      // Error (shake + message)
      form.classList.remove('authica-shake'); void form.offsetWidth; form.classList.add('authica-shake');
      setTimeout(function () { form.classList.remove('authica-shake'); }, 500);

      var msg = (res && res.data && typeof res.data.message === 'string')
        ? res.data.message
        : (window.AuthicaMessages && AuthicaMessages.error_email_not_found) || 'No user found with this email.';
      if (msg) authicaShowMessage(msg, { error: true });

      if (captchaEnabled()) {
        // Token was used → demand a fresh one and keep disabled
        if (typeof setCaptchaBarVisible === 'function') setCaptchaBarVisible(true, { reset: true, disable: true });
      } else {
        setSubmitDisabled(form, false); // captcha OFF → retry immediately
      }
    })
    .catch(function () {
      authicaShowMessage(
        (window.AuthicaMessages && AuthicaMessages.error_forgot_password) || 'Something went wrong. Please try again.',
        { error: true }
      );
      if (captchaEnabled()) {
        if (typeof setCaptchaBarVisible === 'function') setCaptchaBarVisible(true, { reset: true, disable: true });
      } else {
        setSubmitDisabled(form, false);
      }
    });
    }

    sendLostPasswordRequest(false);
  });
});


// RESET PASSWORD HANDLER
document.addEventListener('DOMContentLoaded', function () {
  var resetForm = document.getElementById('authica-resetform');
  if (!resetForm) return;

  // === helpers (same pattern as login/register/lost) ===
  function setSubmitDisabled(f, on) {
    var selectors = [
      '.authica-form-overlay button[type="submit"]',
      '.authica-form-overlay input[type="submit"]',
      '.authica-form-overlay .authica-login-btn',
      '.authica-register-overlay button[type="submit"]',
      '.authica-register-overlay input[type="submit"]',
      '.authica-register-overlay .authica-register-btn',
      '.authica-lostpass-overlay button[type="submit"]',
      '.authica-lostpass-overlay input[type="submit"]',
      '.authica-lostpass-overlay .authica-reset-btn'
    ].join(', ');

    document.querySelectorAll(selectors).forEach(function (btn) {
      btn.disabled = !!on;
      btn.setAttribute('aria-disabled', on ? 'true' : 'false');
      btn.classList.toggle('is-disabled', !!on);
    });
  }
  function captchaEnabled() {
    return !!(window.authicaTurnstile && authicaTurnstile.enabled);
  }
  function needCaptcha() {
    return captchaEnabled() && !window.authicaCaptchaToken;
  }

  function appendResetParams(fd) {
    var loginInput = resetForm.querySelector('[name="login"]');
    var keyInput   = resetForm.querySelector('[name="key"]');
    if (loginInput && !fd.get('login') && loginInput.value) fd.append('login', loginInput.value);
    if (keyInput   && !fd.get('key')   && keyInput.value)   fd.append('key',   keyInput.value);
    try {
      var u = new URL(location.href);
      if (!fd.get('login') && u.searchParams.get('login')) fd.append('login', u.searchParams.get('login'));
      if (!fd.get('key')   && u.searchParams.get('key'))   fd.append('key',   u.searchParams.get('key'));
    } catch (e) {}
  }

  function disableResetForm(msg) {
    if (msg) authicaShowMessage(msg, { error: true });
    resetForm.querySelectorAll('input, button, select, textarea').forEach(function (el) { el.disabled = true; });
    if (typeof showAuthicaCard === 'function') showAuthicaCard('login');
    if (typeof setCaptchaBarVisible === 'function') setCaptchaBarVisible(true, { reset: true, disable: true });
    if (typeof window.authicaEnsureLoginCaptchaFresh === 'function') {
      setTimeout(function(){ window.authicaEnsureLoginCaptchaFresh(true); }, 100);
    }
  }

  resetForm.addEventListener('submit', function (e) {
    e.preventDefault();
    authicaShowMessage(''); // clear previous

    var pass1 = document.getElementById('pass1');
    var pass2 = document.getElementById('pass2');

    // Cheap checks FIRST (do NOT disable on these)
    if (!pass1?.value || !pass2?.value) {
      authicaShowMessage(
        (window.AuthicaMessages && AuthicaMessages.error_empty_password) || 'Password required',
        { error: true }
      );
      return;
    }
    if (pass1.value !== pass2.value) {
      authicaShowMessage(
        (window.AuthicaMessages && AuthicaMessages.error_passwords_dont_match) || 'Passwords do not match',
        { error: true }
      );
      return;
    }

    // Need captcha but no token yet → show widget, keep button enabled
    if (needCaptcha()) {
      if (typeof setCaptchaBarVisible === 'function') {
        // keep enabled while user solves
        setCaptchaBarVisible(true, { reset: true, disable: false });
      }
      authicaShowMessage(
        (window.AuthicaMessages && AuthicaMessages.error_captcha_required) || 'Please complete the captcha challenge.',
        { error: true }
      );
      return; // wait for Turnstile callback
    }

    // We have a token (or captcha OFF) → NOW disable and submit
    setSubmitDisabled(resetForm, true);

    var fd = new FormData(resetForm);
    fd.append('action', (window.AuthicaReset && AuthicaReset.action) || 'authica_reset_password_ajax');
    if (window.AuthicaReset && AuthicaReset.nonce) fd.append('nonce', AuthicaReset.nonce);

    appendResetParams(fd);

    if (captchaEnabled()) {
      fd.append('turnstile_token', window.authicaCaptchaToken || '');
    }

    function sendResetPasswordRequest(retryNonce) {
      return fetch((window.AuthicaReset && AuthicaReset.ajaxUrl) || '/wp-admin/admin-ajax.php', {
      method: 'POST',
      body: fd,
      credentials: 'same-origin'
    })
    .then(function (r) { return r.json(); })
    .then(function (res) {
      if (window.authicaIsBadNonceResponse(res) && !retryNonce && typeof window.authicaRefreshLoginNonces === 'function') {
        return window.authicaRefreshLoginNonces().then(function () {
          if (window.AuthicaReset && AuthicaReset.nonce) {
            fd.set('nonce', AuthicaReset.nonce);
          }

          return sendResetPasswordRequest(true);
        });
      }

      if (res && res.success) {
        // Success → message + switch to login
        var okMsg =
          (res.data && res.data.message) ||
          (window.AuthicaMessages && AuthicaMessages.success_reset_password) ||
          'Your password has been reset successfully!';
        authicaShowMessage(okMsg);

        if (typeof showAuthicaCard === 'function') showAuthicaCard('login');

        // Stage a fresh token for the next action.
        if (captchaEnabled()) {
          if (typeof setCaptchaBarVisible === 'function') setCaptchaBarVisible(true, { reset: true, disable: true });
        } else {
          setSubmitDisabled(resetForm, false); // captcha OFF → re-enable now
        }
        return;
      }

      // Error path
      var code = res && res.data && res.data.code ? String(res.data.code) : '';
      var msg  = (res && res.data && (res.data.message || res.data))
              || (window.AuthicaMessages && AuthicaMessages.error_invalid_reset_key)
              || 'Invalid or expired reset link.';

      if (code === 'invalid_key' || code === 'expired_key') {
        disableResetForm(msg);
        return;
      }

      authicaShowMessage(msg, { error: true });

      // Captcha ON → demand fresh token (keep disabled); OFF → re-enable to retry
      if (captchaEnabled()) {
        if (typeof setCaptchaBarVisible === 'function') setCaptchaBarVisible(true, { reset: true, disable: true });
      } else {
        setSubmitDisabled(resetForm, false);
      }
    })
    .catch(function () {
      authicaShowMessage(
        (window.AuthicaMessages && AuthicaMessages.error_forgot_password) || 'Something went wrong. Please try again.',
        { error: true }
      );

      if (captchaEnabled()) {
        if (typeof setCaptchaBarVisible === 'function') setCaptchaBarVisible(true, { reset: true, disable: true });
      } else {
        setSubmitDisabled(resetForm, false);
      }
    });
    }

    sendResetPasswordRequest(false);

    return false;
  });
});
