(() => {
    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) return;

        const opener = event.target.closest('[data-camelia-open]');
        if (opener) {
            const dialog = document.getElementById(opener.dataset.cameliaOpen);
            if (dialog instanceof HTMLDialogElement && !dialog.open) dialog.showModal();
            return;
        }

        if (event.target.closest('[data-camelia-close]')) {
            event.target.closest('dialog')?.close();
            return;
        }

        // Le contenu remplit la fenêtre : un clic qui la vise directement touche le fond.
        if (event.target.matches('dialog.camelia-dialog')) event.target.close();
    });

    async function share(container) {
        const link = container.querySelector('input');
        const status = container.querySelector('[role="status"]');
        const url = new URL(container.dataset.cameliaShare, document.baseURI).href;
        status.textContent = '';

        if (navigator.share) {
            try {
                await navigator.share({ title: container.dataset.title || document.title, url });
                return;
            } catch (error) {
                if (error.name === 'AbortError') return;
            }
        }

        try {
            await navigator.clipboard.writeText(url);
            link.hidden = true;
            status.textContent = 'Lien copié.';
        } catch {
            link.value = url;
            link.hidden = false;
            link.select();
            status.textContent = 'Copiez le lien affiché pour le partager.';
        }
    }

    function initShare() {
        for (const container of document.querySelectorAll('[data-camelia-share]')) {
            const button = container.querySelector('button');
            button.addEventListener('click', () => share(container));
            button.hidden = false;
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initShare, { once: true });
    } else {
        initShare();
    }
})();
