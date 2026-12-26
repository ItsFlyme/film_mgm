<script>
    (() => {
        const root = document.documentElement;
        const logoButton = document.querySelector('.theme-logo-toggle');
        const storageKey = 'queue-theme';
        const savedTheme = localStorage.getItem(storageKey);

        const applyTheme = (theme) => {
            const isDark = theme === 'dark';
            root.dataset.bsTheme = isDark ? 'dark' : 'light';
            logoButton.setAttribute('aria-pressed', String(isDark));
            logoButton.setAttribute('aria-label', isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
            logoButton.title = isDark ? 'Ganti ke mode terang' : 'Ganti ke mode gelap';
        };

        applyTheme(savedTheme === 'dark' ? 'dark' : 'light');

        logoButton.addEventListener('click', () => {
            const theme = root.dataset.bsTheme === 'dark' ? 'light' : 'dark';
            localStorage.setItem(storageKey, theme);
            applyTheme(theme);
        });

        window.addEventListener('storage', (event) => {
            if (event.key === storageKey) applyTheme(event.newValue === 'dark' ? 'dark' : 'light');
        });
    })();
</script>
