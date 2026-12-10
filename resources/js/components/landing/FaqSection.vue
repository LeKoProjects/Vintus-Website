<script setup lang="ts">
defineProps<{ items: { q: string; a: string }[] }>();
</script>

<template>
    <section id="perguntas" class="scroll-mt-28 pb-32">
        <div
            v-reveal
            class="mb-6 font-mono text-xs tracking-wide text-neutral-500"
        >
            PERGUNTAS FREQUENTES
        </div>
        <div class="grid gap-3">
            <details
                v-for="(f, i) in items"
                :key="f.q"
                v-reveal="i * 60"
                class="glass group rounded-2xl px-6 py-5"
            >
                <summary
                    class="flex cursor-pointer list-none items-center justify-between gap-4 text-[17px] font-medium"
                >
                    <h3>{{ f.q }}</h3>
                    <span
                        class="text-neutral-500 transition group-open:rotate-45"
                        aria-hidden="true"
                        >+</span
                    >
                </summary>
                <p class="mt-3 text-[15px] leading-relaxed text-neutral-400">
                    {{ f.a }}
                </p>
            </details>
        </div>
    </section>
</template>
