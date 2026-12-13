/**
 * UI Components for SGK Vizite Admin
 * Includes CustomSelect, DatePicker, Toast, and Form Validation
 */

window.App = window.App || {};

// Toast Notifications
App.toast = (type, title, message) => {
    // Ensure the toaster popover container is shown/open in the browser's top-layer.
    // Hiding and immediately re-showing the popover container forces the browser
    // to promote it to the absolute top of the top-layer stacking context,
    // making it render above any active dialog modals and their backdrops.
    const toaster = document.getElementById('toaster');
    if (toaster && toaster.showPopover) {
        try {
            toaster.hidePopover();
        } catch (e) {
            // Ignore error if it was already hidden
        }
        try {
            toaster.showPopover();
        } catch (e) {
            // Safe fallback
        }
    }

    const config = {
        category: type || 'success', // success, error, warning, info
        title: title,
        description: message,
        cancel: { label: 'Kapat' }
    };

    document.dispatchEvent(new CustomEvent('basecoat:toast', {
        detail: { config }
    }));
};

// Form Validation
App.validateForm = (formId) => {
    const form = document.getElementById(formId);
    if (!form) return false;

    let isValid = true;
    const inputs = form.querySelectorAll('[required], .validate');

    inputs.forEach(input => {
        input.classList.remove('is-invalid');
        if (!input.value.trim()) {
            input.classList.add('is-invalid');
            isValid = false;
        } else if (input.type === 'email' && !input.value.includes('@')) {
            input.classList.add('is-invalid');
            isValid = false;
        }
    });

    if (!isValid) {
        App.toast('error', 'Hata', 'Lütfen tüm alanları doğru şekilde doldurun.');
    }

    return isValid;
};

// Custom Searchable/Popover Select
App.initCustomSelects = (container = document) => {
    const selector = '.custom-select:not([data-initialized])';
    container.querySelectorAll(selector).forEach(select => {
        select.dataset.initialized = 'true';

        const trigger = select.querySelector('.select-trigger');
        const popover = select.querySelector('.select-popover');
        const searchInput = select.querySelector('.select-search');
        const options = select.querySelectorAll('.select-option');
        const hiddenInput = select.querySelector('input[type="hidden"]');
        const label = select.querySelector('.select-label');
        const isNoSearch = select.dataset.search === 'false' || select.classList.contains('no-search');

        if (!trigger || !popover) return;

        if (popover.showPopover) {
            popover.setAttribute('popover', 'manual');
        }

        const closeAll = () => {
            const parentPopover = select.closest('.tf-popover');
            document.querySelectorAll('.select-popover, .tf-popover').forEach(p => {
                if (p === parentPopover) return;
                if (p.hasAttribute('popover') && p.matches(':popover-open')) {
                    try { p.hidePopover(); } catch(e) {}
                }
                p.classList.remove('show');
            });
        };

        const openPopover = () => {
            closeAll();
            const rect = trigger.getBoundingClientRect();
            const placement = select.dataset.placement || 'bottom';
            
            popover.style.position = 'fixed';
            popover.style.margin = '0';
            popover.style.width = rect.width + 'px';
            popover.style.left = rect.left + 'px';
            
            if (placement === 'top') {
                popover.style.top = 'auto';
                popover.style.bottom = (window.innerHeight - rect.top + 4) + 'px';
            } else {
                popover.style.bottom = 'auto';
                popover.style.top = (rect.bottom + 4) + 'px';
            }
            
            if (popover.hasAttribute('popover')) {
                popover.showPopover();
            } else {
                popover.classList.add('show');
            }

            if (searchInput && !isNoSearch) {
                searchInput.value = '';
                setTimeout(() => searchInput.focus(), 100);
                options.forEach(opt => opt.style.display = 'flex');
            } else if (searchInput && isNoSearch) {
                searchInput.parentElement.style.display = 'none';
            }
        };

        const closePopover = () => {
            if (popover.hasAttribute('popover') && popover.matches(':popover-open')) {
                popover.hidePopover();
            }
            popover.classList.remove('show');
        };

        trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            e.preventDefault();
            const isOpen = popover.classList.contains('show') || (popover.hasAttribute('popover') && popover.matches(':popover-open'));
            
            if (isOpen) {
                closePopover();
            } else {
                closeAll();
                openPopover();
            }
        });

        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                const term = e.target.value.toLowerCase();
                options.forEach(opt => {
                    const text = opt.textContent.toLowerCase();
                    opt.style.display = text.includes(term) ? 'flex' : 'none';
                });
            });
        }

        options.forEach(opt => {
            opt.addEventListener('click', (e) => {
                e.stopPropagation();
                const val = opt.dataset.value;
                const text = opt.querySelector('span')?.textContent || opt.textContent;
                
                hiddenInput.value = val;
                label.textContent = text;
                closePopover();
                
                hiddenInput.dispatchEvent(new Event('change', { bubbles: true }));
                
                options.forEach(o => o.classList.remove('selected'));
                opt.classList.add('selected');
            });
        });
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('.custom-select') && !e.target.closest('.select-popover')) {
            document.querySelectorAll('.select-popover').forEach(p => {
                if (p.hasAttribute('popover') && p.matches(':popover-open')) {
                    try { p.hidePopover(); } catch(e) {}
                }
                p.classList.remove('show');
            });
        }
    });
};

// Flatpickr DatePickers
let flatpickrIgnoreOutsideClickUntil = 0;

App.initDatePickers = (container = document) => {
    if (typeof flatpickr === 'undefined') return;

    const positionPopoverCalendar = (instance) => {
        const cal = instance.calendarContainer;
        const target = instance.altInput || instance.input;
        if (!cal || !target) return;

        const rect = target.getBoundingClientRect();
        const calHeight = cal.offsetHeight || 310;
        const calWidth = cal.offsetWidth || 280;

        let top = rect.bottom + 4;
        if (top + calHeight > window.innerHeight - 8 && rect.top - calHeight - 4 > 8) {
            top = rect.top - calHeight - 4;
        }

        let left = rect.left;
        if (left + calWidth > window.innerWidth - 8) {
            left = Math.max(8, window.innerWidth - calWidth - 8);
        }

        cal.style.position = 'fixed';
        cal.style.inset = 'auto';
        cal.style.margin = '0';
        cal.style.right = 'auto';
        cal.style.bottom = 'auto';
        cal.style.top = top + 'px';
        cal.style.left = left + 'px';
        cal.style.zIndex = '10001';
    };

    container.querySelectorAll('input[type="date"], .datepicker').forEach(el => {
        if (el._flatpickr) return;

        const dialog = el.closest('dialog');
        const usePopover = Boolean(dialog && HTMLElement.prototype.showPopover);

        const fp = flatpickr(el, {
            locale: 'tr',
            dateFormat: 'Y-m-d',
            altInput: true,
            altFormat: 'd.m.Y',
            allowInput: true,
            static: !usePopover,
            appendTo: dialog || undefined,
            onReady: (selectedDates, dateStr, instance) => {
                if (usePopover) {
                    instance.calendarContainer.setAttribute('popover', 'manual');
                    instance.calendarContainer.addEventListener('mousedown', (e) => {
                        e.stopPropagation();
                        flatpickrIgnoreOutsideClickUntil = Date.now() + 300;
                    });
                    instance.calendarContainer.addEventListener('click', (e) => {
                        e.stopPropagation();
                        flatpickrIgnoreOutsideClickUntil = Date.now() + 300;
                    });
                }
            },
            onOpen: (selectedDates, dateStr, instance) => {
                const cal = instance.calendarContainer;
                if (usePopover) {
                    if (!cal.matches(':popover-open')) {
                        try { cal.showPopover(); } catch (e) {}
                    }
                    positionPopoverCalendar(instance);
                } else {
                    cal.style.zIndex = '10001';
                }
            },
            onClose: (selectedDates, dateStr, instance) => {
                const cal = instance.calendarContainer;
                flatpickrIgnoreOutsideClickUntil = Date.now() + 500;
                if (usePopover && cal.matches(':popover-open')) {
                    setTimeout(() => {
                        if (!instance.isOpen && cal.matches(':popover-open')) {
                            try { cal.hidePopover(); } catch (e) {}
                        }
                    }, 120);
                }
            }
        });

        if (dialog && fp) {
            dialog.addEventListener('close', () => {
                if (fp.isOpen) fp.close();
            });
        }
    });
};

// Global Dialog Close on Outside Click
let dialogMouseDown = null;
document.addEventListener('mousedown', (e) => {
    if (Date.now() < flatpickrIgnoreOutsideClickUntil || (e.target.closest && e.target.closest('.flatpickr-calendar'))) {
        flatpickrIgnoreOutsideClickUntil = Date.now() + 500;
        dialogMouseDown = null;
        return;
    }
    dialogMouseDown = e.target;
}, true);

document.addEventListener('click', (e) => {
    if (Date.now() < flatpickrIgnoreOutsideClickUntil || (e.target.closest && e.target.closest('.flatpickr-calendar'))) {
        dialogMouseDown = null;
        return;
    }
    if (e.target.tagName === 'DIALOG' && e.target === dialogMouseDown) {
        const rect = e.target.getBoundingClientRect();
        if (
            e.clientX < rect.left ||
            e.clientX > rect.right ||
            e.clientY < rect.top ||
            e.clientY > rect.bottom
        ) {
            e.target.close();
        }
    }
    dialogMouseDown = null;
});
