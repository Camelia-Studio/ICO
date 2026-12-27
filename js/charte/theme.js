(() => {
    const root = document.documentElement;
    const key = 'camelia-charte-theme';
    const system = window.matchMedia('(prefers-color-scheme: dark)');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const transitionClass = 'camelia-theme-transition';
    let activeTransition;

    function readPreference(fallback = null) {
        try {
            const value = localStorage.getItem(key);
            return value === 'light' || value === 'dark' ? value : null;
        } catch {
            return fallback;
        }
    }

    let preference = readPreference();

    function applyPreference() {
        if (preference) {
            root.dataset.theme = preference;
        } else {
            delete root.dataset.theme;
        }
    }

    function currentTheme() {
        return preference ?? (system.matches ? 'dark' : 'light');
    }

    // Applique le thème mémorisé avant que la page soit dessinée.
    applyPreference();

    document.addEventListener('DOMContentLoaded', () => {
        const controls = document.querySelector('.theme-controls');
        if (!controls || !CSS.supports('color', 'light-dark(black, white)')) return;

        const toggle = controls.querySelector('.theme-toggle');
        const systemButton = controls.querySelector('.theme-system');

        function renderTheme() {
            applyPreference();
            const dark = currentTheme() === 'dark';
            toggle.setAttribute('aria-pressed', String(dark));
            toggle.title = dark ? 'Passer au thème clair' : 'Passer au thème sombre';
            systemButton.setAttribute('aria-pressed', String(!preference));
            document.dispatchEvent(new Event('camelia:themechange'));
        }

        function chooseTheme(next, trigger) {
            const previous = currentTheme();
            preference = next;
            try {
                localStorage.setItem(key, preference ?? 'system');
            } catch {
                // La préférence reste active pour cette page.
            }

            activeTransition?.skipTransition();
            if (previous === currentTheme() || reducedMotion.matches || !document.startViewTransition) {
                renderTheme();
                return;
            }

            const bounds = trigger.getBoundingClientRect();
            const x = bounds.left + bounds.width / 2;
            const y = bounds.top + bounds.height / 2;
            const radius = Math.hypot(Math.max(x, innerWidth - x), Math.max(y, innerHeight - y));

            root.style.setProperty('--camelia-reveal-x', `${x}px`);
            root.style.setProperty('--camelia-reveal-y', `${y}px`);
            root.style.setProperty('--camelia-reveal-radius', `${radius}px`);
            root.classList.add(transitionClass);

            const transition = document.startViewTransition(renderTheme);
            activeTransition = transition;
            transition.ready.catch(() => {
                // Le rappel applique quand même le thème si la capture est ignorée.
            });

            function clearTransition() {
                if (activeTransition !== transition) return;
                activeTransition = undefined;
                root.classList.remove(transitionClass);
                root.style.removeProperty('--camelia-reveal-x');
                root.style.removeProperty('--camelia-reveal-y');
                root.style.removeProperty('--camelia-reveal-radius');
            }

            transition.finished.then(clearTransition, clearTransition);
        }

        toggle.addEventListener('click', () => chooseTheme(currentTheme() === 'dark' ? 'light' : 'dark', toggle));
        systemButton.addEventListener('click', () => chooseTheme(null, systemButton));
        system.addEventListener('change', renderTheme);
        window.addEventListener('pageshow', (event) => {
            if (event.persisted) {
                preference = readPreference(preference);
                renderTheme();
            }
        });

        renderTheme();
        controls.hidden = false;
    }, { once: true });
})();
