<script setup lang="ts">
withDefaults(defineProps<{ size?: number; text?: boolean }>(), {
    size: 22,
    text: true,
});
</script>

<template>
    <span class="inline-flex items-center gap-2 font-semibold tracking-tight">
        <svg
            :width="size"
            :height="size * 0.8"
            viewBox="0 0 100 80"
            aria-hidden="true"
        >
            <path d="M2 4h26l22 50-13 22z" fill="#fff" />
            <path d="M50 54 72 4h26L60 76H44z" fill="#0066FF" />
        </svg>
        <span v-if="text" class="text-[17px]">vintus</span>
    </span>
</template>
