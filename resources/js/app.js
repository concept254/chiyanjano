import '../css/app.css';
import { createApp } from 'vue';
import HeroSlider from './components/HeroSlider.vue';
import FaqList from './components/FaqList.vue';
import SubscribeForm from './components/SubscribeForm.vue';

const components = { HeroSlider, FaqList, SubscribeForm };

// Vue "islands": the pages are rendered by Laravel and Vue enhances parts of them.
document.querySelectorAll('[data-vue]').forEach((el) => {
    const component = components[el.dataset.vue];
    if (component) createApp(component, JSON.parse(el.dataset.props || '{}')).mount(el);
});

/* Image loading and fallback (also covers images added later by Vue). */
const settle = (img) => {
    if (!img.dataset.fallback) return;
    if (img.naturalWidth > 0) img.classList.add('is-loaded');
    else if (img.dataset.failed) img.classList.add('is-loaded');
    else {
        img.dataset.failed = '1';
        img.src = img.dataset.fallback;
    }
};
document.addEventListener('load', (e) => e.target.tagName === 'IMG' && e.target.classList.add('is-loaded'), true);
document.addEventListener('error', (e) => e.target.tagName === 'IMG' && settle(e.target), true);
document.querySelectorAll('img[data-fallback]').forEach((img) => img.complete && settle(img));

/* Page progress bar. */
const bar = document.getElementById('progress');
let timer;
const start = () => {
    if (!bar) return;
    let width = 15;
    bar.style.opacity = '1';
    bar.style.width = width + '%';
    clearInterval(timer);
    timer = setInterval(() => {
        width += (92 - width) * 0.15;
        bar.style.width = width + '%';
    }, 250);
};
const finish = () => {
    if (!bar) return;
    clearInterval(timer);
    bar.style.width = '100%';
    setTimeout(() => (bar.style.opacity = '0'), 250);
    setTimeout(() => (bar.style.width = '0'), 600);
};
document.addEventListener('click', (e) => {
    const a = e.target.closest('a[href]');
    if (!a || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey) return;
    if (a.target === '_blank' || a.hasAttribute('download') || a.hasAttribute('data-no-progress')) return;
    const url = new URL(a.href, location.href);
    if (url.origin !== location.origin || (url.pathname === location.pathname && url.hash)) return;
    start();
});
document.addEventListener('submit', (e) => {
    const message = e.target.dataset.confirm;
    if (message && !window.confirm(message)) return e.preventDefault();
    if (!e.defaultPrevented) start();
});
window.addEventListener('pageshow', finish);
start();
window.addEventListener('load', finish);

/* Menus */
document.querySelectorAll('[data-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const target = document.getElementById(button.dataset.toggle);
        const hidden = target.classList.toggle('hidden');
        button.setAttribute('aria-expanded', String(!hidden));
    });
});
