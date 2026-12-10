<script setup lang="ts">
import FinalCta from '@/components/landing/FinalCta.vue';
import HowItWorks from '@/components/landing/HowItWorks.vue';
import PageHeader from '@/components/landing/PageHeader.vue';
import SiteLayout from '@/layouts/SiteLayout.vue';

defineProps<{ seoTitle: string }>();

const pillars = [
    {
        title: 'Soluções em nuvem',
        text: 'Os sistemas rodam na web: o time acessa do computador ou do celular, sem instalar nada.',
    },
    {
        title: 'Segurança em primeiro lugar',
        text: 'Backup automático, cópia externa e acesso por perfil. Cada setor vê só o que é dele.',
    },
    {
        title: 'Inovação contínua',
        text: 'Acompanhamento todo mês com números reais e melhorias a partir do uso do dia a dia.',
    },
];
</script>

<template>
    <SiteLayout :title="seoTitle">
        <PageHeader
            eyebrow="Sobre a Vintus"
            title="Tecnologia que conecta, automatiza e evolui."
            lead="A Vintus é uma empresa de tecnologia de Salvador, BA. A gente implanta sistemas próprios para empresas (atendimento, ponto, agenda, cobranças, chamados e backup) e cuida para que tudo funcione junto."
            :crumbs="[{ label: 'Sobre' }]"
        />
        <section class="grid gap-4 pb-32 md:grid-cols-3">
            <div
                v-for="(p, i) in pillars"
                :key="p.title"
                v-reveal="i * 120"
                v-glass-light
                class="glass rounded-3xl p-7"
            >
                <h2 class="mb-2.5 text-xl font-medium tracking-tight">
                    {{ p.title }}
                </h2>
                <p class="text-[14.5px] leading-relaxed text-neutral-400">
                    {{ p.text }}
                </p>
            </div>
        </section>
        <HowItWorks />
        <FinalCta />
    </SiteLayout>
</template>
