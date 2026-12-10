<script setup lang="ts">
import { ref } from 'vue';
import { whatsappLink } from '@/lib/whatsapp';

const contato = ref('');
const agendar = () => {
    window.open(whatsappLink(contato.value), '_blank', 'noopener');
};
const points = [
    { x: 60, y: 56, label: 'Antes · 3h40' },
    { x: 160, y: 96, label: 'Vintus Chat' },
    { x: 300, y: 200, label: 'Agendamento online' },
    { x: 440, y: 282, label: 'Helpdesk' },
    { x: 560, y: 318, label: 'Notificações' },
];
const notes = [
    { x: 180, y: 150, text: '• chatbot faz a triagem' },
    { x: 320, y: 245, text: '• paciente marca sozinho' },
    { x: 190, y: 300, text: '• confirmação automática' },
];
const yLabels = ['4h', '3h', '2h', '1h', '0'];
const xLabels = ['S1', 'S3', 'S5', 'S7', 'S9', 'S12'];
// atraso de cada ponto acompanha o desenho da linha
const delay = (i: number) => `${0.5 + i * 0.35}s`;
</script>

<template>
    <section
        class="grid items-center gap-16 py-20 lg:grid-cols-[440px_1fr] lg:py-28"
    >
        <div>
            <h1
                v-reveal
                class="text-[40px] leading-[1.04] font-medium tracking-[-0.04em] sm:text-[54px]"
            >
                Os sistemas da sua empresa, funcionando juntos.
            </h1>
            <p
                v-reveal="120"
                class="mt-6 text-base leading-relaxed text-neutral-400"
            >
                Chat com chatbot, ponto, agendamento e pagamentos num lugar só.
                A gente implanta com o seu time, conecta o que você já usa e
                acompanha os números.
            </p>
            <p
                v-reveal="200"
                class="mt-4 text-base leading-relaxed text-neutral-400"
            >
                Se em 30 dias não reduzir seu tempo de atendimento, você não
                paga.
            </p>
            <form
                v-reveal="280"
                v-glass-light
                class="glass mt-9 flex w-full max-w-[420px] items-center rounded-full py-1.5 pr-1.5 pl-5"
                @submit.prevent="agendar"
            >
                <input
                    v-model="contato"
                    type="text"
                    placeholder="E-mail ou empresa"
                    aria-label="E-mail ou empresa"
                    class="flex-1 bg-transparent text-sm text-white outline-none placeholder:text-neutral-500"
                />
                <button
                    type="submit"
                    class="rounded-full bg-white px-4 py-2 text-[13.5px] font-medium text-black transition hover:scale-[1.03] active:scale-[0.98]"
                >
                    Agendar conversa
                </button>
            </form>
        </div>

        <div v-reveal="150" class="relative min-w-0">
            <div
                v-glass-light
                class="glass glass-blur glass-sheen rounded-[28px] p-6 sm:p-8"
            >
                <div class="mb-6 flex items-center gap-3">
                    <div
                        class="grid size-9 place-items-center rounded-xl border border-dashed border-white/20 text-neutral-400"
                    >
                        +
                    </div>
                    <div>
                        <div class="font-medium">Tempo médio de resposta</div>
                        <div class="text-[12.5px] text-neutral-500">
                            Clínica em Salvador · 12 semanas com a Vintus
                        </div>
                    </div>
                </div>
                <svg
                    viewBox="0 0 640 400"
                    class="h-auto w-full overflow-visible"
                >
                    <g stroke="rgb(255 255 255 / 0.07)">
                        <line
                            v-for="(_, i) in yLabels"
                            :key="i"
                            x1="40"
                            :y1="40 + i * 80"
                            x2="630"
                            :y2="40 + i * 80"
                        />
                    </g>
                    <g
                        fill="#666"
                        font-size="10"
                        font-family="ui-monospace,monospace"
                    >
                        <text
                            v-for="(l, i) in yLabels"
                            :key="l"
                            x="0"
                            :y="44 + i * 80"
                        >
                            {{ l }}
                        </text>
                        <text
                            v-for="(l, i) in xLabels"
                            :key="l"
                            :x="60 + i * 110"
                            y="385"
                        >
                            {{ l }}
                        </text>
                    </g>
                    <g stroke="rgb(255 255 255 / 0.15)" stroke-dasharray="2 3">
                        <line
                            v-for="(p, i) in points.slice(1)"
                            :key="p.label"
                            class="chart-pop"
                            :style="{ '--d': delay(i + 1) }"
                            :x1="p.x"
                            :y1="p.y"
                            :x2="p.x"
                            y2="360"
                        />
                    </g>
                    <defs>
                        <linearGradient id="hero-line" x1="0" x2="1">
                            <stop offset="0" stop-color="#fff" />
                            <stop offset="1" stop-color="#5b9bff" />
                        </linearGradient>
                    </defs>
                    <path
                        class="chart-line"
                        pathLength="1"
                        d="M60 56 C110 66,130 84,160 96 S250 170,300 200 S400 268,440 282 S520 312,560 318 S610 326,620 327"
                        stroke="url(#hero-line)"
                        stroke-width="2"
                        fill="none"
                    />
                    <g
                        v-for="(p, i) in points"
                        :key="p.label"
                        class="chart-pop"
                        :style="{ '--d': delay(i) }"
                    >
                        <circle :cx="p.x" :cy="p.y" r="3.5" fill="#fff" />
                        <text
                            font-size="12"
                            fill="#eee"
                            :x="i === 4 ? p.x - 40 : p.x + 12"
                            :y="i === 4 ? p.y - 12 : p.y - 4"
                        >
                            {{ p.label }}
                        </text>
                    </g>
                    <g class="chart-pop" style="--d: 2.3s">
                        <circle
                            cx="620"
                            cy="327"
                            r="10"
                            fill="#0066FF"
                            opacity="0.25"
                        />
                        <circle cx="620" cy="327" r="4.5" fill="#0066FF" />
                        <text x="572" y="350" font-size="12" fill="#5b9bff">
                            14 min
                        </text>
                    </g>
                    <g font-size="11" fill="#6b6b6b">
                        <text
                            v-for="(n, i) in notes"
                            :key="n.text"
                            class="chart-pop"
                            :style="{ '--d': delay(i + 1.5) }"
                            :x="n.x"
                            :y="n.y"
                        >
                            {{ n.text }}
                        </text>
                    </g>
                </svg>
            </div>

            <div
                class="glass float absolute -bottom-6 left-4 rounded-2xl px-4 py-3 sm:-left-8"
            >
                <div class="text-[11px] text-neutral-400">
                    Tempo de resposta
                </div>
                <div class="text-xl font-medium tracking-tight">
                    −71%
                    <span class="text-sm text-[#5b9bff]">em 12 semanas</span>
                </div>
            </div>
            <div
                class="glass float absolute -top-5 right-6 hidden items-center gap-2 rounded-full px-3.5 py-2 text-xs sm:flex"
                style="animation-delay: -3s"
            >
                <span
                    class="size-2 rounded-full bg-emerald-400 shadow-[0_0_10px] shadow-emerald-400"
                />
                Chat online · 3 na fila
            </div>
        </div>
    </section>
</template>
