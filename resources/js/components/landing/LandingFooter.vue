<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { products } from '@/data/products';
import { whatsappLink } from '@/lib/whatsapp';
</script>

<template>
    <footer
        class="grid gap-8 border-t border-neutral-900 py-10 text-[13px] text-neutral-500 sm:grid-cols-2 md:grid-cols-4"
    >
        <div>
            <div class="mb-3 text-neutral-300">Vintus</div>
            <p>Tecnologia que evolui.</p>
            <p class="mt-1">Salvador, BA · atendimento em todo o Brasil</p>
        </div>
        <nav aria-label="Soluções">
            <div class="mb-3 text-neutral-300">Soluções</div>
            <ul class="grid gap-1.5">
                <li v-for="p in products" :key="p.slug">
                    <Link
                        :href="`/solucoes/${p.slug}`"
                        class="hover:text-neutral-300"
                        >{{ p.name }}</Link
                    >
                </li>
            </ul>
        </nav>
        <nav aria-label="Empresa">
            <div class="mb-3 text-neutral-300">Empresa</div>
            <ul class="grid gap-1.5">
                <li>
                    <Link href="/sobre" class="hover:text-neutral-300"
                        >Sobre</Link
                    >
                </li>
                <li>
                    <Link href="/portfolio" class="hover:text-neutral-300"
                        >Portfólio</Link
                    >
                </li>
                <li>
                    <Link href="/contato" class="hover:text-neutral-300"
                        >Contato</Link
                    >
                </li>
                <li>
                    <Link href="/#perguntas" class="hover:text-neutral-300"
                        >Perguntas frequentes</Link
                    >
                </li>
            </ul>
        </nav>
        <div>
            <div class="mb-3 text-neutral-300">Contato</div>
            <ul class="grid gap-1.5">
                <li>
                    <a
                        :href="whatsappLink()"
                        target="_blank"
                        rel="noopener"
                        class="hover:text-neutral-300"
                        >WhatsApp (75) 98835-1050</a
                    >
                </li>
                <li>
                    <a
                        href="mailto:contato@vintus.com.br"
                        class="hover:text-neutral-300"
                        >contato@vintus.com.br</a
                    >
                </li>
            </ul>
            <p class="mt-4">© {{ new Date().getFullYear() }} Vintus</p>
        </div>
    </footer>
</template>
