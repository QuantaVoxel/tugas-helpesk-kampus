document.addEventListener('DOMContentLoaded', () => {
    initSidebarDrawer();
    initFlashToasts();
    initConfirmModal();
    initLoadingSubmitGuards();
    initPasswordToggles();
});

function initSidebarDrawer() {
    const sidebar = document.querySelector('[data-sidebar]');
    const backdrop = document.querySelector('[data-sidebar-backdrop]');
    const toggleBtn = document.querySelector('[data-sidebar-toggle]');
    const closeBtn = document.querySelector('[data-sidebar-close]');

    if (!sidebar || !toggleBtn) {
        return;
    }

    const openDrawer = () => {
        sidebar.classList.remove('-translate-x-full');
        if (backdrop) {
            backdrop.classList.remove('hidden');
        }
        toggleBtn.setAttribute('aria-expanded', 'true');
        document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
        if (closeBtn) {
            closeBtn.focus();
        }
    };

    const closeDrawer = ({ restoreFocus = false } = {}) => {
        sidebar.classList.add('-translate-x-full');
        if (backdrop) {
            backdrop.classList.add('hidden');
        }
        toggleBtn.setAttribute('aria-expanded', 'false');
        document.body.classList.remove('overflow-hidden', 'lg:overflow-auto');
        if (restoreFocus) {
            toggleBtn.focus();
        }
    };

    toggleBtn.addEventListener('click', () => {
        const isOpen = toggleBtn.getAttribute('aria-expanded') === 'true';
        if (isOpen) {
            closeDrawer({ restoreFocus: true });
        } else {
            openDrawer();
        }
    });

    if (closeBtn) {
        closeBtn.addEventListener('click', () => closeDrawer({ restoreFocus: true }));
    }

    if (backdrop) {
        backdrop.addEventListener('click', () => closeDrawer({ restoreFocus: true }));
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && toggleBtn.getAttribute('aria-expanded') === 'true') {
            closeDrawer({ restoreFocus: true });
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024 && toggleBtn.getAttribute('aria-expanded') === 'true') {
            closeDrawer();
        }
    });
}

function initFlashToasts() {
    const toasts = document.querySelectorAll('[data-flash-toast]');

    toasts.forEach((toast) => {
        const dismissBtn = toast.querySelector('[data-toast-dismiss]');
        let timeoutId = null;

        const dismiss = () => {
            if (timeoutId) {
                clearTimeout(timeoutId);
            }
            toast.classList.add('opacity-0', '-translate-y-1');
            window.setTimeout(() => {
                toast.remove();
            }, 200);
        };

        const scheduleDismiss = () => {
            timeoutId = window.setTimeout(dismiss, 6000);
        };

        if (dismissBtn) {
            dismissBtn.addEventListener('click', dismiss);
        }

        toast.addEventListener('mouseenter', () => {
            if (timeoutId) {
                clearTimeout(timeoutId);
            }
        });
        toast.addEventListener('mouseleave', scheduleDismiss);
        toast.addEventListener('focusin', () => {
            if (timeoutId) {
                clearTimeout(timeoutId);
            }
        });

        scheduleDismiss();
    });
}

function initConfirmModal() {
    const modal = document.querySelector('[data-confirm-modal]');
    if (!modal) {
        return;
    }

    const backdrop = modal.querySelector('[data-confirm-backdrop]');
    const titleEl = modal.querySelector('[data-confirm-title]');
    const messageEl = modal.querySelector('[data-confirm-message]');
    const iconEl = modal.querySelector('[data-confirm-icon]');
    const cancelBtn = modal.querySelector('[data-confirm-cancel]');
    const acceptBtn = modal.querySelector('[data-confirm-accept]');

    let pendingForm = null;
    let lastFocusedEl = null;

    const variantClasses = {
        danger: {
            icon: 'bg-rose-50 text-rose-600',
            accept: 'bg-rose-600 hover:bg-rose-700 focus-visible:ring-rose-500',
        },
        warning: {
            icon: 'bg-amber-50 text-amber-600',
            accept: 'bg-amber-600 hover:bg-amber-700 focus-visible:ring-amber-500',
        },
        primary: {
            icon: 'bg-blue-50 text-blue-600',
            accept: 'bg-[#1652e8] hover:bg-[#1244c4] focus-visible:ring-blue-500',
        },
    };

    const getFocusable = () =>
        Array.from(
            modal.querySelectorAll('button:not([disabled]), [href], input, select, textarea, [tabindex]:not([tabindex="-1"])')
        );

    const applyVariant = (variant) => {
        const selected = variantClasses[variant] || variantClasses.danger;
        if (iconEl) {
            iconEl.className = `flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl ${selected.icon}`;
        }
        if (acceptBtn) {
            acceptBtn.className = `inline-flex cursor-pointer items-center justify-center rounded-xl px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60 ${selected.accept}`;
        }
    };

    const closeModal = () => {
        modal.hidden = true;
        document.body.classList.remove('overflow-hidden');
        pendingForm = null;

        if (acceptBtn) {
            acceptBtn.disabled = false;
        }
        if (lastFocusedEl && typeof lastFocusedEl.focus === 'function') {
            lastFocusedEl.focus();
        }
        lastFocusedEl = null;
    };

    const openModal = ({ form, title, message, confirmLabel, variant }) => {
        pendingForm = form;
        lastFocusedEl = document.activeElement;

        if (titleEl) {
            titleEl.textContent = title || 'Konfirmasi tindakan';
        }
        if (messageEl) {
            messageEl.textContent = message || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
        }
        if (acceptBtn) {
            acceptBtn.textContent = confirmLabel || 'Ya, Lanjutkan';
            acceptBtn.disabled = false;
        }

        applyVariant(variant || 'danger');

        modal.hidden = false;
        document.body.classList.add('overflow-hidden');

        if (cancelBtn) {
            cancelBtn.focus();
        }
    };

    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        if (!form.hasAttribute('data-confirm') || form.dataset.confirmed === 'true') {
            return;
        }

        event.preventDefault();
        openModal({
            form,
            title: form.dataset.confirmTitle,
            message: form.dataset.confirmMessage || form.dataset.confirm,
            confirmLabel: form.dataset.confirmButton,
            variant: form.dataset.confirmVariant,
        });
    });

    if (cancelBtn) {
        cancelBtn.addEventListener('click', closeModal);
    }

    if (backdrop) {
        backdrop.addEventListener('click', closeModal);
    }

    if (acceptBtn) {
        acceptBtn.addEventListener('click', () => {
            if (!pendingForm) {
                closeModal();
                return;
            }

            const formToSubmit = pendingForm;
            acceptBtn.disabled = true;
            formToSubmit.dataset.confirmed = 'true';
            modal.hidden = true;
            document.body.classList.remove('overflow-hidden');

            if (typeof formToSubmit.requestSubmit === 'function') {
                formToSubmit.requestSubmit();
            } else {
                formToSubmit.submit();
            }
        });
    }

    modal.addEventListener('keydown', (event) => {
        if (modal.hidden) {
            return;
        }

        if (event.key === 'Escape') {
            event.preventDefault();
            closeModal();
            return;
        }

        if (event.key === 'Tab') {
            const focusables = getFocusable();
            if (focusables.length === 0) {
                return;
            }

            const first = focusables[0];
            const last = focusables[focusables.length - 1];

            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }
    });
}

function initLoadingSubmitGuards() {
    document.addEventListener('submit', (event) => {
        if (event.defaultPrevented) {
            return;
        }

        const form = event.target;
        if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-loading-submit')) {
            return;
        }

        if (form.hasAttribute('data-confirm') && form.dataset.confirmed !== 'true') {
            return;
        }

        if (form.dataset.submitting === 'true') {
            event.preventDefault();
            return;
        }

        form.dataset.submitting = 'true';
        const submitBtn = form.querySelector('[data-submit-button], button[type="submit"]');
        if (!submitBtn) {
            return;
        }

        const loadingLabel = form.getAttribute('data-loading-submit') || 'Memproses...';
        submitBtn.disabled = true;
        submitBtn.setAttribute('aria-busy', 'true');

        const svgNS = 'http://www.w3.org/2000/svg';
        const spinner = document.createElementNS(svgNS, 'svg');
        spinner.setAttribute('class', 'h-4 w-4 animate-spin');
        spinner.setAttribute('viewBox', '0 0 24 24');
        spinner.setAttribute('fill', 'none');
        spinner.setAttribute('aria-hidden', 'true');

        const circle = document.createElementNS(svgNS, 'circle');
        circle.setAttribute('class', 'opacity-25');
        circle.setAttribute('cx', '12');
        circle.setAttribute('cy', '12');
        circle.setAttribute('r', '10');
        circle.setAttribute('stroke', 'currentColor');
        circle.setAttribute('stroke-width', '3');

        const path = document.createElementNS(svgNS, 'path');
        path.setAttribute('class', 'opacity-75');
        path.setAttribute('fill', 'currentColor');
        path.setAttribute('d', 'M4 12a8 8 0 0 1 8-8v3a5 5 0 0 0-5 5H4Z');

        spinner.append(circle, path);

        const textSpan = document.createElement('span');
        textSpan.textContent = loadingLabel;

        submitBtn.replaceChildren(spinner, textSpan);
    });
}

function initPasswordToggles() {
    document.querySelectorAll('[data-password-toggle]').forEach((btn) => {
        const targetId = btn.getAttribute('data-password-toggle');
        const input = targetId ? document.getElementById(targetId) : null;
        if (!input) {
            return;
        }

        const eyeOpen = btn.querySelector('[data-eye-open]');
        const eyeClosed = btn.querySelector('[data-eye-closed]');

        btn.addEventListener('click', () => {
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
            btn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');

            if (eyeOpen && eyeClosed) {
                eyeOpen.classList.toggle('hidden', isHidden);
                eyeClosed.classList.toggle('hidden', !isHidden);
            }
        });
    });
}
