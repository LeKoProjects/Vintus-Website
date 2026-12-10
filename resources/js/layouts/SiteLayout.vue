<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import GlassBackdrop from '@/components/landing/GlassBackdrop.vue';
import LandingFooter from '@/components/landing/LandingFooter.vue';
import LandingNav from '@/components/landing/LandingNav.vue';

defineProps<{ title: string }>();
</script>

<template>
    <Head :title="title" />
    <div class="min-h-screen bg-black p-0 text-neutral-100 sm:p-5">
        <div
            class="relative min-h-screen border-white/5 bg-[#050505] sm:rounded-xl sm:border"
        >
            <GlassBackdrop />
            <div class="relative mx-auto max-w-[1180px] px-6">
                <LandingNav />
                <main>
                    <slot />
                </main>
                <LandingFooter />
            </div>
        </div>
    </div>
</template>
