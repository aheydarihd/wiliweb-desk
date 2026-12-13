(() => {
    'use strict';
    function openWith(trigger, dialog) {
        if (!trigger || !dialog || !dialog.showModal) return;
        trigger.addEventListener('click', event => {
            if (event.ctrlKey || event.metaKey || event.shiftKey) return;
            event.preventDefault();
            const image = dialog.querySelector('img');
            if (image) {
                image.src = trigger.href;
                const scene = dialog.querySelector('.wwd-scene');
                if (scene) scene.dataset.scene = trigger.dataset.wwdPreview || '';
            }
            dialog.showModal();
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
    const report = () => text.value + (include && include.checked ? '\n\n' + extra.textContent.trim() : '');
    function update() {
        if (extra) extra.hidden = !include.checked;
        status.textContent = '';
        if (send) send.href = send.dataset.base + '?text=' + encodeURIComponent(report());
    }
    text.addEventListener('input', update);
    if (include) include.addEventListener('change', update);
    update();
    document.querySelector('#wwd-copy').addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(report());
            status.textContent = 'گزارش کپی شد.';
        } catch {
            const fallback = document.createElement('textarea');
            fallback.value = report();
            fallback.readOnly = true;
            fallback.setAttribute('aria-label', 'متن کامل گزارش برای کپی دستی');
            fallback.style.width = '100%';
            status.textContent = 'متن انتخاب‌شده را کپی کنید.';
            status.append(fallback);
            fallback.select();
        }
    });
})();
