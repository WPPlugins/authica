(function () {
  'use strict';

  const cfg = window.AuthicaPasskeys || null;
  if (!cfg) return;

  function b64urlToBytes(input) {
    const base64 = String(input).replace(/-/g, '+').replace(/_/g, '/');
    const pad = base64.length % 4 ? '='.repeat(4 - (base64.length % 4)) : '';
    const str = atob(base64 + pad);
    const bytes = new Uint8Array(str.length);
    for (let i = 0; i < str.length; i++) bytes[i] = str.charCodeAt(i);
    return bytes;
  }

  function bytesToB64url(bytes) {
    let binary = '';
    const arr = bytes instanceof Uint8Array ? bytes : new Uint8Array(bytes);
    for (let i = 0; i < arr.byteLength; i++) binary += String.fromCharCode(arr[i]);
    return btoa(binary).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/g, '');
  }

  function showLoginMessage(message, isError) {
    if (typeof window.authicaShowMessage === 'function') {
      window.authicaShowMessage(message || '', { error: !!isError });
    } else if (message) {
      window.alert(message);
    }
  }

  function stripSpecReference(message) {
    const text = String(message || '').replace(/\s+See:\s*https?:\/\/\S+$/i, '').trim();
    return text;
  }

  function normalizePasskeyError(err, fallbackMessage, context) {
    const fallback = fallbackMessage || 'Passkey request failed.';
    if (!err) {
      return fallback;
    }

    const name = typeof err.name === 'string' ? err.name : '';
    const rawMessage = typeof err.message === 'string' ? err.message : '';
    const message = stripSpecReference(rawMessage);

    if (name === 'NotAllowedError' || name === 'AbortError') {
      if (context === 'login') {
        return (cfg.messages && cfg.messages.loginCanceled) || 'Passkey sign-in was canceled.';
      }
      if (context === 'register') {
        return (cfg.messages && cfg.messages.registerCanceled) || 'Passkey setup was canceled.';
      }
      return (cfg.messages && cfg.messages.requestCanceled) || 'Passkey request was canceled.';
    }

    if (message) {
      return message;
    }

    return fallback;
  }

  function reloadCaptchaAfterFailure() {
    if (typeof window.isAuthicaCaptchaReady !== 'function' || !window.isAuthicaCaptchaReady()) {
      return;
    }
    if (typeof window.setCaptchaBarVisible === 'function') {
      window.setCaptchaBarVisible(true, { reset: true });
      return;
    }
    window.authicaCaptchaToken = null;
    if (typeof window.turnstile !== 'undefined' && window.turnstileWidgetId) {
      try { window.turnstile.reset(window.turnstileWidgetId); } catch (e) {}
    }
  }

  function setBusy(button, busy) {
    if (!button) return;
    button.disabled = !!busy;
    button.classList.toggle('is-disabled', !!busy);
    button.setAttribute('aria-disabled', busy ? 'true' : 'false');
  }

  async function postForm(action, data) {
    const formData = new FormData();
    formData.append('action', action);
    formData.append('nonce', cfg.nonce || '');
    Object.keys(data || {}).forEach(function (key) {
      const val = data[key];
      if (Array.isArray(val)) {
        val.forEach(function (item) { formData.append(key + '[]', item); });
      } else if (typeof val !== 'undefined' && val !== null) {
        formData.append(key, val);
      }
    });

    const res = await fetch(cfg.ajaxUrl, {
      method: 'POST',
      body: formData,
      credentials: 'same-origin'
    });
    const json = await res.json().catch(function () { return null; });
    if (!json || !json.success) {
      const msg = json && json.data && json.data.message ? json.data.message : (cfg.messages && cfg.messages.loginFailed) || 'Passkey request failed.';
      throw new Error(msg);
    }
    return json.data || {};
  }

  function credentialToPayload(credential, mode) {
    if (!credential || !credential.response) throw new Error('Missing passkey credential response.');

    const payload = {
      credential_id: credential.id,
      client_data_json: bytesToB64url(credential.response.clientDataJSON)
    };

    if (mode === 'create') {
      payload.attestation_object = bytesToB64url(credential.response.attestationObject);
      if (typeof credential.response.getTransports === 'function') {
        try {
          payload.transports = credential.response.getTransports() || [];
        } catch (e) {
          payload.transports = [];
        }
      }
    } else {
      payload.authenticator_data = bytesToB64url(credential.response.authenticatorData);
      payload.signature = bytesToB64url(credential.response.signature);
      if (credential.response.userHandle) {
        payload.user_handle = bytesToB64url(credential.response.userHandle);
      }
    }

    return payload;
  }

  async function beginPasskeyLogin(button) {
    if (!window.PublicKeyCredential || !navigator.credentials || !navigator.credentials.get) {
      throw new Error((cfg.messages && cfg.messages.unsupported) || 'Passkeys are not supported in this browser.');
    }

    if (document.body && document.body.classList.contains('authica-in-customizer')) {
      throw new Error((cfg.messages && cfg.messages.customizerDisabled) || 'Passkeys are disabled in the Customizer preview.');
    }

    if (typeof window.isAuthicaCaptchaReady === 'function' && window.isAuthicaCaptchaReady() && !window.authicaCaptchaToken) {
      throw new Error((cfg.messages && cfg.messages.captchaRequired) || 'Please complete the captcha challenge.');
    }

    const loginInput = document.getElementById('user_login') || document.querySelector('[name="log"]');
    const redirectInput = document.querySelector('#loginform [name="redirect_to"]');
    const loginValue = loginInput ? String(loginInput.value || '').trim() : '';

    showLoginMessage((cfg.messages && cfg.messages.loginStart) || 'Starting passkey sign-in…', false);

    const start = await postForm('authica_passkey_auth_start', {
      login: loginValue,
      turnstile_token: window.authicaCaptchaToken || ''
    });
    const publicKey = {
      challenge: b64urlToBytes(start.challenge),
      rpId: start.rpId || cfg.rpId || undefined,
      userVerification: 'preferred',
      timeout: start.timeout || 60000
    };

    if (Array.isArray(start.allow) && start.allow.length) {
      publicKey.allowCredentials = start.allow.map(function (item) {
        return {
          id: b64urlToBytes(item.id),
          type: 'public-key'
        };
      });
    }

    const credential = await navigator.credentials.get({ publicKey: publicKey });
    if (!credential) {
      throw new Error((cfg.messages && cfg.messages.noPasskey) || 'No passkey was selected.');
    }

    const payload = credentialToPayload(credential, 'get');
    payload.state = start.state;
    payload.redirect_to = redirectInput ? String(redirectInput.value || '') : '';

    const finish = await postForm('authica_passkey_auth_finish', payload);
    if (finish.redirect) {
      window.location.assign(finish.redirect);
      return;
    }
    window.location.reload();
  }

  function bindLoginButton() {
    const btn = document.querySelector('.authica-passkey-login-btn');
    if (!btn) return;

    const isCustomizer = !!(document.body && document.body.classList.contains('authica-in-customizer'));
    const needsCaptcha = (typeof window.isAuthicaCaptchaReady === 'function' && window.isAuthicaCaptchaReady() && !window.authicaCaptchaToken);

    if (!window.PublicKeyCredential || !navigator.credentials || !navigator.credentials.get) {
      btn.disabled = true;
      btn.classList.add('is-disabled');
      btn.setAttribute('aria-disabled', 'true');
      return;
    }

    if (typeof window.authicaSetPasskeyLoginDisabled === 'function') {
      window.authicaSetPasskeyLoginDisabled(isCustomizer || needsCaptcha);
    } else if (isCustomizer || needsCaptcha) {
      btn.disabled = true;
      btn.classList.add('is-disabled');
      btn.setAttribute('aria-disabled', 'true');
      btn.setAttribute('data-authica-disabled', '1');
    }

    btn.addEventListener('click', function (e) {
      e.preventDefault();
      if (btn.disabled || btn.getAttribute('aria-disabled') === 'true' || btn.getAttribute('data-authica-disabled') === '1') {
        return;
      }
      setBusy(btn, true);
      beginPasskeyLogin(btn)
        .catch(function (err) {
          showLoginMessage(normalizePasskeyError(err, (cfg.messages && cfg.messages.loginFailed) || 'Passkey sign-in failed.', 'login'), true);
          reloadCaptchaAfterFailure();
        })
        .finally(function () {
          if (typeof window.authicaSetPasskeyLoginDisabled === 'function') {
            window.authicaSetPasskeyLoginDisabled(
              (document.body && document.body.classList.contains('authica-in-customizer')) ||
              (typeof window.isAuthicaCaptchaReady === 'function' && window.isAuthicaCaptchaReady() && !window.authicaCaptchaToken)
            );
          } else {
            setBusy(btn, false);
          }
        });
    });
  }

  function profileMessage(el, text, type) {
    if (!el) return;
    el.innerHTML = text ? '<div class="notice notice-' + (type || 'info') + ' inline"><p>' + String(text) + '</p></div>' : '';
  }

  async function beginProfileRegistration() {
    if (!window.PublicKeyCredential || !navigator.credentials || !navigator.credentials.create) {
      throw new Error((cfg.messages && cfg.messages.unsupported) || 'Your browser does not support passkeys on this page.');
    }

    const labelEl = document.getElementById('authica-passkey-label');
    const passwordEl = document.getElementById('authica-passkey-current-password');
    const label = labelEl ? String(labelEl.value || '').trim() : '';
    const currentPassword = passwordEl ? String(passwordEl.value || '') : '';

    const start = await postForm('authica_passkey_register_start', {
      current_password: currentPassword
    });

    const publicKey = {
      challenge: b64urlToBytes(start.challenge),
      rp: start.rp,
      user: {
        id: b64urlToBytes(start.user.id),
        name: start.user.name,
        displayName: start.user.displayName
      },
      pubKeyCredParams: [
        { type: 'public-key', alg: -7 },
        { type: 'public-key', alg: -257 }
      ],
      authenticatorSelection: {
        residentKey: 'required',
        userVerification: 'preferred'
      },
      attestation: 'none',
      timeout: start.timeout || 60000
    };

    const excludeCredentials = Array.isArray(start.excludeCredentials) ? start.excludeCredentials : start.exclude;
    if (Array.isArray(excludeCredentials) && excludeCredentials.length) {
      publicKey.excludeCredentials = excludeCredentials.map(function (item) {
        return { id: b64urlToBytes(item.id), type: 'public-key' };
      });
    }

    const credential = await navigator.credentials.create({ publicKey: publicKey });
    if (!credential) {
      throw new Error((cfg.messages && cfg.messages.noPasskey) || 'No passkey was created.');
    }

    const payload = credentialToPayload(credential, 'create');
    payload.state = start.state;
    payload.label = label;
    payload.current_password = currentPassword;

    await postForm('authica_passkey_register_finish', payload);
  }

  function bindProfilePasskeys() {
    const wrap = document.getElementById('authica-passkeys-profile');
    if (!wrap) return;

    const addBtn = document.getElementById('authica-passkey-add-btn');
    const msg = document.getElementById('authica-passkey-profile-message');
    const spinner = document.getElementById('authica-passkey-spinner');
    const passwordEl = document.getElementById('authica-passkey-current-password');

    if (addBtn) {
      addBtn.addEventListener('click', function (e) {
        e.preventDefault();
        profileMessage(msg, (cfg.messages && cfg.messages.adding) || 'Waiting for your browser or device…', 'info');
        setBusy(addBtn, true);
        if (spinner) spinner.classList.add('is-active');
        beginProfileRegistration()
          .then(function () {
            profileMessage(msg, 'Passkey added successfully.', 'success');
            window.location.reload();
          })
          .catch(function (err) {
            profileMessage(msg, normalizePasskeyError(err, 'Passkey setup failed.', 'register'), 'error');
          })
          .finally(function () {
            if (spinner) spinner.classList.remove('is-active');
            setBusy(addBtn, false);
          });
      });
    }

    document.querySelectorAll('.authica-passkey-remove-btn').forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        const credentialId = btn.getAttribute('data-credential-id') || '';
        if (!credentialId) return;
        if (!window.confirm((cfg.messages && cfg.messages.confirm) || 'Remove this passkey from your account?')) {
          return;
        }
        profileMessage(msg, (cfg.messages && cfg.messages.removing) || 'Removing passkey…', 'info');
        setBusy(btn, true);
        postForm('authica_passkey_remove', {
          credential_id: credentialId,
          current_password: passwordEl ? String(passwordEl.value || '') : ''
        })
          .then(function () {
            profileMessage(msg, 'Passkey removed.', 'success');
            window.location.reload();
          })
          .catch(function (err) {
            profileMessage(msg, err && err.message ? err.message : 'Passkey removal failed.', 'error');
          })
          .finally(function () {
            setBusy(btn, false);
          });
      });
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    bindLoginButton();
    bindProfilePasskeys();
  });
})();
