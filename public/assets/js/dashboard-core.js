/* ==========================================================================
   E-Asfarm Dashboard Core JS
   CSRF Auto-Injector, Safe Double-Submit Guard, Sidebar Drawer, Toast & Confirm
   ========================================================================== */
(function () {
    'use strict';

    // 1. CSRF Auto-Injector (jQuery AJAX, fetch, & standard POST forms)
    var csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    var csrfName  = document.querySelector('meta[name="csrf-name"]')?.content || '';

    if (window.jQuery && csrfToken) {
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': csrfToken } });
    }

    if (window.fetch && csrfToken) {
        var origFetch = window.fetch;
        window.fetch = function (input, init) {
            init = init || {};
            var method = (init.method || 'GET').toUpperCase();
            if (method !== 'GET' && method !== 'HEAD') {
                init.headers = new Headers(init.headers || {});
                if (!init.headers.has('X-CSRF-TOKEN')) {
                    init.headers.set('X-CSRF-TOKEN', csrfToken);
                }
            }
            return origFetch(input, init);
        };
    }

    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (form && form.method && form.method.toLowerCase() === 'post' && csrfName && !form.querySelector('input[name="' + csrfName + '"]')) {
            var input = document.createElement('input');
            input.type  = 'hidden';
            input.name  = csrfName;
            input.value = csrfToken;
            form.appendChild(input);
        }
    }, true);

    // 2. Safe Global Double-Submit Guard (non-AJAX POST forms)
    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (e.defaultPrevented || !form || !form.method || form.method.toLowerCase() !== 'post') {
            return;
        }
        // Jangan kunci tombol jika validasi HTML5 gagal
        if (!form.noValidate && typeof form.checkValidity === 'function' && !form.checkValidity()) {
            return;
        }
        if (form.dataset.submitted === '1') {
            e.preventDefault();
            return;
        }
        form.dataset.submitted = '1';
        var btns = form.querySelectorAll('button[type="submit"], input[type="submit"]');
        btns.forEach(function (btn) {
            btn.disabled = true;
            if (btn.tagName === 'BUTTON' && !btn.dataset.noSpin) {
                btn.textContent = 'Memproses...';
            }
        });
    }, false);

    // 3. Global Toast Helper (Bootstrap 5 Toast)
    window.showToast = function (type, message, options) {
        if (!message) return;
        var container = document.getElementById('mzToastContainer');
        if (!container) return;

        var validTypes = ['success', 'error', 'warning', 'info'];
        var safeType   = validTypes.indexOf(type) !== -1 ? type : 'info';
        var delay      = (options && options.delay) ? options.delay : 4500;

        var titleMap = {
            success: 'Berhasil',
            error:   'Gagal',
            warning: 'Perhatian',
            info:    'Informasi'
        };

        var toastEl = document.createElement('div');
        toastEl.className = 'toast mz-toast mz-toast-' + safeType;
        toastEl.setAttribute('role', 'status');
        toastEl.setAttribute('aria-live', 'polite');
        toastEl.setAttribute('aria-atomic', 'true');

        var bodyWrap = document.createElement('div');
        bodyWrap.className = 'd-flex align-items-start justify-content-between p-3 gap-2';

        var textWrap = document.createElement('div');
        var titleEl  = document.createElement('div');
        titleEl.className   = 'fw-bold small mb-1';
        titleEl.textContent = titleMap[safeType];

        var msgEl = document.createElement('div');
        msgEl.className   = 'small text-secondary';
        msgEl.textContent = String(message);

        textWrap.appendChild(titleEl);
        textWrap.appendChild(msgEl);

        var closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'btn-close btn-sm flex-shrink-0';
        closeBtn.setAttribute('data-bs-dismiss', 'toast');
        closeBtn.setAttribute('aria-label', 'Tutup');

        bodyWrap.appendChild(textWrap);
        bodyWrap.appendChild(closeBtn);
        toastEl.appendChild(bodyWrap);
        container.appendChild(toastEl);

        if (window.bootstrap && window.bootstrap.Toast) {
            var toastObj = new window.bootstrap.Toast(toastEl, { delay: delay, autohide: true });
            toastEl.addEventListener('hidden.bs.toast', function () {
                toastEl.remove();
            });
            toastObj.show();
        } else {
            setTimeout(function () { toastEl.remove(); }, delay);
        }
    };

    // 4. Global Confirm Modal Helper (pengganti window.confirm)
    window.showConfirm = function (opts) {
        opts = opts || {};
        var modalEl = document.getElementById('mzConfirmModal');
        if (!modalEl || !window.bootstrap || !window.bootstrap.Modal) {
            if (window.confirm(opts.message || 'Lanjutkan tindakan ini?')) {
                if (typeof opts.onConfirm === 'function') opts.onConfirm();
            }
            return;
        }

        var titleEl   = document.getElementById('mzConfirmTitle');
        var msgEl     = document.getElementById('mzConfirmMessage');
        var okBtn     = document.getElementById('mzConfirmOk');
        var cancelBtn = document.getElementById('mzConfirmCancel');

        titleEl.textContent   = opts.title || 'Konfirmasi';
        msgEl.textContent     = opts.message || 'Apakah Anda yakin ingin melanjutkan?';
        cancelBtn.textContent = opts.cancelText || 'Batal';

        var variant = opts.variant || 'danger';
        okBtn.className   = 'btn btn-sm btn-' + variant;
        okBtn.textContent = opts.confirmText || 'Ya, Lanjutkan';
        okBtn.disabled    = false;

        var modal = window.bootstrap.Modal.getOrCreateInstance(modalEl);

        // Clone button untuk membersihkan listener lama
        var newOkBtn = okBtn.cloneNode(true);
        okBtn.parentNode.replaceChild(newOkBtn, okBtn);

        newOkBtn.addEventListener('click', function () {
            newOkBtn.disabled = true;
            newOkBtn.textContent = 'Memproses...';
            Promise.resolve(typeof opts.onConfirm === 'function' ? opts.onConfirm() : null)
                .finally(function () {
                    modal.hide();
                });
        });

        modal.show();
    };

    // 5. BS5 Modal Helpers (aman dengan atau tanpa jQuery)
    window.bsModalShow = function (selectorOrId) {
        var el = typeof selectorOrId === 'string'
            ? (document.getElementById(selectorOrId.replace(/^#/, '')) || document.querySelector(selectorOrId))
            : selectorOrId;
        if (el && window.bootstrap && window.bootstrap.Modal) {
            window.bootstrap.Modal.getOrCreateInstance(el).show();
        }
    };

    window.bsModalHide = function (selectorOrId) {
        var el = typeof selectorOrId === 'string'
            ? (document.getElementById(selectorOrId.replace(/^#/, '')) || document.querySelector(selectorOrId))
            : selectorOrId;
        if (el && window.bootstrap && window.bootstrap.Modal) {
            var inst = window.bootstrap.Modal.getInstance(el);
            if (inst) inst.hide();
        }
    };

    // 6. Sidebar Mobile Drawer & Submenu Toggle + BS4 Dismiss Fallback
    document.addEventListener('DOMContentLoaded', function () {
        var sidebar  = document.getElementById('mzSidebar');
        var backdrop = document.getElementById('mzBackdrop');
        var burger   = document.getElementById('mzBurgerBtn');
        var closeBtn = document.getElementById('mzSidebarClose');

        function setSidebarOpen(open) {
            if (!sidebar || !backdrop) return;
            sidebar.classList.toggle('open', open);
            backdrop.classList.toggle('open', open);
            document.body.style.overflow = open ? 'hidden' : '';
        }

        if (burger)   burger.addEventListener('click', function () { setSidebarOpen(true); });
        if (closeBtn) closeBtn.addEventListener('click', function () { setSidebarOpen(false); });
        if (backdrop) backdrop.addEventListener('click', function () { setSidebarOpen(false); });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                if (sidebar && sidebar.classList.contains('open')) {
                    setSidebarOpen(false);
                }
                if (bottomSheet && bottomSheet.classList.contains('open')) {
                    setSheetOpen(false);
                }
            }
        });

        // Mobile Bottom Sheet ("Lainnya")
        var moreBtn       = document.getElementById('mzMoreBtn');
        var bottomSheet   = document.getElementById('mzBottomSheet');
        var sheetBackdrop = document.getElementById('mzSheetBackdrop');
        var sheetClose    = document.getElementById('mzSheetClose');

        function setSheetOpen(open) {
            if (!bottomSheet || !sheetBackdrop) return;
            bottomSheet.classList.toggle('open', open);
            sheetBackdrop.classList.toggle('open', open);
            bottomSheet.setAttribute('aria-hidden', open ? 'false' : 'true');
            if (moreBtn) moreBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            document.body.style.overflow = open ? 'hidden' : '';
        }

        if (moreBtn) {
            moreBtn.addEventListener('click', function () {
                setSheetOpen(!(bottomSheet && bottomSheet.classList.contains('open')));
            });
        }
        if (sheetClose)    sheetClose.addEventListener('click', function () { setSheetOpen(false); });
        if (sheetBackdrop) sheetBackdrop.addEventListener('click', function () { setSheetOpen(false); });

        // Submenu accordion toggle
        document.querySelectorAll('.mz-nav-toggle').forEach(function (toggle) {
            toggle.addEventListener('click', function (e) {
                e.preventDefault();
                var group = toggle.closest('.mz-nav-group');
                if (group) group.classList.toggle('open');
            });
        });

        // Jembatan sementara: atribut BS4 data-dismiss="modal" / data-dismiss="alert" di halaman belum termigrasi
        document.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-dismiss="modal"]');
            if (btn) {
                var modalEl = btn.closest('.modal');
                if (modalEl) window.bsModalHide(modalEl);
            }
            var alertBtn = e.target.closest('[data-dismiss="alert"]');
            if (alertBtn) {
                var alertEl = alertBtn.closest('.alert');
                if (alertEl) alertEl.remove();
            }
            var modalTrigger = e.target.closest('[data-toggle="modal"]');
            if (modalTrigger) {
                var target = modalTrigger.getAttribute('data-target');
                if (target) {
                    e.preventDefault();
                    window.bsModalShow(target);
                }
            }
            var tabTrigger = e.target.closest('[data-toggle="tab"], [data-toggle="pill"]');
            if (tabTrigger && window.bootstrap && window.bootstrap.Tab) {
                e.preventDefault();
                window.bootstrap.Tab.getOrCreateInstance(tabTrigger).show();
            }
            var collapseTrigger = e.target.closest('[data-toggle="collapse"]');
            if (collapseTrigger && window.bootstrap && window.bootstrap.Collapse) {
                var cTarget = collapseTrigger.getAttribute('data-target') || collapseTrigger.getAttribute('href');
                if (cTarget && cTarget.startsWith('#')) {
                    var cEl = document.querySelector(cTarget);
                    if (cEl) {
                        e.preventDefault();
                        window.bootstrap.Collapse.getOrCreateInstance(cEl).toggle();
                    }
                }
            }
        });

        // 7. Universal Live Search (Debounce 350ms, tanpa tombol Cari) & Auto Filter
        function submitGetFormClean(form, focusInputName) {
            if (!form) return;
            var action = form.getAttribute('action') || window.location.pathname;
            var url    = new URL(action, window.location.origin);
            var fd     = new FormData(form);
            fd.forEach(function (val, key) {
                var str = String(val).trim();
                if (key === 'page' || key.indexOf('page_') === 0) return;
                if (str !== '') {
                    url.searchParams.set(key, str);
                }
            });
            if (focusInputName) {
                try { sessionStorage.setItem('mz_live_search_focus', focusInputName); } catch (err) {}
            }
            window.location.assign(url.toString());
        }

        var liveInputs = document.querySelectorAll('input[data-live-search]');
        liveInputs.forEach(function (input) {
            var form = input.closest('form');
            var timer = null;
            var lastVal = input.value;

            input.addEventListener('input', function () {
                if (input.value === lastVal) return;
                lastVal = input.value;
                clearTimeout(timer);
                timer = setTimeout(function () {
                    submitGetFormClean(form, input.name || 'q');
                }, 380);
            });

            input.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    clearTimeout(timer);
                    submitGetFormClean(form, input.name || 'q');
                }
            });
        });

        document.querySelectorAll('select[data-auto-filter]').forEach(function (sel) {
            sel.addEventListener('change', function () {
                submitGetFormClean(sel.closest('form'), null);
            });
        });

        // Kembalikan fokus kursor ke kolom live search setelah reload
        try {
            var focusName = sessionStorage.getItem('mz_live_search_focus');
            if (focusName) {
                sessionStorage.removeItem('mz_live_search_focus');
                var targetInput = document.querySelector('input[data-live-search][name="' + focusName + '"]');
                if (targetInput) {
                    targetInput.focus();
                    var len = targetInput.value.length;
                    if (typeof targetInput.setSelectionRange === 'function') {
                        targetInput.setSelectionRange(len, len);
                    }
                }
            }
        } catch (err) {}
        // 8. PWA Service Worker Registration & Subtle Install Trigger (Dashboard)
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function () {
                navigator.serviceWorker.register('/sw.js').catch(function () {});
            });
        }

        var deferredPwaPrompt = null;
        window.addEventListener('beforeinstallprompt', function (e) {
            e.preventDefault();
            deferredPwaPrompt = e;
            document.querySelectorAll('[data-pwa-install]').forEach(function (btn) {
                btn.classList.remove('d-none');
            });
        });

        document.addEventListener('click', function (e) {
            var installBtn = e.target.closest('[data-pwa-install]');
            if (!installBtn || !deferredPwaPrompt) return;
            deferredPwaPrompt.prompt();
            deferredPwaPrompt.userChoice.finally(function () {
                deferredPwaPrompt = null;
                document.querySelectorAll('[data-pwa-install]').forEach(function (btn) {
                    btn.classList.add('d-none');
                });
            });
        });
    });
})();
