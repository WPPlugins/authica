  (function ($) {


	// ---- Authica Show Meaasges ----	
    window.authicaShowMessage = function(msg, opts = {}) {
        const cfg = (typeof AuthicaMessages !== 'undefined') ? AuthicaMessages : {};

        const position = opts.position || cfg.welcome_position || 'top';
        const msgBar = (position === 'below')
            ? document.getElementById('authica-message-bar-below')
            : document.getElementById('authica-message-bar');
        const otherBar = (position === 'below')
            ? document.getElementById('authica-message-bar')
            : document.getElementById('authica-message-bar-below');

        // Error/welcome logic
        const isError = !!opts.error;
        const errorEnabled   = !!(cfg && cfg.error_enabled);
        const welcomeEnabled = !!(cfg && cfg.welcome_enabled);
        const shouldShow     = isError ? errorEnabled : welcomeEnabled;

        if (!shouldShow || !msgBar) return;

        // --- Clean up everything before showing new ---
        // Hide other bar fully, kill timers, remove listeners
        if (otherBar) {
            otherBar.textContent = '';
            otherBar.className = otherBar.className.replace(/\bauthica-(message-error|hide|welcome-anim-\w+|welcome-style-\w+)\b/g, '');
            otherBar.style.display = 'none';
            if (otherBar._authicaFadeTimeout) clearTimeout(otherBar._authicaFadeTimeout);
            if (otherBar._authicaFadeHideTimeout) clearTimeout(otherBar._authicaFadeHideTimeout);
            otherBar._authicaFadeTimeout = null;
            otherBar._authicaFadeHideTimeout = null;
            if (otherBar._authicaHideHandler) {
                otherBar.removeEventListener('transitionend', otherBar._authicaHideHandler);
                otherBar._authicaHideHandler = null;
            }
		}

        // Remove pending fade/hide timeouts
        if (msgBar._authicaFadeTimeout) clearTimeout(msgBar._authicaFadeTimeout);
        if (msgBar._authicaFadeHideTimeout) clearTimeout(msgBar._authicaFadeHideTimeout);
        msgBar._authicaFadeTimeout = null;
        msgBar._authicaFadeHideTimeout = null;
        // Remove any lingering hide handler
        if (msgBar._authicaHideHandler) {
            msgBar.removeEventListener('transitionend', msgBar._authicaHideHandler);
            msgBar._authicaHideHandler = null;
        }

        // Reset classes
        msgBar.classList.remove('authica-message-error', 'authica-hide');
        msgBar.className = msgBar.className
            .replace(/\bauthica-welcome-anim-\w+\b/g, '')
            .replace(/\bauthica-welcome-style-\w+\b/g, '')
            .replace(/\bauthica-welcome-animation-\w+\b/g, '');
        void msgBar.offsetWidth;

        // If message is empty: fade out, then hide and clear text
        if (!msg || msg.trim() === '') {
            msgBar.style.display = 'none';
            msgBar.removeEventListener('transitionend', msgBar._authicaHideHandler);
            msgBar._authicaHideHandler = null;
            msgBar.addEventListener('transitionend', msgBar._authicaHideHandler);
            return;
        }

        // Set and show new message
        msgBar.textContent = msg;
        msgBar.style.display = '';
        if (isError) msgBar.classList.add('authica-message-error');

        // Add style and animation classes
        const styleClass = 'authica-welcome-style-' + (opts.style || cfg.welcome_style || 'bubble');
        msgBar.classList.add(styleClass);

        // Use the SAME animation for welcome + errors,
        // unless a specific one is passed in opts.animation.
        const anim = opts.animation || cfg.welcome_anim || 'card';

        if (anim) {
            const animationClass = 'authica-welcome-animation-' + anim;
            msgBar.classList.add(animationClass);

            // restart animation cleanly for every message
            void msgBar.offsetWidth;
            msgBar.classList.add('authica-welcome-anim-' + anim);
        }

		// Always auto-fade after 6s (including errors)
        msgBar._authicaFadeTimeout = setTimeout(function() {
            msgBar.classList.remove('authica-welcome-anim-' + anim);
            void msgBar.offsetWidth;
            msgBar.classList.add('authica-hide');
            msgBar._authicaFadeHideTimeout = setTimeout(function() {
                msgBar.textContent = '';
                msgBar.classList.remove('authica-message-error', 'authica-hide', styleClass, animationClass);
                msgBar.style.display = 'none';
            }, 1000);
        }, 6000);

    };
    // ---- Authica Show Messagess END ----


    // --- Remember me centering and hiding ---
    function toggleRememberMe(isDisabled) {
        // Only target the main "Remember Me" row, NOT the 2FA "Remember this device".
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

    function updateRememberMeAlignment() {
        // Apply centering/left alignment to ALL remember rows (including 2FA).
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

    document.addEventListener('DOMContentLoaded', function () {
        const remember   = document.querySelector('.authica-remember-me:not(.authica-remember-device)');
        const isDisabled = window.authicaDisableRememberMe === true;
        if (remember && isDisabled) {
            remember.classList.add('authica-remember-hidden');
        }
    });

    window.addEventListener('load', function () {
        setTimeout(updateRememberMeAlignment, 50);
    });

    window.toggleRememberMe = toggleRememberMe;
    // --- Remember me centering and hiding ---


    // --- Input Fields border colors ---
        document.addEventListener("DOMContentLoaded", () => {
            if (typeof AuthicaInputVars !== 'undefined') {
                document.querySelectorAll(".authica-input").forEach(input => {
                    const updateBorder = () => {
                        const isFilled = input.value.trim().length > 0;
                        input.style.border = `${AuthicaInputVars.borderWidth}px solid ${isFilled ? AuthicaInputVars.borderFilled : AuthicaInputVars.borderEmpty}`;
                    };
                    updateBorder();
                    input.addEventListener("input", updateBorder);
                });
            }
        });
    // --- Input Fields border colors END ---


    // --- Password eye toggle ---
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll('.authica-toggle-password').forEach(function(eye) {
            eye.addEventListener('click', function(e) {
                authicaTogglePassword(this);
            });
            eye.addEventListener('keydown', function(e) {
                if (e.key === "Enter" || e.key === " " || e.keyCode === 13 || e.keyCode === 32) {
                    authicaTogglePassword(this);
                }
            });
        });
    });

    function authicaTogglePassword(el) {
        const input = el.closest('.authica-password-wrap')?.querySelector('input');
        const svg = el.querySelector('svg');
        if (!input || !svg) return;

        input.type = input.type === 'password' ? 'text' : 'password';
        el.title = input.type === 'password' ? 'Show password' : 'Hide password';

        svg.classList.remove('eye-rotate');
        setTimeout(() => {
          svg.classList.add('eye-rotate');
        }, 10);
    }

    window.authicaTogglePassword = authicaTogglePassword;
	// --- Password eye toggle END ---


    //Safe url
    function setShowParam(view){
      const url = new URL(window.location.href);
      url.searchParams.set('show', view); 
      history.replaceState(null, '', url.toString());
    }


    // ---- Navigation Links ----
    $(document).on('click', '.authica-show-register',  e => { e.preventDefault(); showAuthicaCard('register');  setShowParam('register'); });
    $(document).on('click', '.authica-show-lostpass',  e => { e.preventDefault(); showAuthicaCard('lostpass');  setShowParam('lostpass'); });
    $(document).on('click', '.authica-show-login',     e => { e.preventDefault(); showAuthicaCard('login');     setShowParam('login'); });
	// ---- Navigation Links END ----


    // ---- Authica Card Switcher ----
    window.showAuthicaCard = function(card) {
        var $cards = $('.authica-form-card');
        var $next;

        if (card === 'register') {
            $next = $('.authica-register-overlay');
            authicaShowMessage(AuthicaMessages.welcome_registration);
        } else if (card === 'lostpass') {
            $next = $('.authica-lostpass-overlay');
            authicaShowMessage(AuthicaMessages.welcome_lost_password);
        } else if (card === 'resetpass') {
            $next = $('.authica-resetpass-overlay');
            authicaShowMessage(AuthicaMessages.welcome_resetpass);
        } else if (card === '2fa' || card === 'twofa') {
            $next = $('.authica-2fa-overlay');
            // For 2FA we usually show the server-provided message,
            // so don't override authicaShowMessage() here.
        } else {
            $next = $('.authica-login-overlay');
        }

        $cards.removeClass('active');
        $next.addClass('active');

        if (card === 'login' && typeof updateRememberMeAlignment === 'function') {
            requestAnimationFrame(function() {
                requestAnimationFrame(updateRememberMeAlignment);
            });
        }
        positionAuthicaUIBars && positionAuthicaUIBars();

		// --- Focus first fielad ---
        setTimeout(function() {
            var firstInput = $next.find('input:not([type="hidden"]):not([disabled]):visible').first();
            if (firstInput.length) firstInput.focus();
        }, 10);

    };
	// ---- Authica Card Switcher ----


    // ---- Initial load for regular login, enter new pass and email verification ----
    document.addEventListener('DOMContentLoaded', function () {
        const urlParams = new URLSearchParams(window.location.search);

        // Determine which card to show (default to login)
        let cardToShow = 'login';

        // Only show resetpass card if BOTH key & login are present (from email link)
        if (
            urlParams.get('show') === 'resetpass' &&
            urlParams.get('key') &&
            urlParams.get('login')
        ) {
            cardToShow = 'resetpass';
        }
        // Email verification result present (success or error)
        else if (urlParams.has('authica_verify_result')) {
            cardToShow = 'login';
        }
        // Lost password page
        else if (urlParams.get('show') === 'lostpass') {
            cardToShow = 'lostpass';
        }
        // Registration page
        else if (urlParams.get('show') === 'register') {
            cardToShow = 'register';
        }
        // If 'show' param exists but doesn't match above, ignore it (don't allow arbitrary card)
        // So no more: else if (urlParams.get('show')) { ... }

        // Show the correct overlay/card
        if (typeof showAuthicaCard === 'function') {
            showAuthicaCard(cardToShow);
        }

        // Show the correct message
        if (typeof authicaShowMessage === 'function' && window.AuthicaMessages) {
			// Social login errors (returned from Authica Social Login handler)
			if (urlParams.has('authica_sl_err')) {
				authicaShowMessage(urlParams.get('authica_sl_err'), 'error');
			}
            // If from verification link, show verification success/error
            if (urlParams.has('authica_verify_result')) {
                if (
                    urlParams.get('authica_verify_result') === 'verified' &&
                    AuthicaMessages.success_registration
                ) {
                    authicaShowMessage(AuthicaMessages.success_registration, 'success');
                } else if (
                    urlParams.get('authica_verify_result') === 'invalid' &&
                    AuthicaMessages.error_verify_invalid
                ) {
                    authicaShowMessage(AuthicaMessages.error_verify_invalid, 'error');
                } else if (urlParams.get('msg')) {
                    // Show fallback error/special messages (e.g. invalid/expired links)
                    authicaShowMessage(urlParams.get('msg'), 'error');
                }
            }
            // Password reset: optional custom message
            else if (
                cardToShow === 'resetpass' &&
                AuthicaMessages.welcome_resetpass
            ) {
                authicaShowMessage(AuthicaMessages.welcome_resetpass, 'info');
            }
            // Welcome message on normal login view
            else if (
                cardToShow === 'login' &&
                AuthicaMessages.welcome_login
            ) {
                authicaShowMessage(AuthicaMessages.welcome_login);
            }
        }
    });
    // ---- Initial load END ----


    // ---- Resset pass strength metter ----
    function authicaBindPasswordStrengthMeter() {
        var pass1 = document.getElementById('pass1');
        var pass2 = document.getElementById('pass2');
        var result = document.getElementById('pass-strength-result');
        if (!pass1 || !result) return;

        function checkStrength() {
            var strength = window.wp && wp.passwordStrength
                ? wp.passwordStrength.meter(pass1.value, [], pass2.value)
                : 0;

            var strengthText = '';
            switch (strength) {
                case 2: strengthText = 'Weak'; break;
                case 3: strengthText = 'Medium'; break;
                case 4: strengthText = 'Strong'; break;
                default: strengthText = 'Very weak';
            }
            result.textContent = strengthText;
            result.className = 'password-strength-' + strengthText.toLowerCase().replace(/\s/g, '-');
        }

        pass1.addEventListener('input', checkStrength);
        if (pass2) pass2.addEventListener('input', checkStrength);

        checkStrength(); // On load
    }

    // Only call it ONCE, on DOM ready
    document.addEventListener('DOMContentLoaded', authicaBindPasswordStrengthMeter);
    // ---- Resset pass strength metter END ----

     // ---- Resset pass strength metter Listener ----
    document.addEventListener('DOMContentLoaded', function () {
        var pass1 = document.getElementById('pass1');
        var pass2 = document.getElementById('pass2');
        var result = document.getElementById('pass-strength-result');
        if (!pass1 || !result) return;

        function checkStrength() {
            var strength = window.wp && wp.passwordStrength
                ? wp.passwordStrength.meter(pass1.value, [], pass2.value)
                : 0;

            var strengthText = '';
            switch (strength) {
                case 2: strengthText = 'Weak'; break;
                case 3: strengthText = 'Medium'; break;
                case 4: strengthText = 'Strong'; break;
                default: strengthText = 'Very weak';
            }
            result.textContent = strengthText;
            result.className = 'password-strength-' + strengthText.toLowerCase().replace(/\s/g, '-');
        }

        pass1.addEventListener('input', checkStrength);
        if (pass2) pass2.addEventListener('input', checkStrength);

        checkStrength(); // On load
    });
     // ---- Resset pass strength metter Listener END ----



    // ---- Captcha scale ----
    function getTurnstileScaleFromSetting(optionKey) {
        var sz = (window.authicaSettings && window.authicaSettings[optionKey]) ||
                 (window.authicaTurnstile && window.authicaTurnstile.size);

        if (sz === 'compact') sz = 70;
        if (sz === 'normal')  sz = 100;

        var scale = parseFloat(sz);
        if (!isNaN(scale) && isFinite(scale)) {
            scale = scale / 100;
        } else {
            scale = 1.0; // fallback
        }

        return scale;
    }
    // ---- Captcha scale END ----


    // --- Message possition on show ---
    function positionAuthicaUIBars() {
        var GAP = 50; // Gap above/below card
        var $container = $('.authica-centerer');
        var $activeCard = $('.authica-form-card.active');
        var $msgBar = $('#authica-message-bar:visible');
        var $msgBarBelow = $('#authica-message-bar-below:visible');
        var $captchaBar = $('#authica-captcha-bar');
        var $captchaBelow = $('#authica-captcha-bar-below');

        if ($activeCard.length && $container.length) {
            var containerOffset = $container.offset();
            var containerHeight = $container.outerHeight();
            var cardHeight = $activeCard.outerHeight();
            var cardWidth = $activeCard.outerWidth();
			var cardOffset = $activeCard.offset();
			var left = cardOffset.left;

            // Card's centered Y position within container
            var centerY = (containerHeight - cardHeight) / 2;

            // Top message bar (above card)
            if ($msgBar.length) {
                var msgHeight = $msgBar.outerHeight();
                var calculatedTop = containerOffset.top + centerY - msgHeight - GAP;
                $msgBar.css({
                    position: 'absolute',
                    left: left + 'px',
                    top: calculatedTop + 'px',
                    width: cardWidth + 'px',
                    zIndex: 2000
                });
            }

            // Bottom message bar (below card)
            if ($msgBarBelow.length) {
                var belowTop = containerOffset.top + centerY + cardHeight + GAP;
                $msgBarBelow.css({
                    position: 'absolute',
                    left: left + 'px',
                    top: belowTop + 'px',
                    width: cardWidth + 'px',
                    zIndex: 2000
                });
            }

                        // Shared sizing (render Turnstile at 100%, then shrink inside to the chosen %)
            var scale = parseFloat(getTurnstileScaleFromSetting('authica_turnstile_size')) || 1;
            if (!isFinite(scale) || scale <= 0) { scale = 1; }

            // Turnstile "normal" widget is 300x65 at 100%
            var baseW = 300;
            var baseH = 65;

            // Bar uses no horizontal padding in this build (tight fit)
            var padX = 2;

            var capInnerW = Math.round(baseW * scale);
            var capInnerH = Math.round(baseH * scale);
            var capOuterW = capInnerW + padX;

            var cardTop    = containerOffset.top + centerY;
            var cardBottom = cardTop + cardHeight;

            function applyCaptchaBox($bar) {
                if (!$bar || !$bar.length) return;

                // Size the bar itself (border-box includes padding)
                $bar.css({
                    width: capOuterW + 'px',
                    height: capInnerH + 'px'
                });

                // Toggle crisp Authica border only when scaled (< 100%)
                try {
                    if (Math.abs(scale - 1) > 0.001) { $bar.addClass('authica-ts-scaled'); }
                    else { $bar.removeClass('authica-ts-scaled'); }
                } catch (e) {}


                // Size + scale the inner wrapper (so we never transform the bar)
                var box = $bar[0].querySelector('.authica-turnstile-box');
                var scaler = $bar[0].querySelector('.authica-turnstile-scale');
                if (box) {
                    box.style.width = capInnerW + 'px';
                    box.style.height = capInnerH + 'px';
                }
                if (scaler) {
                    scaler.style.width = baseW + 'px';
                    scaler.style.height = baseH + 'px';
                    scaler.style.transform = 'scale(' + scale + ')';
                }
            }

            // Top captcha bar (above card)
            if ($captchaBar.length) {
                $captchaBar.css({
                    position: 'absolute',
                    transform: 'none',
                    top: Math.round(cardTop - GAP - capInnerH) + 'px',
                    zIndex: 1999
                });
                applyCaptchaBox($captchaBar);
            }

            // Bottom captcha bar (below card)
            if ($captchaBelow.length) {
                $captchaBelow.css({
                    position: 'absolute',
                    transform: 'none',
                    top: Math.round(cardBottom + GAP) + 'px',
                    zIndex: 1999
                });
                applyCaptchaBox($captchaBelow);
            }
        }
    }

    // Call this after card animation finishes and on resize
    $(window).on('resize', positionAuthicaUIBars);
    // Also call after card switches/slides up:
    setTimeout(positionAuthicaUIBars, 500);
    // --- Message possition on show END ---


    // --- Fade in Captcha manually ---
    window.setCaptchaBarVisible = function (show, opts = { reset: true }) {
        if (!isAuthicaCaptchaReady()) return;

        const el =
            document.getElementById('authica-captcha-bar') ||
            document.getElementById('authica-captcha-bar-below');

        if (!el) return;

        // Cancel any pending hide from a previous call
        if (el._authicaCaptchaHideTimeout) {
            clearTimeout(el._authicaCaptchaHideTimeout);
            el._authicaCaptchaHideTimeout = null;
        }

        if (show) {
		// DEBUG: allow captcha bar to render outside the centerer (prevents 1px edge clipping)
		document.querySelectorAll(".authica-centerer").forEach(function(n){ n.classList.add("authica-captcha-overflow"); });
            // Always clear any previous token when we show the captcha
            window.authicaCaptchaToken = null;

            // Optionally reset the Turnstile widget so a new challenge is shown
            if (opts.reset !== false &&
                typeof turnstile !== 'undefined' &&
                window.turnstileWidgetId) {
                try { turnstile.reset(window.turnstileWidgetId); } catch (e) {}
            }

            document.querySelectorAll('.authica-login-btn').forEach(function (btn) {
                btn.disabled = true;
            });

            // Restart transition cleanly
            void el.offsetWidth;
            el.classList.add('captcha-visible');
        } else {
            document.querySelectorAll('.authica-login-btn').forEach(function (btn) {
                btn.disabled = false;
            });

            // Schedule a single fade-out
            el._authicaCaptchaHideTimeout = setTimeout(function () {
                el.classList.remove('captcha-visible');
				// DEBUG: restore normal clipping when captcha is hidden
				document.querySelectorAll(".authica-centerer").forEach(function(n){ n.classList.remove("authica-captcha-overflow"); });
				el._authicaCaptchaHideTimeout = null;
            }, 1400); // keep your existing timing
        }
    };
    // --- Fade in Captcha manually END ---


    // --- Fade in Captcha on solved ---
    document.addEventListener('DOMContentLoaded', function () {
		if (!isAuthicaCaptchaReady()) return;
	    var el = document.getElementById('authica-captcha-bar') ||
                 document.getElementById('authica-captcha-bar-below');
        if (el && window.authicaTurnstile && window.authicaTurnstile.enabled && typeof turnstile !== 'undefined') {
            // Remove old captcha widget/iframe if present
el.innerHTML = '';

// Render Turnstile at 100% into an inner host, then we scale it down via CSS/JS.
var hostId = el.id + '-turnstile-host';
el.innerHTML = '<div class="authica-turnstile-box"><div class="authica-turnstile-scale"><div id="' + hostId + '"></div></div></div>';

// Auto-retry for transient Turnstile errors (e.g. dashboard mode changes propagating)
var tsRetryTimer = null;
var tsRetryAttempt = 0;
function clearTurnstileRetry() {
  if (tsRetryTimer) { try { clearTimeout(tsRetryTimer); } catch (e) {} }
  tsRetryTimer = null;
  tsRetryAttempt = 0;
}
function scheduleTurnstileRetry() {
  if (tsRetryTimer) return;
  var delays = [2000, 4000, 8000, 15000, 30000];
  var delay = delays[Math.min(tsRetryAttempt, delays.length - 1)];
  tsRetryTimer = setTimeout(function () {
    tsRetryTimer = null;
    tsRetryAttempt++;
    if (window.authicaCaptchaToken) { clearTurnstileRetry(); return; }
    if (typeof turnstile !== 'undefined' && window.turnstileWidgetId) {
      try { turnstile.reset(window.turnstileWidgetId); } catch (e) {}
    }
    // Keep retrying until a token is obtained (covers short propagation windows).
    scheduleTurnstileRetry();
  }, delay);
}

window.turnstileWidgetId = turnstile.render('#' + hostId, {

                sitekey: window.authicaTurnstile.sitekey,
                theme: window.authicaTurnstile.theme,
                action: 'login',
                size: 'normal',
                callback: function(token) {
                    // Captcha solved: Fade out
                    window.authicaCaptchaToken = token;
					try { clearTurnstileRetry(); } catch (e) {}
					setCaptchaBarVisible(false);
                },
                'expired-callback': function() {
                    // Widget expired/reset: Fade in
                    setCaptchaBarVisible(true);
					try { scheduleTurnstileRetry(); } catch (e) {}
                },
                'error-callback': function() {
                    // Widget error: Fade in
                    setCaptchaBarVisible(true);
					try { scheduleTurnstileRetry(); } catch (e) {}
                }
            });

            // Apply initial sizing/scale immediately (prevents post-render jumps)
            try { positionAuthicaUIBars(); } catch (e) {}


            // Fade in on initial render (captcha is unsolved/spinning)
            setCaptchaBarVisible(true);
        }
    });
    // --- Fade in Captcha on solved END ---


    // ---- If Captcha exist/enabled ----
    window.isAuthicaCaptchaReady = function () {
      // Must be enabled in settings
      if (!window.authicaTurnstile || !window.authicaTurnstile.enabled) {
        return false;
      }

      // Site key must be present and look plausible
      const key = (window.authicaTurnstile.sitekey || '').trim();
      if (!key || key === 'your-site-key-here') {
        return false;
      }
      // Optional: quick sanity check for Turnstile key format (loose on purpose)
      if (!/^0x[0-9a-zA-Z_-]{10,}$/.test(key)) {
        return false;
      }

      // Check if Turnstile API is loaded
      if (typeof window.turnstile === 'undefined') {
        return false;
      }

      // Theme presence (fallback to auto if missing)
      if (typeof window.authicaTurnstile.theme === 'undefined') {
        window.authicaTurnstile.theme = 'auto';
      }

      return true;
    }
    // ---- If Captcha exist/enabled END ----













})(jQuery);