<script setup lang="ts">
const steps = [
    {
        n: '01 — Semana 1',
        title: 'Diagnóstico',
        text: 'Sentamos com o seu time, mapeamos os sistemas e onde o tempo está indo embora.',
    },
    {
        n: '02 — Semanas 2–3',
        title: 'Implantação',
        text: 'Ativamos só o que faz sentido e conectamos com o que você já usa.',
    },
    {
        n: '03 — Todo mês',
        title: 'Acompanhamento',
        text: 'Relatório com números reais: tempo de resposta, chamados, disponibilidade.',
    },
];
</script>

<template>
    <section id="como-funciona" class="scroll-mt-28 pb-32">
        <div
            v-reveal
            class="mb-6 font-mono text-xs tracking-wide text-neutral-500"
        >
            COMO FUNCIONA
        </div>
        <div class="grid gap-4 md:grid-cols-3">
            <div
                v-for="(s, i) in steps"
                :key="s.title"
                v-reveal="i * 120"
                v-glass-light
                class="glass rounded-3xl p-7"
            >
                <span class="font-mono text-xs text-neutral-500">{{
                    s.n
                }}</span>
                <h3 class="mt-3.5 mb-2.5 text-xl font-medium tracking-tight">
                    {{ s.title }}
                </h3>
                <p class="text-[14.5px] leading-relaxed text-neutral-400">
                    {{ s.text }}
                </p>
            </div>
        </div>
    </section>
</template>
