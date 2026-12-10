<script setup lang="ts">
import FaqSection from '@/components/landing/FaqSection.vue';
import FinalCta from '@/components/landing/FinalCta.vue';
import HeroSection from '@/components/landing/HeroSection.vue';
import HowItWorks from '@/components/landing/HowItWorks.vue';
import ProblemSection from '@/components/landing/ProblemSection.vue';
import ProductsSection from '@/components/landing/ProductsSection.vue';
import TestimonialSection from '@/components/landing/TestimonialSection.vue';
import SiteLayout from '@/layouts/SiteLayout.vue';

defineProps<{ seoTitle: string; faq: { q: string; a: string }[] }>();
</script>

<template>
    <SiteLayout :title="seoTitle">
        <HeroSection />
        <ProblemSection />
        <ProductsSection />
        <HowItWorks />
        <TestimonialSection />
        <FaqSection :items="faq" />
        <FinalCta />
    </SiteLayout>
</template>
