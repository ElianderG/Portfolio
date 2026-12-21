<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    project: {
        type: Object,
        required: true,
    },
    index: {
        type: String,
        required: true,
    },
    featured: {
        type: Boolean,
        default: false,
    },
});
</script>

<template>
    <Link
        :href="project.href"
        prefetch
        class="group grid gap-6 lg:grid-cols-[minmax(0,1.35fr)_minmax(0,0.8fr)] lg:items-end lg:gap-10"
    >
        <span class="block min-w-0 overflow-hidden border border-line bg-black">
            <img
                v-if="project.image"
                :src="project.image"
                :alt="`Tela de ${project.title}`"
                class="aspect-[16/9] w-full bg-black object-contain transition duration-500 group-hover:scale-[1.02]"
            >
            <span
                v-else
                class="grid aspect-[16/9] place-items-center font-mono text-xs tracking-[0.18em] text-muted uppercase"
            >
                Sem imagem
            </span>
        </span>

        <span class="block min-w-0 lg:pb-1">
            <span class="flex items-baseline justify-between gap-4">
                <span class="font-mono text-xs tracking-[0.18em] text-muted">{{ index }}</span>
                <span class="text-sm text-muted transition group-hover:text-ink">Ver case</span>
            </span>
            <span
                class="mt-3 block font-serif tracking-tight text-balance"
                :class="featured ? 'text-4xl lg:text-5xl' : 'text-3xl lg:text-4xl'"
            >
                {{ project.title }}
            </span>
            <span class="mt-3 block max-w-xl leading-relaxed text-muted">
                {{ project.summary }}
            </span>
            <span v-if="project.stack.length" class="mt-5 block font-mono text-xs tracking-wide text-ink/55">
                {{ project.stack.join('  ·  ') }}
            </span>
        </span>
    </Link>
</template>
