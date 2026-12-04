<script setup lang="ts">
const stats = [
    { value: '-71%', label: 'tempo médio de resposta' },
    { value: '100%', label: 'disponibilidade dos servidores' },
    { value: '3 semanas', label: 'da conversa até o sistema rodando' },
];
</script>

<template>
    <section id="clientes" class="scroll-mt-28">
        <div
            class="grid items-end gap-10 pb-32 lg:grid-cols-[1fr_300px] lg:gap-20"
        >
            <blockquote
                v-reveal
                class="text-[26px] leading-snug tracking-tight sm:text-[34px]"
            >
                “O chatbot marca as consultas sozinho e o ponto fecha o mês sem
                planilha. A recepção finalmente respira.”
            </blockquote>
            <div
                v-reveal="150"
                class="border-l border-white/10 pl-5 text-[13.5px] leading-relaxed text-neutral-400"
            >
                <div class="font-medium text-white">
                    Coordenadora administrativa
                </div>
                Clínica de imagem, Salvador<br />Cliente desde 2025
            </div>
        </div>
        <div class="mb-32 grid gap-4 sm:grid-cols-3">
            <div
                v-for="(s, i) in stats"
                :key="s.label"
                v-reveal="i * 120"
                v-glass-light
                class="glass rounded-3xl p-7"
            >
                <div class="text-[44px] font-medium tracking-[-0.035em]">
                    {{ s.value }}
                </div>
                <div class="text-[13.5px] text-neutral-400">{{ s.label }}</div>
            </div>
        </div>
    </section>
</template>
