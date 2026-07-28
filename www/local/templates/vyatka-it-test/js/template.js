(function () {
    function initMenu() {
        const toggle = document.querySelector('[data-menu-toggle]');
        const nav = document.getElementById('site-nav');

        if (!toggle || !nav) {
            return;
        }

        toggle.addEventListener('click', () => {
            const isOpen = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!isOpen));
            nav.classList.toggle('is-open', !isOpen);
            document.documentElement.classList.toggle('has-open-menu', !isOpen);
        });
    }

    function setInputFiles(input, files) {
        const data = new DataTransfer();

        files.forEach((file) => data.items.add(file));
        input.files = data.files;
    }

    function getFileKey(file) {
        return `${file.name}:${file.size}:${file.lastModified}`;
    }

    function getFileType(file) {
        const extension = file.name.split('.').pop().toLowerCase();

        if (extension === 'pdf') {
            return 'pdf';
        }

        if (extension === 'doc' || extension === 'docx') {
            return 'doc';
        }

        if (extension === 'xls' || extension === 'xlsx') {
            return 'xls';
        }

        if (extension === 'txt') {
            return 'txt';
        }

        return 'file';
    }

    function renderFileList(field, input, list) {
        const files = Array.from(input.files || []);

        list.replaceChildren();

        files.forEach((file, index) => {
            const item = document.createElement('li');
            const fileInfo = document.createElement('span');
            const icon = document.createElement('span');
            const name = document.createElement('span');
            const remove = document.createElement('button');

            item.className = 'form-file__item';
            fileInfo.className = 'form-file__item-file';
            icon.className = `form-file__item-icon form-file__item-icon--${getFileType(file)}`;
            icon.setAttribute('aria-hidden', 'true');
            name.className = 'form-file__item-name';
            name.textContent = file.name;
            remove.className = 'form-file__remove';
            remove.type = 'button';
            remove.setAttribute('aria-label', `Удалить файл ${file.name}`);
            remove.dataset.fileRemove = String(index);

            fileInfo.append(icon, name);
            item.append(fileInfo, remove);
            list.append(item);
        });

        field.classList.toggle('has-files', files.length > 0);
    }

    function getFieldErrorElement(form, control) {
        if (!control.name) {
            return null;
        }

        return form.querySelector(`[data-field-error="${CSS.escape(control.name)}"]`);
    }

    function setControlError(form, control, message) {
        const field = control.closest('.form-field') || control.closest('.modal-field') || control.closest('.form-consent') || control;
        const error = getFieldErrorElement(form, control);
        const hasError = message !== '';

        control.setAttribute('aria-invalid', String(hasError));
        field.classList.toggle('is-error', hasError);

        if (error) {
            error.textContent = message;

            if (hasError && error.id) {
                control.setAttribute('aria-describedby', error.id);
            } else {
                control.removeAttribute('aria-describedby');
            }
        }
    }

    function validateTextControl(form, control) {
        const value = control.value.trim();
        let message = '';

        if (control.required && value === '') {
            message = control.dataset.requiredMessage || 'Заполните поле.';
        } else if (control.type === 'email' && value !== '' && !control.checkValidity()) {
            message = 'Укажите корректный e-mail.';
        } else if (control.minLength > 0 && value !== '' && value.length < control.minLength) {
            message = control.dataset.minlengthMessage || 'Значение слишком короткое.';
        }

        setControlError(form, control, message);

        return message === '';
    }

    function validateConsent(form, control) {
        const message = control.required && !control.checked ? 'Подтвердите согласие на обработку персональных данных.' : '';

        setControlError(form, control, message);
        form.classList.toggle('has-consent-error', message !== '');

        return message === '';
    }

    function validateFiles(form, input) {
        const files = Array.from(input.files || []);
        const maxCount = Number(input.dataset.fileMaxCount || 0);
        const maxSize = Number(input.dataset.fileMaxSize || 0);
        const extensions = (input.dataset.fileExtensions || '')
            .split(',')
            .map((extension) => extension.trim().toLowerCase())
            .filter(Boolean);
        let message = '';

        if (maxCount > 0 && files.length > maxCount) {
            message = `Можно прикрепить не больше ${maxCount} файлов.`;
        }

        if (message === '') {
            const oversized = files.find((file) => maxSize > 0 && file.size > maxSize);

            if (oversized) {
                message = `Файл ${oversized.name} больше 50 МБ.`;
            }
        }

        if (message === '' && extensions.length > 0) {
            const unsupported = files.find((file) => {
                const extension = file.name.split('.').pop().toLowerCase();

                return !extensions.includes(extension);
            });

            if (unsupported) {
                message = `Файл ${unsupported.name} имеет неподдерживаемый формат.`;
            }
        }

        setControlError(form, input, message);

        return message === '';
    }

    function validateFeedbackForm(form, focusInvalid) {
        const controls = Array.from(form.querySelectorAll('.form-control:not(.captcha-field__input), .captcha-field__input, .modal-field__control'));
        const consent = form.querySelector('.form-consent__input');
        const fileInput = form.querySelector('[data-file-input]');
        const results = [];

        controls.forEach((control) => results.push(validateTextControl(form, control)));

        if (consent) {
            results.push(validateConsent(form, consent));
        }

        if (fileInput) {
            results.push(validateFiles(form, fileInput));
        }

        if (focusInvalid) {
            const invalid = form.querySelector('[aria-invalid="true"]');

            if (invalid) {
                invalid.focus({ preventScroll: true });
                invalid.scrollIntoView({ block: 'center', behavior: 'smooth' });
            }
        }

        return results.every(Boolean);
    }

    function showFeedbackMessage(form, message, isSuccess) {
        const container = form.closest('.contact-feedback, .site-modal-feedback');

        if (!container) {
            return;
        }

        container.querySelectorAll(':scope > .form-message').forEach((item) => item.remove());

        const notice = document.createElement('div');
        notice.className = `form-message form-message--${isSuccess ? 'success' : 'error'}`;
        notice.setAttribute('role', isSuccess ? 'status' : 'alert');
        notice.tabIndex = -1;
        notice.textContent = message;
        container.prepend(notice);
        notice.focus({ preventScroll: true });

        if (isSuccess && form.classList.contains('site-modal-form')) {
            form.hidden = true;
        }
    }

    function applyServerFieldErrors(form, fieldErrors) {
        const fieldMap = {
            name: 'user_name',
            email: 'user_email',
            phone: 'user_phone',
            message: 'MESSAGE',
            files: 'feedback_files[]',
            captcha: 'captcha_word',
        };

        Object.entries(fieldErrors || {}).forEach(([field, messages]) => {
            const name = field === 'consent'
                ? form.querySelector('.form-consent__input')?.name
                : fieldMap[field];
            const control = name ? form.querySelector(`[name="${CSS.escape(name)}"]`) : null;

            if (control) {
                setControlError(form, control, Array.isArray(messages) ? messages[0] || '' : String(messages));
            }
        });
    }

    async function submitFeedbackForm(form) {
        const submit = form.querySelector('button[type="submit"], input[type="submit"]');
        const formData = new FormData(form);

        formData.set('feedback_ajax', 'Y');
        formData.set('submit', 'Y');

        if (submit) {
            submit.disabled = true;
            submit.setAttribute('aria-busy', 'true');
        }

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                credentials: 'same-origin',
            });
            const payload = await response.json();

            if (!response.ok || !payload.success) {
                applyServerFieldErrors(form, payload.fieldErrors);
                showFeedbackMessage(form, payload.message || 'Не удалось отправить форму.', false);
                return;
            }

            form.reset();
            showFeedbackMessage(form, payload.message || 'Спасибо, ваше сообщение принято.', true);
        } catch (error) {
            showFeedbackMessage(form, 'Не удалось отправить форму. Повторите попытку.', false);
        } finally {
            if (submit) {
                submit.disabled = false;
                submit.removeAttribute('aria-busy');
            }
        }
    }

    function initFeedbackValidation() {
        document.querySelectorAll('.contact-form, .site-modal-form').forEach((form) => {
            form.addEventListener('submit', async (event) => {
                if (!validateFeedbackForm(form, true)) {
                    event.preventDefault();
                    return;
                }

                if (form.dataset.feedbackAjax !== undefined && window.fetch && window.FormData) {
                    event.preventDefault();
                    await submitFeedbackForm(form);
                }
            });

            form.querySelectorAll('.form-control:not(.captcha-field__input), .captcha-field__input, .modal-field__control').forEach((control) => {
                control.addEventListener('input', () => validateTextControl(form, control));
                control.addEventListener('blur', () => validateTextControl(form, control));
            });

            const consent = form.querySelector('.form-consent__input');
            if (consent) {
                consent.addEventListener('change', () => validateConsent(form, consent));
            }

            const fileInput = form.querySelector('[data-file-input]');
            if (fileInput) {
                fileInput.addEventListener('change', () => validateFiles(form, fileInput));
            }
        });
    }

    function initFileInputs() {
        document.querySelectorAll('[data-file-field]').forEach((field) => {
            const input = field.querySelector('[data-file-input]');
            const list = field.querySelector('[data-file-list]');

            if (!input || !list) {
                return;
            }

            let selectedFiles = [];

            input.addEventListener('change', () => {
                const knownFiles = new Set(selectedFiles.map(getFileKey));

                Array.from(input.files || []).forEach((file) => {
                    const key = getFileKey(file);

                    if (!knownFiles.has(key)) {
                        selectedFiles.push(file);
                        knownFiles.add(key);
                    }
                });

                setInputFiles(input, selectedFiles);
                renderFileList(field, input, list);
            });
            list.addEventListener('click', (event) => {
                const button = event.target.closest('[data-file-remove]');

                if (!button) {
                    return;
                }

                const removeIndex = Number(button.dataset.fileRemove);
                selectedFiles = selectedFiles.filter((_, index) => index !== removeIndex);
                setInputFiles(input, selectedFiles);
                renderFileList(field, input, list);
            });
        });
    }

    function initSliders() {
        document.querySelectorAll('[data-slider]').forEach((slider) => {
            const viewport = slider.querySelector('[data-slider-viewport]');
            const track = slider.querySelector('[data-slider-track]');
            const prev = slider.querySelector('[data-slider-prev]');
            const next = slider.querySelector('[data-slider-next]');
            const autoplayDelay = Number(slider.dataset.sliderAutoplay || 0);
            const loop = slider.hasAttribute('data-slider-loop');
            let autoplayId = 0;
            let hoverPaused = false;
            let focusPaused = false;
            let userPaused = false;

            if (!viewport || !track || !prev || !next) {
                return;
            }

            const getStep = () => {
                const firstItem = track.firstElementChild;
                const styles = getComputedStyle(track);
                const parsedGap = parseFloat(styles.columnGap || styles.gap || '0');
                const gap = Number.isFinite(parsedGap) ? parsedGap : 0;

                if (!firstItem) {
                    return viewport.clientWidth;
                }

                return firstItem.getBoundingClientRect().width + gap;
            };

            const update = () => {
                const maxScroll = Math.max(0, viewport.scrollWidth - viewport.clientWidth - 1);

                prev.disabled = !loop && viewport.scrollLeft <= 1;
                next.disabled = !loop && viewport.scrollLeft >= maxScroll;
            };

            const goPrev = () => {
                if (viewport.scrollLeft <= 1 && loop) {
                    viewport.scrollTo({ left: Math.max(0, viewport.scrollWidth - viewport.clientWidth), behavior: 'smooth' });
                    return;
                }

                viewport.scrollBy({ left: -getStep(), behavior: 'smooth' });
            };

            const goNext = () => {
                const maxScroll = Math.max(0, viewport.scrollWidth - viewport.clientWidth - 1);

                if (viewport.scrollLeft >= maxScroll) {
                    viewport.scrollTo({ left: 0, behavior: 'smooth' });
                    return;
                }

                viewport.scrollBy({ left: getStep(), behavior: 'smooth' });
            };

            const stopAutoplay = () => {
                if (autoplayId > 0) {
                    window.clearInterval(autoplayId);
                    autoplayId = 0;
                }
            };

            const startAutoplay = () => {
                if (
                    autoplayDelay <= 0
                    || track.children.length <= 1
                    || hoverPaused
                    || focusPaused
                    || userPaused
                    || window.matchMedia('(prefers-reduced-motion: reduce)').matches
                ) {
                    return;
                }

                stopAutoplay();
                autoplayId = window.setInterval(goNext, autoplayDelay);
            };

            prev.addEventListener('click', () => {
                userPaused = true;
                stopAutoplay();
                goPrev();
            });

            next.addEventListener('click', () => {
                userPaused = true;
                stopAutoplay();
                goNext();
            });

            viewport.addEventListener('scroll', update, { passive: true });
            slider.addEventListener('mouseenter', () => {
                hoverPaused = true;
                stopAutoplay();
            });
            slider.addEventListener('mouseleave', () => {
                hoverPaused = false;
                startAutoplay();
            });
            slider.addEventListener('focusin', () => {
                focusPaused = true;
                stopAutoplay();
            });
            slider.addEventListener('focusout', () => {
                focusPaused = false;
                startAutoplay();
            });
            slider.addEventListener('pointerdown', () => {
                userPaused = true;
                stopAutoplay();
            });
            slider.addEventListener('touchstart', () => {
                userPaused = true;
                stopAutoplay();
            }, { passive: true });
            window.addEventListener('resize', update);
            update();
            startAutoplay();
        });
    }

    function initModals() {
        const modals = new Map();
        let activeModal = null;
        let previousFocus = null;

        document.querySelectorAll('[data-modal][id]').forEach((modal) => {
            modals.set(modal.id, modal);
        });

        if (modals.size === 0) {
            return;
        }

        const getFocusable = (modal) => Array.from(modal.querySelectorAll([
            'a[href]',
            'button:not([disabled])',
            'input:not([disabled])',
            'textarea:not([disabled])',
            'select:not([disabled])',
            '[tabindex]:not([tabindex="-1"])',
        ].join(','))).filter((element) => element.offsetParent !== null);

        const openModal = (modal, trigger) => {
            if (!modal || modal === activeModal) {
                return;
            }

            if (activeModal) {
                closeModal(activeModal, false);
            }

            previousFocus = trigger instanceof HTMLElement ? trigger : document.activeElement;
            activeModal = modal;
            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            document.documentElement.classList.add('has-open-modal');

            const dialog = modal.querySelector('.site-modal__dialog');
            const focusable = getFocusable(modal);
            const focusTarget = focusable[0] || dialog;

            window.setTimeout(() => focusTarget.focus({ preventScroll: true }), 0);
        };

        const closeModal = (modal = activeModal, restoreFocus = true) => {
            if (!modal) {
                return;
            }

            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');

            if (activeModal === modal) {
                activeModal = null;
                document.documentElement.classList.remove('has-open-modal');
            }

            if (restoreFocus && previousFocus instanceof HTMLElement) {
                previousFocus.focus({ preventScroll: true });
            }
        };

        document.addEventListener('click', (event) => {
            const opener = event.target.closest('[data-modal-open]');

            if (opener) {
                const modal = modals.get(opener.dataset.modalOpen);

                if (modal) {
                    event.preventDefault();
                    openModal(modal, opener);
                }

                return;
            }

            const closer = event.target.closest('[data-modal-close]');

            if (closer && activeModal && activeModal.contains(closer)) {
                event.preventDefault();
                closeModal();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (!activeModal) {
                return;
            }

            if (event.key === 'Escape') {
                event.preventDefault();
                closeModal();
                return;
            }

            if (event.key !== 'Tab') {
                return;
            }

            const focusable = getFocusable(activeModal);

            if (focusable.length === 0) {
                event.preventDefault();
                activeModal.querySelector('.site-modal__dialog').focus({ preventScroll: true });
                return;
            }

            const first = focusable[0];
            const last = focusable[focusable.length - 1];

            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        });

        const scheduleModal = (modal, delay, trigger = null) => {
            if (!modal || delay <= 0 || modal.dataset.modalTimerReady === 'true') {
                return;
            }

            modal.dataset.modalTimerReady = 'true';
            window.setTimeout(() => openModal(modal, trigger), delay);
        };

        const scheduleTrigger = (opener) => {
            if (opener.dataset.modalDelayReady === 'true') {
                return;
            }

            const delay = Number(opener.dataset.modalDelay || 0);
            const modal = modals.get(opener.dataset.modalOpen);

            if (!modal || delay <= 0) {
                return;
            }

            opener.dataset.modalDelayReady = 'true';
            window.setTimeout(() => openModal(modal, opener), delay);
        };

        const openHashModal = () => {
            if (window.location.hash.length <= 1) {
                return;
            }

            const modal = modals.get(window.location.hash.slice(1));

            if (modal) {
                openModal(modal);
            }
        };

        modals.forEach((modal) => {
            const delay = Number(modal.dataset.modalAutoOpen || 0);

            scheduleModal(modal, delay);
        });

        document.querySelectorAll('[data-modal-open][data-modal-delay]').forEach(scheduleTrigger);

        const observer = new MutationObserver((mutations) => {
            mutations.forEach((mutation) => {
                mutation.addedNodes.forEach((node) => {
                    if (!(node instanceof HTMLElement)) {
                        return;
                    }

                    if (node.matches('[data-modal][id]')) {
                        modals.set(node.id, node);
                        scheduleModal(node, Number(node.dataset.modalAutoOpen || 0));
                    }

                    if (node.matches('[data-modal-open][data-modal-delay]')) {
                        scheduleTrigger(node);
                    }

                    node.querySelectorAll('[data-modal][id]').forEach((modal) => {
                        modals.set(modal.id, modal);
                        scheduleModal(modal, Number(modal.dataset.modalAutoOpen || 0));
                    });
                    node.querySelectorAll('[data-modal-open][data-modal-delay]').forEach(scheduleTrigger);
                });
            });
        });

        observer.observe(document.body, { childList: true, subtree: true });
        window.addEventListener('hashchange', openHashModal);
        openHashModal();
    }

    function initCatalogControls() {
        document.querySelectorAll('[data-catalog-filter-panel]').forEach((panel) => {
            const toggle = document.querySelector('[data-catalog-filter-open]');
            const filterId = toggle?.getAttribute('aria-controls');
            const filter = filterId ? document.getElementById(filterId) : null;
            const closeButton = panel.querySelector('[data-catalog-filter-close]');

            if (!toggle || !filter || !panel.contains(filter) || !closeButton) {
                return;
            }

            panel.classList.add('is-mobile-filter');
            panel.setAttribute('aria-hidden', 'true');

            const close = () => {
                panel.classList.remove('is-open');
                panel.setAttribute('aria-hidden', 'true');
                toggle.setAttribute('aria-expanded', 'false');
                document.documentElement.classList.remove('is-catalog-filter-open');
                toggle.focus();
            };

            const open = () => {
                panel.classList.add('is-open');
                panel.setAttribute('aria-hidden', 'false');
                toggle.setAttribute('aria-expanded', 'true');
                document.documentElement.classList.add('is-catalog-filter-open');
                closeButton.focus();
            };

            toggle.addEventListener('click', open);
            closeButton.addEventListener('click', close);
            panel.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    close();
                }
            });
        });

        document.querySelectorAll('[data-price-range]').forEach((range) => {
            const min = Number(range.dataset.priceMin);
            const max = Number(range.dataset.priceMax);
            const fromInput = range.querySelector('[data-price-input="from"]');
            const toInput = range.querySelector('[data-price-input="to"]');
            const fromSlider = range.querySelector('[data-price-slider="from"]');
            const toSlider = range.querySelector('[data-price-slider="to"]');
            const fill = range.querySelector('[data-price-track] .catalog-filter__range-fill');

            if (!fromInput || !toInput || !fromSlider || !toSlider || !fill || max <= min) {
                return;
            }

            const clamp = (value) => Math.min(max, Math.max(min, value));
            const updateFill = (from, to) => {
                const rangeSize = max - min;
                fill.style.left = ((from - min) / rangeSize * 100) + '%';
                fill.style.width = ((to - from) / rangeSize * 100) + '%';
            };
            const updateFromSliders = () => {
                let from = clamp(Number(fromSlider.value));
                let to = clamp(Number(toSlider.value));

                if (from > to) {
                    to = from;
                    toSlider.value = String(to);
                }

                fromInput.value = String(from);
                toInput.value = String(to);
                updateFill(from, to);
            };
            const updateFromInputs = () => {
                const fromValue = fromInput.value === '' ? min : clamp(Number(fromInput.value));
                const toValue = toInput.value === '' ? max : clamp(Number(toInput.value));
                const from = Math.min(fromValue, toValue);
                const to = Math.max(fromValue, toValue);

                fromSlider.value = String(from);
                toSlider.value = String(to);
                updateFill(from, to);
            };

            fromSlider.addEventListener('input', updateFromSliders);
            toSlider.addEventListener('input', updateFromSliders);
            fromInput.addEventListener('input', updateFromInputs);
            toInput.addEventListener('input', updateFromInputs);
            updateFromInputs();
        });

        document.querySelectorAll('[data-filter-show-more]').forEach((button) => {
            button.addEventListener('click', () => {
                const group = button.closest('.catalog-filter__group');

                if (!group) {
                    return;
                }

                const expanded = group.classList.toggle('is-filter-expanded');
                button.textContent = expanded ? 'Скрыть' : 'Показать все';
            });
        });

        document.querySelectorAll('.catalog-quantity, .home-product-card__quantity, .product-page__quantity').forEach((quantity) => {
            const output = quantity.querySelector('output');
            const minus = quantity.querySelector('[data-quantity-minus]');
            const plus = quantity.querySelector('[data-quantity-plus]');

            if (!output || !minus || !plus) {
                return;
            }

            const update = (value) => {
                output.value = String(value);
                output.textContent = String(value);
            };

            minus.addEventListener('click', () => update(Math.max(1, Number(output.value || output.textContent) - 1)));
            plus.addEventListener('click', () => update(Number(output.value || output.textContent) + 1));
            update(1);
        });

        document.querySelectorAll('[data-cart-add]').forEach((button) => {
            button.addEventListener('click', async () => {
                if (button.disabled || button.dataset.cartBusy === 'true') {
                    return;
                }

                const card = button.closest('[data-product-card]');
                const output = card?.querySelector('output');
                const productId = card?.dataset.productId;
                const endpoint = button.dataset.cartEndpoint;
                const quantity = Math.max(1, Number(output?.value || output?.textContent || 1));

                if (!productId || !endpoint) {
                    return;
                }

                button.dataset.cartBusy = 'true';
                button.disabled = true;

                try {
                    const formData = new FormData();
                    formData.set('product_id', productId);
                    formData.set('quantity', String(quantity));
                    const sessid = typeof BX !== 'undefined' && typeof BX.bitrix_sessid === 'function'
                        ? BX.bitrix_sessid()
                        : '';

                    if (!sessid) {
                        throw new Error('Не удалось получить идентификатор сессии.');
                    }

                    formData.set('sessid', sessid);
                    const response = await fetch(endpoint, {
                        method: 'POST',
                        body: formData,
                        credentials: 'same-origin',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-Bitrix-Csrf-Token': sessid,
                        },
                    });
                    const result = await response.json();

                    if (!response.ok || result.status !== 'success') {
                        throw new Error(result.message || 'Не удалось добавить товар.');
                    }

                    button.classList.add('is-added');
                    const label = button.querySelector('span');
                    if (label) {
                        label.textContent = 'В корзине';
                    }

                    const basketCount = Number(result.basket_count || 0);
                    const basketBadge = document.querySelector('[data-basket-count]');

                    if (basketBadge) {
                        basketBadge.textContent = basketCount > 0 ? String(basketCount) : '';
                        basketBadge.classList.toggle('is-empty', basketCount < 1);
                        basketBadge.setAttribute('aria-hidden', basketCount > 0 ? 'false' : 'true');
                    }

                } catch (error) {
                    button.removeAttribute('aria-busy');
                    button.classList.add('is-error');
                    const label = button.querySelector('span');
                    if (label) {
                        label.textContent = error.message;
                    }
                } finally {
                    button.dataset.cartBusy = 'false';
                    button.disabled = false;
                }
            });
        });
    }

    function initBasketCount() {
        const badge = document.querySelector('[data-basket-count]');
        const endpoint = badge?.dataset.basketCountEndpoint;

        if (!badge || !endpoint) {
            return;
        }

        const render = (count) => {
            const quantity = Math.max(0, Number(count) || 0);
            badge.textContent = quantity > 0 ? String(quantity) : '';
            badge.classList.toggle('is-empty', quantity < 1);
            badge.setAttribute('aria-hidden', quantity > 0 ? 'false' : 'true');
        };

        const refresh = async () => {
            try {
                const response = await fetch(endpoint, {
                    credentials: 'same-origin',
                    cache: 'no-store',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                });
                const result = await response.json();

                if (response.ok && result.status === 'success') {
                    render(result.basket_count);
                }
            } catch {
                // The counter remains in its last known state when the request fails.
            }
        };

        refresh();

        if (typeof BX !== 'undefined' && typeof BX.addCustomEvent === 'function') {
            BX.addCustomEvent(window, 'OnBasketChange', refresh);
        }
    }

    function init() {
        initMenu();
        initFileInputs();
        initFeedbackValidation();
        initSliders();
        initModals();
        initCatalogControls();
        initBasketCount();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init, { once: true });
    } else {
        init();
    }
})();
