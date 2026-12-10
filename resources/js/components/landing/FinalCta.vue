<script setup lang="ts">
import { whatsappLink } from '@/lib/whatsapp';
</script>

<template>
    <section id="contato" class="scroll-mt-28 pb-28">
        <div
            v-reveal
            v-glass-light
            class="glass glass-sheen relative overflow-hidden rounded-[32px] px-8 py-14 sm:px-14 sm:py-20"
        >
            <div class="blob -right-32 -bottom-56 size-[640px] opacity-50" />
            <div class="relative">
                <h2
                    class="text-[36px] leading-[1.08] font-medium tracking-[-0.035em] sm:text-[52px]"
                >
                    Comece por um problema.<br />
                    <span class="text-neutral-400"
                        >A gente cuida do resto.</span
                    >
                </h2>
                <p class="mt-5 mb-8 text-base text-neutral-400">
                    30 minutos de conversa, sem compromisso.
                </p>
                <div class="flex flex-wrap gap-2.5">
                    <a
                        :href="whatsappLink()"
                        target="_blank"
                        rel="noopener"
                        class="rounded-full bg-white px-5 py-2.5 text-[13.5px] font-medium text-black transition hover:scale-[1.03] active:scale-[0.98]"
                        >Agendar conversa</a
                    >
                    <a
                        href="/solucoes"
                        class="glass rounded-full px-5 py-2.5 text-[13.5px] transition hover:scale-[1.03] active:scale-[0.98]"
                        >Ver soluções</a
                    >
                </div>
            </div>
        </div>
    </section>
</template>
