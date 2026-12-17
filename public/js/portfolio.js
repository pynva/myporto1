document.querySelectorAll('.skill-card').forEach(card => card.addEventListener('click', () => {
    document.querySelectorAll('.skill-card').forEach(item => item.classList.remove('active'));
    card.classList.add('active');
    document.querySelector('#skill-detail').textContent = card.dataset.detail;
}));

document.querySelectorAll('#hobbies button').forEach(button => button.addEventListener('click', () => {
    button.setAttribute('aria-pressed', String(button.getAttribute('aria-pressed') !== 'true'));
}));

const themeToggle = document.querySelector('#theme-toggle');
const storedTheme = localStorage.getItem('poppy-theme');
const systemDark = window.matchMedia('(prefers-color-scheme: dark)');

function applyTheme(theme) {
    const dark = theme === 'dark';
    document.body.classList.toggle('dark', dark);
    themeToggle.querySelector('.theme-icon').textContent = dark ? '☾' : '☀';
    themeToggle.setAttribute('aria-label', dark ? 'Switch to light theme' : 'Switch to dark theme');
}

applyTheme(storedTheme || (systemDark.matches ? 'dark' : 'light'));
systemDark.addEventListener('change', event => {
    if (!storedTheme) applyTheme(event.matches ? 'dark' : 'light');
});
themeToggle.addEventListener('click', () => {
    const theme = document.body.classList.contains('dark') ? 'light' : 'dark';
    localStorage.setItem('poppy-theme', theme);
    applyTheme(theme);
});

const navToggle = document.querySelector('.nav-toggle');
const navLinks = document.querySelector('#nav-links');
navToggle.addEventListener('click', () => {
    const open = navToggle.getAttribute('aria-expanded') === 'true';
    navToggle.setAttribute('aria-expanded', String(!open));
    navLinks.classList.toggle('open', !open);
});
navLinks.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
    navToggle.setAttribute('aria-expanded','false');
    navLinks.classList.remove('open');
}));

const toast = document.querySelector('#toast');
document.querySelectorAll('.copy-card').forEach(card => card.addEventListener('click', async () => {
    const value = card.dataset.copy;
    try {
        await navigator.clipboard.writeText(value);
    } catch (error) {
        const helper = document.createElement('textarea');
        helper.value = value;
        document.body.append(helper);
        helper.select();
        document.execCommand('copy');
        helper.remove();
    }
    toast.textContent = 'Copied: ' + value;
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 2200);
}));
