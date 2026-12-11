(function (global) {
    'use strict';

    if (global.LandlyModal) {
        return;
    }

    const STYLE_ID = 'landly-unified-modal-styles';

    function injectStyles() {
        if (document.getElementById(STYLE_ID)) {
            return;
        }

        const style = document.createElement('style');
        style.id = STYLE_ID;
        style.textContent = `
            .landly-modal-backdrop {
                position: fixed;
                inset: 0;
                z-index: 9999;
                background: rgba(17, 24, 39, 0.52);
                backdrop-filter: blur(4px);
                -webkit-backdrop-filter: blur(4px);
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 16px;
                opacity: 0;
                transition: opacity 0.16s ease;
                font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            }
            .landly-modal-backdrop.is-open {
                opacity: 1;
            }
            .landly-modal-card {
                background: #ffffff;
                border-radius: 16px;
                max-width: 448px;
                width: 100%;
                padding: 26px 28px;
                box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.28);
                border: 1px solid #f3f4f6;
                text-align: center;
                transform: scale(0.96) translateY(6px);
                transition: transform 0.18s ease;
                color: #111827;
            }
            .landly-modal-backdrop.is-open .landly-modal-card {
                transform: scale(1) translateY(0);
            }
            .landly-modal-icon {
                width: 56px;
                height: 56px;
                border-radius: 9999px;
                margin: 0 auto 16px;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .landly-modal-icon.is-verify {
                background: #ecfdf5;
                color: #047857;
            }
            .landly-modal-icon.is-danger {
                background: #fef2f2;
                color: #dc2626;
            }
            .landly-modal-icon.is-warning {
                background: #fffbeb;
                color: #d97706;
            }
            .landly-modal-title {
                margin: 0 0 8px;
                font-size: 1.25rem;
                font-weight: 700;
                color: #111827;
                line-height: 1.3;
            }
            .landly-modal-message {
                margin: 0;
                font-size: 0.9rem;
                color: #4b5563;
                line-height: 1.55;
            }
            .landly-modal-notice {
                margin-top: 16px;
                background: #f9fafb;
                border: 1px solid #e5e7eb;
                border-radius: 12px;
                padding: 12px 14px;
                font-size: 0.78rem;
                color: #4b5563;
                display: flex;
                align-items: flex-start;
                gap: 8px;
                text-align: left;
                line-height: 1.45;
            }
            .landly-modal-notice-icon {
                flex-shrink: 0;
                color: #6b7280;
                margin-top: 1px;
            }
            .landly-modal-actions {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
                margin-top: 24px;
            }
            .landly-modal-actions.is-single {
                grid-template-columns: minmax(0, 1fr);
            }
            .landly-modal-btn {
                width: 100%;
                padding: 11px 16px;
                border-radius: 10px;
                font-size: 0.88rem;
                font-weight: 600;
                cursor: pointer;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                transition: background-color 0.15s ease, border-color 0.15s ease, opacity 0.15s ease;
            }
            .landly-modal-btn:disabled {
                opacity: 0.65;
                cursor: not-allowed;
            }
            .landly-modal-btn-cancel {
                background: #ffffff;
                color: #374151;
                border: 1px solid #d1d5db;
            }
            .landly-modal-btn-cancel:hover:not(:disabled) {
                background: #f9fafb;
                border-color: #9ca3af;
            }
            .landly-modal-btn-confirm {
                border: none;
                color: #ffffff;
            }
            .landly-modal-btn-confirm.is-verify {
                background: #065f46;
            }
            .landly-modal-btn-confirm.is-verify:hover:not(:disabled) {
                background: #047857;
            }
            .landly-modal-btn-confirm.is-danger {
                background: #dc2626;
            }
            .landly-modal-btn-confirm.is-danger:hover:not(:disabled) {
                background: #b91c1c;
            }
            .landly-modal-btn-confirm.is-warning {
                background: #d97706;
            }
            .landly-modal-btn-confirm.is-warning:hover:not(:disabled) {
                background: #b45309;
            }
            .landly-modal-spinner {
                width: 16px;
                height: 16px;
                border: 2px solid rgba(255, 255, 255, 0.35);
                border-top-color: #ffffff;
                border-radius: 9999px;
                animation: landlyModalSpin 0.7s linear infinite;
            }
            @keyframes landlyModalSpin {
                to { transform: rotate(360deg); }
            }
        `;
        document.head.appendChild(style);
    }

    function getVariantIcon(variant) {
        if (variant === 'danger') {
            return `<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>`;
        }
        if (variant === 'warning') {
            return `<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>`;
        }
        // Default: verify (shield-check)
        return `<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="m9 12 2 2 4-4"></path></svg>`;
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, (ch) => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;',
        })[ch]);
    }

    function openModal(options = {}) {
        injectStyles();

        const variant = ['verify', 'danger', 'warning'].includes(options.variant) ? options.variant : 'verify';
        const title = options.title || 'Confirm Action';
        const message = options.message || '';
        const notice = options.notice || '';
        const confirmText = options.confirmText || 'Confirm';
        const cancelText = options.cancelText || 'Cancel';
        const showCancel = options.showCancel !== false;
        const onConfirm = typeof options.onConfirm === 'function' ? options.onConfirm : null;

        return new Promise((resolve) => {
            const backdrop = document.createElement('div');
            backdrop.className = 'landly-modal-backdrop';
            backdrop.setAttribute('role', 'dialog');
            backdrop.setAttribute('aria-modal', 'true');
            backdrop.setAttribute('aria-labelledby', 'landlyModalTitle');

            const noticeHtml = notice
                ? `<div class="landly-modal-notice">
                        <span class="landly-modal-notice-icon" aria-hidden="true">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                        </span>
                        <span>${escapeHtml(notice)}</span>
                   </div>`
                : '';

            backdrop.innerHTML = `
                <div class="landly-modal-card">
                    <div class="landly-modal-icon is-${variant}" aria-hidden="true">
                        ${getVariantIcon(variant)}
                    </div>
                    <h3 class="landly-modal-title" id="landlyModalTitle">${escapeHtml(title)}</h3>
                    <p class="landly-modal-message">${escapeHtml(message)}</p>
                    ${noticeHtml}
                    <div class="landly-modal-actions${showCancel ? '' : ' is-single'}">
                        ${showCancel ? `<button type="button" class="landly-modal-btn landly-modal-btn-cancel" data-landly-cancel>${escapeHtml(cancelText)}</button>` : ''}
                        <button type="button" class="landly-modal-btn landly-modal-btn-confirm is-${variant}" data-landly-confirm>${escapeHtml(confirmText)}</button>
                    </div>
                </div>
            `;

            document.body.appendChild(backdrop);
            requestAnimationFrame(() => backdrop.classList.add('is-open'));

            const confirmBtn = backdrop.querySelector('[data-landly-confirm]');
            const cancelBtn = backdrop.querySelector('[data-landly-cancel]');
            let busy = false;

            function cleanup(result) {
                document.removeEventListener('keydown', handleKeyDown);
                backdrop.classList.remove('is-open');
                setTimeout(() => {
                    backdrop.remove();
                }, 160);
                resolve(result);
            }

            function handleKeyDown(event) {
                if (event.key === 'Escape' && !busy && showCancel) {
                    cleanup(false);
                }
            }

            document.addEventListener('keydown', handleKeyDown);

            backdrop.addEventListener('click', (event) => {
                if (event.target === backdrop && !busy && showCancel) {
                    cleanup(false);
                }
            });

            cancelBtn?.addEventListener('click', () => {
                if (!busy) {
                    cleanup(false);
                }
            });

            confirmBtn?.addEventListener('click', async () => {
                if (busy) {
                    return;
                }

                if (!onConfirm) {
                    cleanup(true);
                    return;
                }

                busy = true;
                if (cancelBtn) {
                    cancelBtn.disabled = true;
                }
                confirmBtn.disabled = true;
                confirmBtn.innerHTML = `<span class="landly-modal-spinner" aria-hidden="true"></span><span>Processing...</span>`;

                try {
                    const result = await onConfirm();
                    cleanup(result !== false);
                } catch (err) {
                    busy = false;
                    if (cancelBtn) {
                        cancelBtn.disabled = false;
                    }
                    confirmBtn.disabled = false;
                    confirmBtn.textContent = confirmText;
                    console.error('LandlyModal confirm error:', err);
                }
            });

            confirmBtn?.focus();
        });
    }

    global.LandlyModal = {
        confirm(options = {}) {
            return openModal({ ...options, showCancel: true });
        },
        alert(options = {}) {
            return openModal({
                ...options,
                showCancel: false,
                confirmText: options.confirmText || 'OK',
            });
        },
    };
})(window);
