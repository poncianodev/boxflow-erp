<script setup>
import { ref } from "vue";

const count = ref(0);
</script>

<template>
    <section
        aria-labelledby="example-title"
        class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
    >
        <h2 id="example-title" class="text-lg font-semibold text-slate-900">
            Vue 3 está pronto
        </h2>
        <p class="mt-2 text-sm leading-6 text-slate-600">
            Use este componente como ponto de partida para as próximas telas do
            sistema.
        </p>
        <button
            class="mt-5 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
            type="button"
            @click="count++"
        >
            Exemplo interativo: {{ count }}
        </button>
    </section>
</template>
