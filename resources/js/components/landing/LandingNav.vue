<script setup lang="ts">
import { onBeforeUnmount, onMounted, ref } from 'vue';
import VintusLogo from './VintusLogo.vue';

const links = [
    { label: 'Produtos', href: '#produtos' },
    { label: 'Como funciona', href: '#como-funciona' },
    { label: 'Clientes', href: '#clientes' },
    { label: 'Contato', href: '#contato' },
];

const scrolled = ref(false);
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
    <div class="sticky top-4 z-50 flex justify-center">
        <nav
            v-glass-light
            class="flex w-full items-center rounded-full text-[13.5px] transition-all duration-500 ease-out"
            :class="
                scrolled
                    ? 'glass glass-blur max-w-[860px] px-3 py-2'
                    : 'max-w-[1180px] px-0 py-3'
            "
        >
            <a
                href="/"
                class="mr-6 border-r border-white/10 pr-6 transition-all duration-500"
                :class="scrolled ? 'pl-3' : ''"
            >
                <VintusLogo />
            </a>
            <div class="hidden gap-7 text-neutral-400 md:flex">
                <a
                    v-for="link in links"
                    :key="link.href"
                    :href="link.href"
                    class="transition hover:text-white"
                    >{{ link.label }}</a
                >
            </div>
            <a
                href="#contato"
                class="ml-auto rounded-full bg-white px-4 py-2 font-medium text-black transition hover:scale-[1.03] hover:bg-neutral-200 active:scale-[0.98]"
                >Falar com a gente</a
            >
        </nav>
    </div>
</template>
