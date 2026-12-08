<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import FinalCta from '@/components/landing/FinalCta.vue';
import GlassBackdrop from '@/components/landing/GlassBackdrop.vue';
import HeroSection from '@/components/landing/HeroSection.vue';
import HowItWorks from '@/components/landing/HowItWorks.vue';
import LandingFooter from '@/components/landing/LandingFooter.vue';
import LandingNav from '@/components/landing/LandingNav.vue';
import ProblemSection from '@/components/landing/ProblemSection.vue';
import ProductsSection from '@/components/landing/ProductsSection.vue';
import TestimonialSection from '@/components/landing/TestimonialSection.vue';
</script>

<template>
    <Head
        title="Chat com chatbot, ponto digital e agendamento para empresas em Salvador"
    />
    <div class="min-h-screen bg-black p-0 text-neutral-100 sm:p-5">
        <div
            class="relative min-h-screen border-white/5 bg-[#050505] sm:rounded-xl sm:border"
        >
            <GlassBackdrop />
            <div class="relative mx-auto max-w-[1180px] px-6">
                <LandingNav />
                <HeroSection />
                <ProblemSection />
                <ProductsSection />
                <HowItWorks />
                <TestimonialSection />
                <FinalCta />
                <LandingFooter />
            </div>
        </div>
    </div>
</template>
