<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

defineProps<{
    eyebrow: string;
    title: string;
    lead?: string;
    crumbs?: { label: string; href?: string }[];
}>();
</script>

<template>
    <header class="pt-16 pb-16 sm:pt-24">
        <nav
            v-if="crumbs?.length"
            aria-label="Você está em"
            class="mb-6 flex flex-wrap gap-2 font-mono text-xs text-neutral-500"
        >
            <Link href="/" class="hover:text-neutral-300">Início</Link>
            <template v-for="c in crumbs" :key="c.label">
                <span>/</span>
                <Link
                    v-if="c.href"
                    :href="c.href"
                    class="hover:text-neutral-300"
                    >{{ c.label }}</Link
                >
                <span v-else class="text-neutral-400">{{ c.label }}</span>
            </template>
        </nav>
        <div
            v-reveal
            class="mb-4 font-mono text-xs tracking-wide text-neutral-500 uppercase"
        >
            {{ eyebrow }}
        </div>
        <h1
            v-reveal="60"
            class="max-w-[900px] text-[38px] leading-[1.06] font-medium tracking-[-0.035em] sm:text-[60px]"
        >
            {{ title }}
        </h1>
        <p
            v-if="lead"
            v-reveal="120"
            class="mt-6 max-w-[680px] text-lg leading-relaxed text-neutral-400"
        >
            {{ lead }}
        </p>
    </header>
</template>
