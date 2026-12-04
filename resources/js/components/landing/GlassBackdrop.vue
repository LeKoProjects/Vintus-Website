<template>
    <!-- Fundo estático: gradientes radiais, sem blur nem animação (leve para a GPU). -->
    <div
        class="pointer-events-none absolute inset-0 overflow-hidden"
        aria-hidden="true"
    >
        <div class="blob top-[0%] right-[-10%] size-[900px]" />
        <div
            class="blob top-[10%] right-[25%] size-[520px]"
            style="--blob: #8b5cf6"
        />
        <div
            class="blob top-[38%] left-[-15%] size-[800px] opacity-25"
            style="--blob: #0047d6"
        />
        <div
            class="blob top-[62%] right-[-10%] size-[700px] opacity-25"
            style="--blob: #8b5cf6"
        />
        <div class="blob bottom-[0%] left-[15%] size-[760px] opacity-30" />
    </div>
</template>
