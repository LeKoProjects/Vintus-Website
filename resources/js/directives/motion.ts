import type { Directive } from 'vue';

const reducedMotion = () =>
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// v-reveal="delayMs": aparece com fade + blur + subida ao entrar na tela.
export const vReveal: Directive<HTMLElement, number | undefined> = {
    mounted(el, binding) {
        if (reducedMotion()) {
            return;
        }

        el.classList.add('reveal');
        el.style.setProperty('--reveal-delay', `${binding.value ?? 0}ms`);

        const io = new IntersectionObserver(
            ([entry]) => {
                if (entry.isIntersecting) {
                    el.classList.add('reveal-in');
                    io.disconnect();
                }
            },
            { threshold: 0.15, rootMargin: '0px 0px -8% 0px' },
        );
        io.observe(el);
    },
};

// v-glass-light: brilho do vidro segue o cursor.
export const vGlassLight: Directive<HTMLElement> = {
    mounted(el) {
        const move = (e: PointerEvent) => {
            const r = el.getBoundingClientRect();
            el.style.setProperty('--mx', `${e.clientX - r.left}px`);
            el.style.setProperty('--my', `${e.clientY - r.top}px`);
            el.style.setProperty('--glow', '1');
        };
        const leave = () => el.style.setProperty('--glow', '0');

        el.addEventListener('pointermove', move);
        el.addEventListener('pointerleave', leave);
    },
};
