<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { onBeforeUnmount, onMounted, ref } from 'vue';
import VintusLogo from './VintusLogo.vue';

const links = [
    { label: 'Soluções', href: '/solucoes' },
    { label: 'Portfólio', href: '/portfolio' },
    { label: 'Sobre', href: '/sobre' },
    { label: 'Contato', href: '/contato' },
];

const page = usePage();
const isActive = (href: string) => page.url.startsWith(href);

const scrolled = ref(false);
const open = ref(false);
const onScroll = () => {
    scrolled.value = window.scrollY > 24;
};

onMounted(() => {
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
});
onBeforeUnmount(() => window.removeEventListener('scroll', onScroll));
</script>

<template>
    <div class="sticky top-4 z-50 flex flex-col items-center">
        <nav
            v-glass-light
            aria-label="Menu principal"
            class="flex w-full items-center rounded-full text-[13.5px] transition-all duration-500 ease-out"
            :class="
                scrolled || open
                    ? 'glass glass-blur max-w-[860px] px-3 py-2'
                    : 'max-w-[1180px] px-0 py-3'
            "
        >
            <Link
                href="/"
                aria-label="Vintus, página inicial"
                class="mr-6 border-r border-white/10 pr-6 transition-all duration-500"
                :class="scrolled || open ? 'pl-3' : ''"
            >
                <VintusLogo />
            </Link>
            <div class="hidden gap-7 text-neutral-400 md:flex">
                <Link
                    v-for="link in links"
                    :key="link.href"
                    :href="link.href"
                    class="transition hover:text-white"
                    :class="isActive(link.href) ? 'text-white' : ''"
                    >{{ link.label }}</Link
                >
            </div>
            <button
                type="button"
                class="mr-2 ml-auto rounded-full px-3 py-2 text-neutral-300 md:hidden"
                :aria-expanded="open"
                aria-label="Abrir menu"
                @click="open = !open"
            >
                Menu
            </button>
            <Link
                href="/contato"
                class="rounded-full bg-white px-4 py-2 font-medium text-black transition hover:scale-[1.03] hover:bg-neutral-200 active:scale-[0.98] md:ml-auto"
                >Falar com a gente</Link
            >
        </nav>
        <div
            v-if="open"
            class="glass glass-blur mt-2 flex w-full max-w-[860px] flex-col rounded-3xl p-3 md:hidden"
        >
            <Link
                v-for="link in links"
                :key="link.href"
                :href="link.href"
                class="rounded-2xl px-4 py-3 text-neutral-300 hover:bg-white/5 hover:text-white"
                >{{ link.label }}</Link
            >
        </div>
    </div>
</template>
