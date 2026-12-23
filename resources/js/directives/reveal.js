// Elements default to visible. Only start the finite CSS sequence on entry.
const observers = new WeakMap();

export const vReveal = {
  mounted(el, { value }) {
    if (!window.IntersectionObserver || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const observer = new window.IntersectionObserver(entries => {
      if (!entries.some(entry => entry.isIntersecting) || observers.get(el) !== observer) return;
      observer.disconnect();
      observers.delete(el);
      el.style.setProperty('--delay', Math.min(210, Math.max(0, Number(value) || 0)) + 'ms');
      el.classList.add('entered');
    }, { threshold: 0.01 });
    observers.set(el, observer);
    observer.observe(el);
  },
  unmounted(el) {
    observers.get(el)?.disconnect();
    observers.delete(el);
  },
};
