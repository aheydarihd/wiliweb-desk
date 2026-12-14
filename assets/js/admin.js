(() => {
    'use strict';
    function openWith(trigger, dialog) {
        if (!trigger || !dialog || !dialog.showModal) return;
        trigger.addEventListener('click', event => {
            if (event.ctrlKey || event.metaKey || event.shiftKey) return;
            event.preventDefault();
            const image = dialog.querySelector('img');
            if (image) {
                dialog.querySelector('source').srcset = trigger.dataset.wwdMobile;
                image.src = trigger.href;
                dialog.querySelector('#wwd-preview-title').textContent = trigger.getAttribute('aria-label');
                const scene = dialog.querySelector('.wwd-scene');
                if (scene) scene.dataset.scene = trigger.dataset.wwdPreview || '';
            }
            dialog.addEventListener('close', () => trigger.focus({ preventScroll: true }), { once: true });
            dialog.showModal();
            dialog.scrollTop = 0;
        });
    }
    openWith(document.querySelector('[data-wwd-open]'), document.querySelector('#wwd-dialog'));
    document.querySelectorAll('[data-wwd-preview]').forEach(link => {
        openWith(link, document.querySelector('#wwd-preview'));
    });

    const text = document.querySelector('#wwd-text');
    if (!text) return;
    const include = document.querySelector('#wwd-include');
    const extra = document.querySelector('#wwd-extra');
    const status = document.querySelector('#wwd-status');
    const send = document.querySelector('#wwd-send');
    const copy = document.querySelector('#wwd-copy');
    const report = () => text.value + (include && include.checked ? '\n\n' + extra.textContent.trim() : '');
    function update() {
        if (extra) extra.hidden = !include.checked;
        const message = report();
        const empty = !message.trim();
        copy.disabled = empty;
        status.textContent = empty ? 'برای کپی یا ارسال، متن گزارش را بنویسید.' : '';
        if (send) {
            if (empty) {
                send.removeAttribute('href');
                send.setAttribute('aria-disabled', 'true');
            } else {
                send.href = send.dataset.base + '?text=' + encodeURIComponent(message);
                send.removeAttribute('aria-disabled');
            }
        }
    }
    text.addEventListener('input', update);
    if (include) include.addEventListener('change', update);
    update();
    copy.addEventListener('click', async () => {
        const message = report();
        if (!message.trim()) return;
        try {
            await navigator.clipboard.writeText(message);
            if (message === report()) status.textContent = 'گزارش کپی شد.';
        } catch {
            if (message !== report()) return;
            const fallback = document.createElement('textarea');
            fallback.value = message;
            fallback.readOnly = true;
            fallback.setAttribute('aria-label', 'متن کامل گزارش برای کپی دستی');
            fallback.style.width = '100%';
            status.textContent = 'متن انتخاب‌شده را کپی کنید.';
            status.append(fallback);
            fallback.select();
        }
    });
})();
