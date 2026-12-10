<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import FinalCta from '@/components/landing/FinalCta.vue';
import PageHeader from '@/components/landing/PageHeader.vue';
import { products } from '@/data/products';
import SiteLayout from '@/layouts/SiteLayout.vue';
import { whatsappLink } from '@/lib/whatsapp';

const props = defineProps<{ seoTitle: string; slug: string }>();

const product = computed(
    () => products.find((p) => p.slug === props.slug) ?? products[0],
);
const others = computed(() => products.filter((p) => p.slug !== props.slug));
</script>

<template>
    <SiteLayout :title="seoTitle">
        <PageHeader
            eyebrow="Solução Vintus"
            :title="product.name"
            :lead="product.description"
            :crumbs="[
                { label: 'Soluções', href: '/solucoes' },
                { label: product.name },
            ]"
        />

        <section class="pb-20">
            <ul class="mb-10 flex flex-wrap gap-2">
                <li
                    v-for="h in product.highlights"
                    :key="h"
                    class="rounded-full border border-white/10 bg-white/[0.03] px-3.5 py-1.5 text-sm text-neutral-300"
                >
                    {{ h }}
                </li>
            </ul>
            <div class="grid gap-4 md:grid-cols-2">
                <figure
                    v-for="(img, i) in product.images"
                    :key="img.src"
                    v-reveal="i * 80"
                    v-glass-light
                    class="glass rounded-[22px] p-2"
                    :class="product.images.length === 1 ? 'md:col-span-2' : ''"
                >
                    <img
                        :src="img.src"
                        :alt="`${product.name} — ${img.label}`"
                        loading="lazy"
                        decoding="async"
                        class="aspect-[16/10] w-full rounded-[14px] object-cover object-top"
                    />
                    <figcaption class="px-3 py-2.5 text-sm text-neutral-400">
                        {{ img.label }}
                    </figcaption>
                </figure>
            </div>
            <a
                :href="whatsappLink(`Quero saber mais sobre ${product.name}`)"
                target="_blank"
                rel="noopener"
                class="mt-10 inline-block rounded-full bg-white px-5 py-2.5 text-[13.5px] font-medium text-black transition hover:scale-[1.03]"
                >Quero o {{ product.name }}</a
            >
        </section>

        <section class="pb-28">
            <h2 class="mb-6 font-mono text-xs tracking-wide text-neutral-500">
                OUTRAS SOLUÇÕES
            </h2>
            <div class="flex flex-wrap gap-2">
                <Link
                    v-for="p in others"
                    :key="p.slug"
                    :href="`/solucoes/${p.slug}`"
                    class="glass rounded-full px-4 py-2 text-sm text-neutral-300 hover:text-white"
                    >{{ p.name }}</Link
                >
            </div>
        </section>
        <FinalCta />
    </SiteLayout>
</template>
