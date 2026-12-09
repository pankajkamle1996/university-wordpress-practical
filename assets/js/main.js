(function () {
    'use strict';

    /* ---------------------------------------------------------------------
     * Mobile navigation
     * ------------------------------------------------------------------- */
    var menuButton = document.querySelector('.menu-toggle');
    var navigation = document.querySelector('#primary-navigation');

    if (menuButton && navigation) {
        menuButton.addEventListener('click', function () {
            var isExpanded = menuButton.getAttribute('aria-expanded') === 'true';
            menuButton.setAttribute('aria-expanded', String(!isExpanded));
            navigation.classList.toggle('is-open');
        });
    }

    /* ---------------------------------------------------------------------
     * Hero slider
     * ------------------------------------------------------------------- */
    var hero = document.querySelector('[data-hero]');

    if (hero) {
        var slides = hero.querySelectorAll('.hero__slide');
        var dots = hero.querySelectorAll('[data-hero-dot]');
        var current = 0;
        var timer = null;
        var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        var show = function (index) {
            current = (index + slides.length) % slides.length;

            slides.forEach(function (slide, i) {
                var active = i === current;
                slide.classList.toggle('is-active', active);
                if (active) {
                    slide.removeAttribute('aria-hidden');
                } else {
                    slide.setAttribute('aria-hidden', 'true');
                }
                var link = slide.querySelector('a');
                if (link) {
                    link.tabIndex = active ? 0 : -1;
                }
            });

            dots.forEach(function (dot, i) {
                var active = i === current;
                dot.classList.toggle('is-active', active);
                if (active) {
                    dot.setAttribute('aria-current', 'true');
                } else {
                    dot.removeAttribute('aria-current');
                }
            });
        };

        var stop = function () {
            if (timer) {
                window.clearInterval(timer);
                timer = null;
            }
        };

        var start = function () {
            stop();
            if (reduceMotion || slides.length < 2) {
                return;
            }
            timer = window.setInterval(function () {
                show(current + 1);
            }, 6500);
        };

        hero.querySelector('[data-hero-prev]').addEventListener('click', function () {
            show(current - 1);
            start();
        });
        hero.querySelector('[data-hero-next]').addEventListener('click', function () {
            show(current + 1);
            start();
        });
        dots.forEach(function (dot) {
            dot.addEventListener('click', function () {
                show(parseInt(dot.getAttribute('data-hero-dot'), 10));
                start();
            });
        });

        hero.addEventListener('mouseenter', stop);
        hero.addEventListener('mouseleave', start);
        hero.addEventListener('focusin', stop);
        hero.addEventListener('focusout', start);

        start();
    }

    /* ---------------------------------------------------------------------
     * Lead form popup
     * ------------------------------------------------------------------- */
    var modal = document.getElementById('lead-modal');
    var config = window.UniversityLead;

    if (!modal || !config) {
        return;
    }

    var dialog = modal.querySelector('.lead-modal__dialog');
    var form = modal.querySelector('#lead-form');
    var success = modal.querySelector('.lead-alert--success');
    var formError = modal.querySelector('.lead-alert--error');
    var submitButton = modal.querySelector('[data-lead-submit]');
    var level = form.elements.level;
    var programme = form.elements.programme;
    var country = form.elements.country;
    var city = form.elements.city;
    var phone = form.elements.phone;
    var DEFAULT_PHONE = '+91 ';
    var lastFocus = null;

    var setOptions = function (select, items, selectedValue) {
        select.innerHTML = '';
        var placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.textContent = config.i18n.select;
        select.appendChild(placeholder);

        items.forEach(function (item) {
            var option = document.createElement('option');
            option.value = item.value;
            option.textContent = item.label;
            select.appendChild(option);
        });

        select.disabled = items.length === 0;
        if (selectedValue) {
            select.value = String(selectedValue);
        }
    };

    var refreshProgrammes = function (selectedId) {
        var list = (config.programmes && config.programmes[level.value]) || [];
        setOptions(
            programme,
            list.map(function (p) {
                return { value: String(p.id), label: p.title };
            }),
            selectedId
        );
        programme.required = list.length > 0;
    };

    var refreshCities = function (selectedCity) {
        var list = (config.cities && config.cities[country.value]) || [];
        setOptions(
            city,
            list.map(function (name) {
                return { value: name, label: name };
            }),
            selectedCity
        );
    };

    var setFieldError = function (name, message) {
        var wrapper = form.querySelector('[data-field="' + name + '"]');
        if (!wrapper) {
            return;
        }
        var error = wrapper.querySelector('.lead-error');
        var input = wrapper.querySelector('input, select');
        wrapper.classList.toggle('has-error', Boolean(message));
        if (input) {
            if (message) {
                input.setAttribute('aria-invalid', 'true');
            } else {
                input.removeAttribute('aria-invalid');
            }
        }
        if (error) {
            error.textContent = message || '';
            error.hidden = !message;
        }
    };

    var clearErrors = function () {
        form.querySelectorAll('[data-field]').forEach(function (wrapper) {
            setFieldError(wrapper.getAttribute('data-field'), '');
        });
        formError.hidden = true;
        formError.textContent = '';
    };

    var resetForm = function () {
        form.reset();
        phone.value = DEFAULT_PHONE;
        refreshProgrammes();
        refreshCities();
        clearErrors();
        form.hidden = false;
        success.hidden = true;
        submitButton.disabled = false;
        submitButton.textContent = config.i18n.submit;
    };

    var focusable = function () {
        return Array.prototype.filter.call(
            dialog.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), select:not([disabled])'),
            function (el) {
                return el.offsetParent !== null && el.tabIndex !== -1;
            }
        );
    };

    var openModal = function (trigger) {
        lastFocus = document.activeElement;
        resetForm();

        if (trigger) {
            var preLevel = trigger.getAttribute('data-level');
            var preProgramme = trigger.getAttribute('data-programme');
            if (preLevel && config.programmes && config.programmes[preLevel]) {
                level.value = preLevel;
                refreshProgrammes(preProgramme);
            }
        }

        modal.hidden = false;
        document.body.classList.add('has-modal');
        dialog.focus();
    };

    var closeModal = function () {
        modal.hidden = true;
        document.body.classList.remove('has-modal');
        if (lastFocus && typeof lastFocus.focus === 'function') {
            lastFocus.focus();
        }
    };

    document.addEventListener('click', function (event) {
        var opener = event.target.closest('[data-open-lead]');
        if (opener) {
            event.preventDefault();
            openModal(opener);
            return;
        }
        if (event.target.closest('[data-close-lead]')) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (modal.hidden) {
            return;
        }
        if (event.key === 'Escape') {
            closeModal();
            return;
        }
        if (event.key === 'Tab') {
            var items = focusable();
            if (!items.length) {
                return;
            }
            var first = items[0];
            var last = items[items.length - 1];
            if (event.shiftKey && (document.activeElement === first || document.activeElement === dialog)) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }
    });

    level.addEventListener('change', function () {
        refreshProgrammes();
    });
    country.addEventListener('change', function () {
        refreshCities();
    });

    // Keep the +91 prefix in the phone field and only allow phone characters.
    phone.addEventListener('input', function () {
        phone.value = phone.value.replace(/[^0-9+\s-]/g, '');
    });

    form.addEventListener('input', function (event) {
        var wrapper = event.target.closest('[data-field]');
        if (wrapper) {
            setFieldError(wrapper.getAttribute('data-field'), '');
        }
    });

    var validate = function () {
        var valid = true;
        var firstInvalid = null;

        ['enquiring_as', 'level', 'programme', 'first_name', 'last_name', 'country', 'city', 'phone', 'email'].forEach(function (name) {
            var input = form.elements[name];
            var value = (input.value || '').trim();
            var message = '';

            if (input.required && !value) {
                message = config.i18n.required;
            } else if (name === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                message = config.i18n.email;
            } else if (name === 'phone' && !/^\+?[0-9][0-9\s-]{6,17}$/.test(value)) {
                message = config.i18n.phone;
            }

            setFieldError(name, message);
            if (message) {
                valid = false;
                if (!firstInvalid) {
                    firstInvalid = input;
                }
            }
        });

        if (firstInvalid) {
            firstInvalid.focus();
        }
        return valid;
    };

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        clearErrors();

        if (!validate()) {
            return;
        }

        var body = new FormData(form);
        body.append('action', 'university_submit_lead');
        body.append('nonce', config.nonce);

        submitButton.disabled = true;
        submitButton.textContent = config.i18n.sending;

        fetch(config.ajaxUrl, { method: 'POST', credentials: 'same-origin', body: body })
            .then(function (response) {
                return response.json();
            })
            .then(function (result) {
                if (result && result.success) {
                    form.hidden = true;
                    success.hidden = false;
                    success.focus();
                    return;
                }

                var data = (result && result.data) || {};
                if (data.fields) {
                    Object.keys(data.fields).forEach(function (name) {
                        setFieldError(name, data.fields[name]);
                    });
                }
                formError.textContent = data.message || config.i18n.generic;
                formError.hidden = false;
                submitButton.disabled = false;
                submitButton.textContent = config.i18n.submit;
            })
            .catch(function () {
                formError.textContent = config.i18n.generic;
                formError.hidden = false;
                submitButton.disabled = false;
                submitButton.textContent = config.i18n.submit;
            });
    });
})();
