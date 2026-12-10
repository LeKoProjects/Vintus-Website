<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import FinalCta from '@/components/landing/FinalCta.vue';
import PageHeader from '@/components/landing/PageHeader.vue';
import { products } from '@/data/products';
import SiteLayout from '@/layouts/SiteLayout.vue';

defineProps<{ seoTitle: string }>();
</script>

<template>
    <SiteLayout :title="seoTitle">
        <PageHeader
            eyebrow="Soluções"
            title="Sistemas para empresas que funcionam juntos"
            lead="Chat no site com chatbot, ponto digital, agendamento, pagamentos, helpdesk e backup. Você ativa só o que faz sentido e a gente conecta com o que você já usa."
            :crumbs="[{ label: 'Soluções' }]"
        />
        <section class="grid gap-4 pb-32 sm:grid-cols-2 lg:grid-cols-3">
            <Link
                v-for="(p, i) in products"
                :key="p.slug"
                v-reveal="i * 80"
                v-glass-light
                :href="`/solucoes/${p.slug}`"
                class="glass group flex flex-col rounded-3xl p-3 transition hover:scale-[1.01]"
            >
                <div
                    class="aspect-[16/10] overflow-hidden rounded-2xl bg-neutral-950"
                >
                    <img
                        v-if="p.images[0]"
                        :src="p.images[0].src"
                        :alt="`${p.name} — ${p.images[0].label}`"
                        loading="lazy"
                        decoding="async"
                        class="size-full object-cover object-top"
                    />
                </div>
                <div class="p-4">
                    <h2 class="text-xl font-medium tracking-tight">
                        {{ p.name }}
                    </h2>
                    <p
                        class="mt-2 text-[14.5px] leading-relaxed text-neutral-400"
                    >
                        {{ p.description }}
                    </p>
                    <span
                        class="mt-4 inline-block text-[13.5px] text-neutral-300 group-hover:text-white"
                        >Ver detalhes →</span
                    >
                </div>
            </Link>
        </section>
        <FinalCta />
    </SiteLayout>
</template>
