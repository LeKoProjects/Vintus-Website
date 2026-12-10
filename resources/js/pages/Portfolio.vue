<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import FinalCta from '@/components/landing/FinalCta.vue';
import PageHeader from '@/components/landing/PageHeader.vue';
import TestimonialSection from '@/components/landing/TestimonialSection.vue';
import { products } from '@/data/products';
import SiteLayout from '@/layouts/SiteLayout.vue';

defineProps<{ seoTitle: string }>();
</script>

<template>
    <SiteLayout :title="seoTitle">
        <PageHeader
            eyebrow="Portfólio"
            title="Sistemas rodando de verdade"
            lead="Telas reais dos sistemas que a Vintus implanta e acompanha todo mês."
            :crumbs="[{ label: 'Portfólio' }]"
        />
        <section
            v-for="p in products"
            :key="p.slug"
            class="pb-20"
            :aria-labelledby="`proj-${p.slug}`"
        >
            <div
                class="mb-5 flex flex-wrap items-baseline justify-between gap-3"
            >
                <h2
                    :id="`proj-${p.slug}`"
                    class="text-2xl font-medium tracking-tight"
                >
                    {{ p.name }}
                </h2>
                <Link
                    :href="`/solucoes/${p.slug}`"
                    class="text-[13.5px] text-neutral-400 hover:text-white"
                    >Ver solução →</Link
                >
            </div>
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                <figure
                    v-for="img in p.images"
                    :key="img.src"
                    v-reveal
                    class="glass rounded-2xl p-1.5"
                >
                    <img
                        :src="img.src"
                        :alt="`${p.name} — ${img.label}`"
                        loading="lazy"
                        decoding="async"
                        class="aspect-[16/10] w-full rounded-xl object-cover object-top"
                    />
                    <figcaption class="px-2.5 py-2 text-xs text-neutral-500">
                        {{ img.label }}
                    </figcaption>
                </figure>
            </div>
        </section>
        <TestimonialSection />
        <FinalCta />
    </SiteLayout>
</template>
