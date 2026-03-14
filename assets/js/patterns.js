/* =============================================================================
   ORYX.AI PATTERNS JS — appended to assets/js/main.js
   Vanilla JS, wrapped in DOMContentLoaded.
   Features: pricing toggle, FAQ accordion, services filter,
             contact form validation, comparison table expand.
   ============================================================================= */

document.addEventListener('DOMContentLoaded', function () {

    /* ─────────────────────────────────────────────────────────────────────────
     * 1. PRICING TOGGLE — swap monthly/annual prices
     * ───────────────────────────────────────────────────────────────────────── */
    (function initPricingToggle() {
        var btnMonthly = document.getElementById('toggle-monthly');
        var btnAnnual = document.getElementById('toggle-annual');
        if (!btnMonthly || !btnAnnual) return;

        var priceEls = document.querySelectorAll('.oryx-plan-card__price-val[data-monthly]');

        function setMode(mode) {
            priceEls.forEach(function (el) {
                if (el.dataset[mode]) {
                    el.textContent = el.dataset[mode];
                }
            });
            btnMonthly.classList.toggle('oryx-pricing-toggle__option--active', mode === 'monthly');
            btnAnnual.classList.toggle('oryx-pricing-toggle__option--active', mode === 'annual');
            btnMonthly.setAttribute('aria-pressed', mode === 'monthly' ? 'true' : 'false');
            btnAnnual.setAttribute('aria-pressed', mode === 'annual' ? 'true' : 'false');
        }

        btnMonthly.addEventListener('click', function () { setMode('monthly'); });
        btnAnnual.addEventListener('click', function () { setMode('annual'); });
    }());

    /* ─────────────────────────────────────────────────────────────────────────
     * 2. FAQ ACCORDION — smooth max-height animation
     * ───────────────────────────────────────────────────────────────────────── */
    (function initFaqAccordion() {
        var questions = document.querySelectorAll('.oryx-faq__question');
        if (!questions.length) return;

        questions.forEach(function (btn) {
            var answer = btn.nextElementSibling;
            if (!answer) return;
            answer.style.maxHeight = '0';

            btn.addEventListener('click', function () {
                var isOpen = btn.getAttribute('aria-expanded') === 'true';

                // Collapse all in same list
                var list = btn.closest('.oryx-faq__list');
                if (list) {
                    list.querySelectorAll('.oryx-faq__question[aria-expanded="true"]').forEach(function (openBtn) {
                        openBtn.setAttribute('aria-expanded', 'false');
                        var openAnswer = openBtn.nextElementSibling;
                        if (openAnswer) openAnswer.style.maxHeight = '0';
                    });
                }

                if (!isOpen) {
                    btn.setAttribute('aria-expanded', 'true');
                    answer.style.maxHeight = answer.scrollHeight + 'px';
                }
            });
        });
    }());

    /* ─────────────────────────────────────────────────────────────────────────
     * 3. SERVICES FILTER — data-category show/hide with opacity transition
     * ───────────────────────────────────────────────────────────────────────── */
    (function initServicesFilter() {
        var filterBtns = document.querySelectorAll('.oryx-services-filter__btn');
        var cards = document.querySelectorAll('.oryx-service-full-card');
        if (!filterBtns.length || !cards.length) return;

        filterBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var filter = btn.getAttribute('data-filter');

                filterBtns.forEach(function (b) {
                    b.classList.remove('oryx-services-filter__btn--active');
                });
                btn.classList.add('oryx-services-filter__btn--active');

                cards.forEach(function (card) {
                    var cat = card.getAttribute('data-category');
                    if (filter === 'all' || cat === filter) {
                        card.style.opacity = '0';
                        card.classList.remove('is-hidden');
                        requestAnimationFrame(function () {
                            requestAnimationFrame(function () {
                                card.style.transition = 'opacity 0.3s ease';
                                card.style.opacity = '1';
                            });
                        });
                    } else {
                        card.style.opacity = '0';
                        card.style.transition = 'opacity 0.2s ease';
                        setTimeout(function () {
                            card.classList.add('is-hidden');
                        }, 200);
                    }
                });
            });
        });
    }());

    /* ─────────────────────────────────────────────────────────────────────────
     * 4. CONTACT FORM VALIDATION + SUCCESS STATE
     * ───────────────────────────────────────────────────────────────────────── */
    (function initContactForm() {
        var form = document.getElementById('oryx-contact-form');
        var success = document.getElementById('oryx-contact-success');
        if (!form) return;

        function showError(input, msg) {
            input.classList.add('is-error');
            var err = input.parentElement.querySelector('.oryx-contact-form__error');
            if (err) err.textContent = msg;
        }
        function clearError(input) {
            input.classList.remove('is-error');
            var err = input.parentElement.querySelector('.oryx-contact-form__error');
            if (err) err.textContent = '';
        }

        // Clear errors on input
        form.querySelectorAll('input, textarea, select').forEach(function (el) {
            el.addEventListener('input', function () { clearError(el); });
        });

        function isValidEmail(v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v); }

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var valid = true;
            var name = form.querySelector('#cf-name');
            var email = form.querySelector('#cf-email');
            var message = form.querySelector('#cf-message');

            if (name && name.value.trim().length < 2) {
                var isRtl = document.dir === 'rtl';
                showError(name, isRtl ? 'الرجاء إدخال اسمك' : 'Please enter your name');
                valid = false;
            }
            if (email && !isValidEmail(email.value.trim())) {
                var isRtl = document.dir === 'rtl';
                showError(email, isRtl ? 'الرجاء إدخال بريد إلكتروني صحيح' : 'Please enter a valid email address');
                valid = false;
            }
            if (message && message.value.trim().length < 10) {
                var isRtl = document.dir === 'rtl';
                showError(message, isRtl ? 'الرجاء إدخال رسالتك' : 'Please tell us about your project (10+ characters)');
                valid = false;
            }

            if (valid) {
                form.style.opacity = '0';
                form.style.transition = 'opacity 0.3s ease';
                setTimeout(function () {
                    form.style.display = 'none';
                    if (success) {
                        success.hidden = false;
                        success.style.opacity = '0';
                        requestAnimationFrame(function () {
                            success.style.transition = 'opacity 0.4s ease';
                            success.style.opacity = '1';
                        });
                    }
                }, 300);
            }
        });

        // RTL: swap labels/placeholders when dir="rtl"
        if (document.dir === 'rtl') {
            form.querySelectorAll('[data-ar-label]').forEach(function (el) {
                var label = document.querySelector('label[for="' + el.id + '"]');
                if (label && el.dataset.arLabel) {
                    label.childNodes[0].textContent = el.dataset.arLabel + ' ';
                }
            });
            form.querySelectorAll('[data-ar-placeholder]').forEach(function (el) {
                el.placeholder = el.dataset.arPlaceholder;
            });
        }
    }());

    /* ─────────────────────────────────────────────────────────────────────────
     * 5. COMPARISON TABLE EXPAND / COLLAPSE
     * ───────────────────────────────────────────────────────────────────────── */
    (function initComparisonTable() {
        var toggle = document.getElementById('comparison-toggle');
        var table = document.getElementById('comparison-table');
        if (!toggle || !table) return;

        table.style.maxHeight = '0';
        table.style.overflow = 'hidden';
        table.style.transition = 'max-height 0.5s ease';

        toggle.addEventListener('click', function () {
            var isOpen = toggle.getAttribute('aria-expanded') === 'true';
            if (isOpen) {
                toggle.setAttribute('aria-expanded', 'false');
                table.setAttribute('aria-hidden', 'true');
                table.style.maxHeight = '0';
            } else {
                toggle.setAttribute('aria-expanded', 'true');
                table.setAttribute('aria-hidden', 'false');
                table.style.maxHeight = table.scrollHeight + 'px';
            }
        });
    }());

}); // end DOMContentLoaded
