<script setup lang="ts">
import PageHeader from '@/components/landing/PageHeader.vue';
import SiteLayout from '@/layouts/SiteLayout.vue';
import { whatsappLink } from '@/lib/whatsapp';

defineProps<{ seoTitle: string }>();
</script>

<template>
    <SiteLayout :title="seoTitle">
        <PageHeader
            eyebrow="Contato"
            title="Fale com a Vintus"
            lead="30 minutos de conversa, sem compromisso. Conta o problema e a gente mostra o caminho."
            :crumbs="[{ label: 'Contato' }]"
        />
        <section class="grid gap-4 pb-32 md:grid-cols-3">
            <a
                v-reveal
                v-glass-light
                :href="whatsappLink()"
                target="_blank"
                rel="noopener"
                class="glass rounded-3xl p-7 transition hover:scale-[1.01]"
            >
                <h2 class="font-mono text-xs tracking-wide text-neutral-500">
                    WHATSAPP
                </h2>
                <p class="mt-3 text-2xl font-medium tracking-tight">
                    (75) 98835-1050
                </p>
                <p class="mt-2 text-sm text-neutral-400">
                    Clique para abrir a conversa com mensagem pronta.
                </p>
            </a>
            <a
                v-reveal="120"
                v-glass-light
                href="mailto:contato@vintus.com.br"
                class="glass rounded-3xl p-7 transition hover:scale-[1.01]"
            >
                <h2 class="font-mono text-xs tracking-wide text-neutral-500">
                    E-MAIL
                </h2>
                <p class="mt-3 text-2xl font-medium tracking-tight break-all">
                    contato@vintus.com.br
                </p>
            </a>
            <div v-reveal="240" v-glass-light class="glass rounded-3xl p-7">
                <h2 class="font-mono text-xs tracking-wide text-neutral-500">
                    ONDE ESTAMOS
                </h2>
                <p class="mt-3 text-2xl font-medium tracking-tight">
                    Salvador, BA
                </p>
                <p class="mt-2 text-sm text-neutral-400">
                    Atendimento em toda a Bahia e no Brasil, presencial ou
                    remoto.
                </p>
            </div>
        </section>
    </SiteLayout>
</template>
