<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import { products } from '@/data/products';

const activeSlug = ref(products[0].slug);
const imageIndex = ref(0);

const active = computed(
    () => products.find((p) => p.slug === activeSlug.value) ?? products[0],
);
const currentImage = computed(() => active.value.images[imageIndex.value]);

watch(activeSlug, () => {
    imageIndex.value = 0;
});

const pad = (n: number) => String(n + 1).padStart(2, '0');

// inclinação leve da moldura seguindo o cursor
const tilt = ref({ x: 0, y: 0 });
let frame = 0;
const onMove = (e: PointerEvent) => {
    const el = e.currentTarget as HTMLElement;
    const { clientX, clientY } = e;

    // no máximo uma atualização por quadro
    cancelAnimationFrame(frame);
    frame = requestAnimationFrame(() => {
        const r = el.getBoundingClientRect();
        tilt.value = {
            x: ((clientY - r.top) / r.height - 0.5) * -4,
            y: ((clientX - r.left) / r.width - 0.5) * 5,
        };
    });
};
const onLeave = () => {
    cancelAnimationFrame(frame);
    tilt.value = { x: 0, y: 0 };
};
</script>

<template>
    <section id="produtos" class="scroll-mt-28 pb-32">
        <div
            v-reveal
            class="mb-6 font-mono text-xs tracking-wide text-neutral-500"
        >
            PRODUTOS
        </div>
        <div class="grid gap-14 lg:grid-cols-[340px_1fr]">
            <ul v-reveal="80" class="relative self-start">
                <li v-for="(p, i) in products" :key="p.slug">
                    <button
                        type="button"
                        class="grid w-full grid-cols-[40px_1fr] rounded-2xl px-4 py-4 text-left transition-all duration-500"
                        :class="
                            p.slug === activeSlug
                                ? 'glass text-white'
                                : 'text-neutral-600 hover:bg-white/[0.03] hover:text-neutral-300'
                        "
                        @click="activeSlug = p.slug"
                    >
                        <span class="font-mono text-sm">{{ pad(i) }}</span>
                        <span class="text-[17px] font-medium">{{
                            p.name
                        }}</span>
                        <span
                            class="col-start-2 grid text-sm leading-relaxed text-neutral-400 transition-all duration-500"
                            :class="
                                p.slug === activeSlug
                                    ? 'mt-1.5 grid-rows-[1fr] opacity-100'
                                    : 'grid-rows-[0fr] opacity-0'
                            "
                        >
                            <span class="overflow-hidden">{{
                                p.description
                            }}</span>
                        </span>
                    </button>
                </li>
            </ul>

            <div v-reveal="160" class="min-w-0 [perspective:1400px]">
                <div
                    v-glass-light
                    class="glass rounded-[22px] p-2 transition-transform duration-200 ease-out"
                    :style="{
                        transform: `rotateX(${tilt.x}deg) rotateY(${tilt.y}deg)`,
                    }"
                    @pointermove="onMove"
                    @pointerleave="onLeave"
                >
                    <div class="flex items-center gap-2 px-3 pt-1.5 pb-3">
                        <i class="size-2.5 rounded-full bg-white/15" />
                        <i class="size-2.5 rounded-full bg-white/15" />
                        <i class="size-2.5 rounded-full bg-white/15" />
                        <span
                            class="ml-3 rounded-full bg-white/5 px-3 py-0.5 font-mono text-xs text-neutral-500"
                            >app.vintus.com.br/{{ active.slug }}</span
                        >
                    </div>
                    <div
                        class="relative aspect-[16/10] overflow-hidden rounded-[14px] bg-neutral-950"
                    >
                        <Transition name="shot" mode="out-in">
                            <img
                                v-if="currentImage"
                                :key="currentImage.src"
                                :src="currentImage.src"
                                :alt="`${active.name} — ${currentImage.label}`"
                                loading="lazy"
                                decoding="async"
                                class="absolute inset-0 size-full object-cover object-top"
                            />
                            <div
                                v-else
                                :key="active.slug"
                                class="absolute inset-0 grid place-items-center text-center"
                            >
                                <div>
                                    <div class="text-sm text-neutral-400">
                                        Imagens do {{ active.name }}
                                    </div>
                                    <div
                                        class="mt-1 font-mono text-xs text-neutral-600"
                                    >
                                        public/images/projetos/{{
                                            active.slug
                                        }}/
                                    </div>
                                </div>
                            </div>
                        </Transition>
                    </div>
                </div>

                <div
                    v-if="active.images.length > 1"
                    class="glass mt-5 inline-flex flex-wrap gap-1 rounded-full p-1"
                >
                    <button
                        v-for="(img, i) in active.images"
                        :key="img.src"
                        type="button"
                        class="rounded-full px-3.5 py-1.5 text-xs transition-all duration-300"
                        :class="
                            i === imageIndex
                                ? 'bg-white text-black shadow-[0_4px_20px_rgb(255_255_255/0.25)]'
                                : 'text-neutral-400 hover:text-white'
                        "
                        @click="imageIndex = i"
                    >
                        {{ img.label }}
                    </button>
                </div>

                <div class="mt-4 flex flex-wrap gap-2">
                    <TransitionGroup name="shot">
                        <span
                            v-for="h in active.highlights"
                            :key="active.slug + h"
                            class="rounded-full border border-white/10 bg-white/[0.03] px-3 py-1 text-xs text-neutral-400"
                            >{{ h }}</span
                        >
                    </TransitionGroup>
                </div>
                <Link
                    :href="`/solucoes/${active.slug}`"
                    class="mt-6 inline-block text-[13.5px] text-neutral-300 underline-offset-4 hover:text-white hover:underline"
                    >Saiba mais sobre {{ active.name }} →</Link
                >
            </div>
        </div>
    </section>
</template>
