const root = document.documentElement;

function resolveTheme(theme) {
    if (theme === 'system') return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    return theme;
}

function applyTheme(theme) {
    root.dataset.theme = theme;
    root.dataset.resolvedTheme = resolveTheme(theme);
}

async function persistTheme(theme) {
    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    if (!token || !document.body.classList.contains('login-page') === false) return;
    await fetch('/preferencias/tema', {method: 'PUT', headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, 'Accept': 'application/json'}, body: JSON.stringify({theme})});
}

document.addEventListener('DOMContentLoaded', () => {
    applyTheme(root.dataset.theme || localStorage.getItem('orcodom-theme') || 'system');
    window.lucide?.createIcons();

    document.querySelector('[data-theme-toggle]')?.addEventListener('click', () => {
        const current = root.dataset.theme || 'system';
        const next = current === 'system' ? 'light' : current === 'light' ? 'dark' : 'system';
        localStorage.setItem('orcodom-theme', next);
        applyTheme(next);
        persistTheme(next).catch(() => {});
    });

    const sidebar = document.querySelector('#sidebar');
    const scrim = document.querySelector('[data-nav-scrim]');
    const closeNav = () => { sidebar?.classList.remove('open'); scrim?.classList.remove('open'); };
    document.querySelector('[data-nav-toggle]')?.addEventListener('click', () => { sidebar?.classList.toggle('open'); scrim?.classList.toggle('open'); });
    scrim?.addEventListener('click', closeNav);
    document.addEventListener('livewire:navigated', () => { closeNav(); window.lucide?.createIcons(); });
});

document.addEventListener('livewire:updated', () => window.lucide?.createIcons());