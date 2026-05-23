  (function ($) {


	// ---- Authica Show Meaasges ----	
    window.authicaShowMessage = function(msg, opts = {}) {
        const cfg = (typeof AuthicaMessages !== 'undefined') ? AuthicaMessages : {};

        // Back-compat: older calls pass a string like 'error'/'success' as the 2nd argument.
        if (typeof opts === 'string') {
            const t = opts;
            opts = {};
            if (t === 'error') {
                opts.error = true;
            }
        }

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
            otherBar.classList.remove('authica-welcome-pos-top', 'authica-welcome-pos-below');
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
        msgBar.classList.remove('authica-message-error', 'authica-hide', 'authica-welcome-pos-top', 'authica-welcome-pos-below');
        msgBar.className = msgBar.className
            .replace(/\bauthica-welcome-anim-\w+\b/g, '')
            .replace(/\bauthica-welcome-style-\w+\b/g, '')
            .replace(/\bauthica-welcome-animation-\w+\b/g, '');
        void msgBar.offsetWidth;

        // If message is empty: fully hide and clear.
        // (Previous code attempted to bind a null transitionend handler.)
        if (!msg || msg.trim() === '') {
            if (msgBar._authicaRepositionTimeout) {
                clearTimeout(msgBar._authicaRepositionTimeout);
                msgBar._authicaRepositionTimeout = null;
            }
            msgBar.textContent = '';
            msgBar.style.display = 'none';
            return;
        }

        // Set and show new message
        msgBar.textContent = msg;
        msgBar.style.display = '';
        if (isError) msgBar.classList.add('authica-message-error');

        // Add style and animation classes
        const styleClass = 'authica-welcome-style-' + (opts.style || cfg.welcome_style || 'follow');
        msgBar.classList.add(styleClass);

        // Ensure edge-safe animation direction (top vs below).
        msgBar.classList.remove('authica-welcome-pos-top', 'authica-welcome-pos-below');
        msgBar.classList.add(position === 'below' ? 'authica-welcome-pos-below' : 'authica-welcome-pos-top');

        // Position message/captcha bars after the message content and style classes are present.
        // This must run from authicaShowMessage() itself; card switches position before the
        // new message text exists, so relying only on showAuthicaCard() can leave the bar
        // anchored to the previous form height.
        const doAnimate = !!opts.animate;
        const syncMessageBars = function(reason) {
            try {
                if (typeof window.positionAuthicaUIBars === 'function') {
                    window.positionAuthicaUIBars({ animate: doAnimate, force: true, reason: reason || 'message-show' });
                } else if (typeof positionAuthicaUIBars === 'function') {
                    positionAuthicaUIBars({ animate: doAnimate, force: true, reason: reason || 'message-show' });
                }
            } catch (e) {}
        };

        syncMessageBars('message-show');

        // Recheck once layout has painted, and once more shortly after. This catches
        // late form-height changes from Customizer live preview, font swaps, browser
        // viewport changes, or validation/captcha UI appearing right as the message opens.
        if (window.requestAnimationFrame) {
            requestAnimationFrame(function() {
                requestAnimationFrame(function() {
                    syncMessageBars('message-show-stable');
                });
            });
        }

        if (msgBar._authicaRepositionTimeout) {
            clearTimeout(msgBar._authicaRepositionTimeout);
        }
        msgBar._authicaRepositionTimeout = setTimeout(function() {
            syncMessageBars('message-show-late');
            msgBar._authicaRepositionTimeout = null;
        }, 220);

        // Use the SAME animation for welcome + errors,
        // unless a specific one is passed in opts.animation.
        const anim = opts.animation || cfg.welcome_anim || 'card';

        // Lock position updates for the duration of the entrance animation (~1s).
        // This prevents intermittent "starts too high then snaps" when a later layout pass repositions the bar.
        try { msgBar._authicaLockUntil = Date.now() + 1200; } catch (e) {}

        // Keep this in outer scope so the auto-hide callback can reliably remove it.
        let animationClass = '';
        if (anim) {
            animationClass = 'authica-welcome-animation-' + anim;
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
                msgBar.classList.remove('authica-message-error', 'authica-hide', styleClass);
                if (animationClass) {
                    msgBar.classList.remove(animationClass);
                }
                try { msgBar._authicaLockUntil = 0; } catch (e) {}
                if (msgBar._authicaRepositionTimeout) {
                    clearTimeout(msgBar._authicaRepositionTimeout);
                    msgBar._authicaRepositionTimeout = null;
                }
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
    $(document).on('click', '.authica-show-register',  e => { e.preventDefault(); showAuthicaCard('register', { animate: true });  setShowParam('register'); });
    $(document).on('click', '.authica-show-lostpass',  e => { e.preventDefault(); showAuthicaCard('lostpass', { animate: true });  setShowParam('lostpass'); });
    $(document).on('click', '.authica-show-login',     e => { e.preventDefault(); showAuthicaCard('login', { animate: true });     setShowParam('login'); });
	// ---- Navigation Links END ----


    // ---- Authica Card Switcher ----
    window.showAuthicaCard = function(card, opts) {
        opts = opts || {};
        var doAnimate = !!opts.animate;
        var welcomeMsg = null;

        var $cards = $('.authica-form-card');
        var $next;

        if (card === 'register') {
            $next = $('.authica-register-overlay');
            welcomeMsg = AuthicaMessages.welcome_registration;
        } else if (card === 'lostpass') {
            $next = $('.authica-lostpass-overlay');
            welcomeMsg = AuthicaMessages.welcome_lost_password;
        } else if (card === 'resetpass') {
            $next = $('.authica-resetpass-overlay');
            welcomeMsg = AuthicaMessages.welcome_resetpass;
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
        try {
            if (typeof positionAuthicaUIBars === 'function') {
                positionAuthicaUIBars({ animate: doAnimate, force: true, reason: 'card-switch' });
            }
        } catch (e) {}

        // Show welcome message AFTER switching cards so it positions correctly (no mid-animation jump)
        if (welcomeMsg && typeof authicaShowMessage === 'function') {
            try { authicaShowMessage(welcomeMsg); } catch (e) {}
        }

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
            showAuthicaCard(cardToShow, { animate: false, initial: true });
        }

        // Show the correct message
        if (typeof authicaShowMessage === 'function' && window.AuthicaMessages) {
			// Social login errors (returned from Authica Social Login handler)
			if (urlParams.has('authica_sl_err')) {
				authicaShowMessage(urlParams.get('authica_sl_err'), 'error');
			}
            // If from verification link, show verification success/error
            else if (urlParams.has('authica_verify_result')) {
                const verificationResult = urlParams.get('authica_verify_result');
                const verificationMessage = urlParams.get('msg') || '';

                if (verificationResult === 'verified') {
                    authicaShowMessage(
                        AuthicaMessages.success_registration || '',
                        { error: false }
                    );
                } else if (
                    verificationResult === 'invalid' &&
                    AuthicaMessages.error_verify_invalid
                ) {
                    authicaShowMessage(AuthicaMessages.error_verify_invalid, 'error');
                } else if (verificationMessage) {
                    // Show fallback error/special messages (e.g. invalid/expired links)
                    authicaShowMessage(verificationMessage, 'error');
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
    function positionAuthicaUIBars(opts) {
		var GAP = 40; // Gap above/below card (keeps bars comfortably away from the overlay)
		// Allow Customizer to control gap (shared for message + captcha bars)
		try {
			if (typeof AuthicaMessages !== 'undefined' && AuthicaMessages && AuthicaMessages.messages_gap != null) {
				var g = parseInt(AuthicaMessages.messages_gap, 10);
				if (isFinite(g)) {
					if (g < 20) g = 20;
					if (g > 100) g = 100;
					GAP = g;
				}
			}
		} catch (e) {}

        var EDGE = 10; // Keep bars at least 10px from viewport edges (requested)

        opts = opts || {};
        var animateMove = !!opts.animate;
        var animMs = 220;

        function isBarShown(el) {
            try {
                if (!el) return false;
                if (el.style && el.style.display === 'none') return false;
                if (el.classList && el.classList.contains('authica-hide')) return false;
                if (el.classList && (el.classList.contains('authica-captcha-bar') || el.classList.contains('authica-captcha-bar-below'))) {
                    return el.classList.contains('captcha-visible');
                }
                var t = (el.textContent || '').trim();
                return t.length > 0;
            } catch (e) { return false; }
        }

        function animateTop(el, fromTop, toTop) {
            try {
                if (!el || !el.animate) return;
                if (!isFinite(fromTop) || !isFinite(toTop)) return;
                if (Math.abs(fromTop - toTop) < 1) return;
                if (el._authicaTopAnim) {
                    try { el._authicaTopAnim.cancel(); } catch (e) {}
                    el._authicaTopAnim = null;
                }
                el._authicaTopAnim = el.animate(
                    [ { top: fromTop + 'px' }, { top: toTop + 'px' } ],
                    { duration: animMs, easing: 'cubic-bezier(.4,0,.2,1)', fill: 'both' }
                );
                el._authicaTopAnim.onfinish = function() {
                    try { el._authicaTopAnim.cancel(); } catch (e) {}
                    el._authicaTopAnim = null;
                };
            } catch (e) {}
        }

        function setBarCss($bar, cssObj, doAnimate) {
            if (!$bar || !$bar.length) return;
            var el = $bar[0];
            var oldTop = NaN;
            try {
                oldTop = parseFloat(el.style.top);
                if (!isFinite(oldTop)) {
                    var off = $bar.offset();
                    if (off && isFinite(off.top)) oldTop = off.top;
                }
            } catch (e) {}

            // Apply final styles first
            $bar.css(cssObj);

            if (doAnimate && animateMove && isBarShown(el) && isFinite(oldTop)) {
                var newTop = NaN;
                try { newTop = parseFloat(cssObj.top); } catch (e) {}
                if (isFinite(newTop)) {
                    animateTop(el, oldTop, newTop);
                }
            }
        }

        function isBarLocked(el) {
            try {
                if (opts && (opts.force || opts.reason === 'card-switch')) return false;
                if (!el) return false;
                var until = el._authicaLockUntil || 0;
                return (until && Date.now() < until);
            } catch (e) {
                return false;
            }
        }

        // Safe-area insets (iOS notch etc.) – populated via CSS vars on .authica-viewport.
        var safeTop = 0;
        var safeBottom = 0;
        try {
            var vp = document.querySelector('.authica-viewport');
            if (vp && window.getComputedStyle) {
                var cs = window.getComputedStyle(vp);
                safeTop = parseFloat(cs.getPropertyValue('--authica-safe-top')) || 0;
                safeBottom = parseFloat(cs.getPropertyValue('--authica-safe-bottom')) || 0;
            }
        } catch (e) {}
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

            // Viewport bounds (document coordinates) so bars never go off-screen.
            var scrollTop = $(window).scrollTop() || 0;
            var viewH = window.innerHeight || $(window).height() || 0;
            var viewW = window.innerWidth || $(window).width() || 0;
            var viewTop = scrollTop + EDGE + safeTop;
            var viewBottom = scrollTop + viewH - EDGE - safeBottom;

            // Keep clear of footer when present.
            try {
                var $footer = $('.authica-footer-bar:visible');
                if ($footer.length) {
                    var fh = $footer.outerHeight() || 0;
                    if (isFinite(fh) && fh > 0) viewBottom = viewBottom - fh;
                }
            } catch (e) {}

            if (!isFinite(viewBottom) || viewBottom <= viewTop) {
                viewBottom = viewTop + 1;
            }

            function clampBox(desiredLeft, desiredTop, desiredW, desiredH) {
                var w = desiredW;
                var h = desiredH;

                if (isFinite(viewW) && viewW > 0 && isFinite(w) && w > (viewW - (EDGE * 2))) {
                    w = Math.max(60, viewW - (EDGE * 2));
                }

                var x = desiredLeft;
                if (isFinite(viewW) && viewW > 0 && isFinite(w)) {
                    var maxX = viewW - w - EDGE;
                    if (!isFinite(maxX)) maxX = x;
                    if (x < EDGE) x = EDGE;
                    if (x > maxX) x = maxX;
                }

                var y = desiredTop;
                if (y < viewTop) y = viewTop;
                if (isFinite(h) && (y + h) > viewBottom) y = viewBottom - h;
                if (y < viewTop) y = viewTop;

                return { left: x, top: y, width: w };
            }

            // Card's centered Y position within container
            var centerY = (containerHeight - cardHeight) / 2;

            // Top message bar (above card)
            if ($msgBar.length) {
                if (isBarLocked($msgBar[0])) {
                    // Skip repositioning during entrance/fade to prevent mid-animation snapping.
                } else {
                var msgHeight = $msgBar.outerHeight();
                var calculatedTop = cardOffset.top - msgHeight - GAP;
                var m = clampBox(left, calculatedTop, cardWidth, msgHeight);
                setBarCss($msgBar, {
                    position: 'absolute',
                    left: m.left + 'px',
                    top: m.top + 'px',
                    width: m.width + 'px',
                    zIndex: 2000
                }, true);
                }
            }

            // Bottom message bar (below card)
            if ($msgBarBelow.length) {
                if (isBarLocked($msgBarBelow[0])) {
                    // Skip repositioning during entrance/fade to prevent mid-animation snapping.
                } else {
                var belowTop = (cardOffset.top + cardHeight) + GAP;
                var msgBelowH = $msgBarBelow.outerHeight();
                var mb = clampBox(left, belowTop, cardWidth, msgBelowH);
                setBarCss($msgBarBelow, {
                    position: 'absolute',
                    left: mb.left + 'px',
                    top: mb.top + 'px',
                    width: mb.width + 'px',
                    zIndex: 2000
                }, true);
                }
            }

            // Shared sizing (render Turnstile at 100%, then shrink inside to the chosen %)
            var scale = parseFloat(getTurnstileScaleFromSetting('authica_turnstile_size')) || 1;
            if (!isFinite(scale) || scale <= 0) { scale = 1; }

            // Turnstile "normal" widget is 300x65 at 100%
            var baseW = 300;
            var baseH = 65;

            // Bar uses no horizontal padding in this build (tight fit)
            var padX = 2;

            // If the viewport is extremely narrow, fit-to-screen so the captcha never overflows.
            if (isFinite(viewW) && viewW > 0) {
                var maxOuterW = viewW - (EDGE * 2);
                if (isFinite(maxOuterW) && maxOuterW > 0) {
                    var fitScale = (maxOuterW - padX) / baseW;
                    if (isFinite(fitScale) && fitScale > 0) {
                        scale = Math.min(scale, fitScale);
                    }
                }
            }

            var capInnerW = Math.round(baseW * scale);
            var capInnerH = Math.round(baseH * scale);
            var capOuterW = capInnerW + padX;

            var cardTop    = cardOffset.top;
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
                if (isBarLocked($captchaBar[0])) {
                    // Skip repositioning during entrance/fade to prevent mid-animation snapping.
                } else {
                var desiredTopCap = Math.round(cardTop - GAP - capInnerH);
                var desiredLeftCap = left + Math.round((cardWidth - capOuterW) / 2);
                var capBox = clampBox(desiredLeftCap, desiredTopCap, capOuterW, capInnerH);
                setBarCss($captchaBar, {
                    position: 'absolute',
                    transform: 'none',
                    left: capBox.left + 'px',
                    top: capBox.top + 'px',
                    width: capBox.width + 'px',
                    zIndex: 1999
                }, true);
                applyCaptchaBox($captchaBar);
                            }
}

            // Bottom captcha bar (below card)
            if ($captchaBelow.length) {
                if (isBarLocked($captchaBelow[0])) {
                    // Skip repositioning during entrance/fade to prevent mid-animation snapping.
                } else {
                var desiredTopCapB = Math.round(cardBottom + GAP);
                var desiredLeftCapB = left + Math.round((cardWidth - capOuterW) / 2);
                var capBoxB = clampBox(desiredLeftCapB, desiredTopCapB, capOuterW, capInnerH);
                setBarCss($captchaBelow, {
                    position: 'absolute',
                    transform: 'none',
                    left: capBoxB.left + 'px',
                    top: capBoxB.top + 'px',
                    width: capBoxB.width + 'px',
                    zIndex: 1999
                }, true);
                applyCaptchaBox($captchaBelow);
                            }
}
        }
    }

    // Expose for Customizer live preview (postMessage) and other UI updates.
    try { window.positionAuthicaUIBars = positionAuthicaUIBars; } catch (e) {}

    // Call this after card animation finishes and on resize
    $(window).on('resize', positionAuthicaUIBars);
    // Also call after card switches/slides up:
    setTimeout(positionAuthicaUIBars, 500);
    // --- Message possition on show END ---


    // --- Fade in Captcha manually ---
    // Keep Social Login buttons in sync with captcha state (same behavior as login button).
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

                // Anchors cannot be truly "disabled"; make them unfocusable while blocked.
                if (disabled) {
                    if (typeof a.dataset.authicaPrevTabindex === 'undefined') {
                        a.dataset.authicaPrevTabindex = a.getAttribute('tabindex') || '';
                    }
                    a.setAttribute('tabindex', '-1');
                } else {
                    if (typeof a.dataset.authicaPrevTabindex !== 'undefined') {
                        if (a.dataset.authicaPrevTabindex === '') {
                            a.removeAttribute('tabindex');
                        } else {
                            a.setAttribute('tabindex', a.dataset.authicaPrevTabindex);
                        }
                        delete a.dataset.authicaPrevTabindex;
                    } else {
                        a.removeAttribute('tabindex');
                    }
                }
            });
        } catch (e) {}
    };

    // Hard-prevent activation while disabled (covers keyboard activation edge cases).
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

    window.authicaSetPasskeyLoginDisabled = function (disabled) {
        try {
            var forceDisabled = !!disabled || (document.body && document.body.classList.contains('authica-in-customizer'));
            document.querySelectorAll('.authica-passkey-login-btn').forEach(function (btn) {
                if (!btn) return;
                btn.disabled = forceDisabled;
                btn.classList.toggle('is-disabled', forceDisabled);
                btn.setAttribute('aria-disabled', forceDisabled ? 'true' : 'false');
                if (forceDisabled) {
                    btn.setAttribute('data-authica-disabled', '1');
                } else {
                    btn.removeAttribute('data-authica-disabled');
                }
            });
        } catch (e) {}
    };

    window.setCaptchaBarVisible = function (show, opts = { reset: true }) {
        if (!isAuthicaCaptchaReady()) return;

        const el =
            document.getElementById('authica-captcha-bar') ||
            document.getElementById('authica-captcha-bar-below');

        if (!el) return;

        // Helper: lock/unlock captcha bar positioning to prevent intermittent mid-animation snapping.
        function lockCaptchaBars(ms) {
            try {
                var a = document.getElementById('authica-captcha-bar');
                var b = document.getElementById('authica-captcha-bar-below');
                var until = Date.now() + (ms || 0);
                [a, b].forEach(function (n) { if (n) n._authicaLockUntil = until; });
            } catch (e) {}
        }
        function clearCaptchaBarLocks() {
            try {
                var a = document.getElementById('authica-captcha-bar');
                var b = document.getElementById('authica-captcha-bar-below');
                [a, b].forEach(function (n) { if (n) n._authicaLockUntil = 0; });
            } catch (e) {}
        }

        // Cancel any pending unlock/reposition from a previous call
        if (el._authicaCaptchaPosUnlockTimeout) {
            try { clearTimeout(el._authicaCaptchaPosUnlockTimeout); } catch (e) {}
            el._authicaCaptchaPosUnlockTimeout = null;
        }

        // Cancel any pending hide from a previous call
        if (el._authicaCaptchaHideTimeout) {
            clearTimeout(el._authicaCaptchaHideTimeout);
            el._authicaCaptchaHideTimeout = null;
        }

        if (show) {
            try { clearCaptchaBarLocks(); } catch (e) {}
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

            // Social login must wait for captcha as well.
            if (typeof window.authicaSetSocialButtonsDisabled === 'function') {
                window.authicaSetSocialButtonsDisabled(true);
            }
            if (typeof window.authicaSetPasskeyLoginDisabled === 'function') {
                window.authicaSetPasskeyLoginDisabled(true);
            }


            // Position once before we animate in, then temporarily lock position updates for the
            // entrance fade so the bar doesn't start "too high" and snap mid-animation.
            try { positionAuthicaUIBars(); } catch (e) {}
            try { lockCaptchaBars(1200); } catch (e) {}
            el._authicaCaptchaPosUnlockTimeout = setTimeout(function () {
                try { clearCaptchaBarLocks(); } catch (e) {}
                try { positionAuthicaUIBars(); } catch (e) {}
                el._authicaCaptchaPosUnlockTimeout = null;
            }, 1250);

            // Restart transition cleanly
            void el.offsetWidth;
            el.classList.add('captcha-visible');
        } else {
            document.querySelectorAll('.authica-login-btn').forEach(function (btn) {
                btn.disabled = false;
            });

            // Captcha solved -> allow Social buttons.
            if (typeof window.authicaSetSocialButtonsDisabled === 'function') {
                window.authicaSetSocialButtonsDisabled(false);
            }
            if (typeof window.authicaSetPasskeyLoginDisabled === 'function') {
                window.authicaSetPasskeyLoginDisabled(false);
            }


            // Lock position updates during fade-out as well, then clear locks when hidden.
            try { lockCaptchaBars(1500); } catch (e) {}
            // Schedule a single fade-out
            el._authicaCaptchaHideTimeout = setTimeout(function () {
                el.classList.remove('captcha-visible');
                try { clearCaptchaBarLocks(); } catch (e) {}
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