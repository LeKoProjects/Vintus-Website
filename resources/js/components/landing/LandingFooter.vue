<script setup lang="ts">
import { products } from '@/data/products';
</script>

<template>
    <footer
        class="flex flex-col gap-3 border-t border-neutral-900 py-8 text-[12.5px] text-neutral-600 md:flex-row md:justify-between"
    >
        <span>© {{ new Date().getFullYear() }} Vintus · Salvador, BA</span>
        <span>{{ products.map((p) => p.name).join(' · ') }}</span>
        <a href="mailto:contato@vintus.com.br" class="hover:text-neutral-400"
            >contato@vintus.com.br</a
        >
    </footer>
</template>
