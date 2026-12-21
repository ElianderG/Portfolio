<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    project: {
        type: Object,
        required: true,
    },
    next: {
        type: Object,
        default: null,
    },
});

const shots = computed(() => {
    if (props.project.images?.length) {
        return props.project.images;
    }

    if (props.project.image) {
        return [{ src: props.project.image, alt: `Tela inicial de ${props.project.title}` }];
    }

    return [];
});

const gallery = computed(() => shots.value.slice(1));

const categoryLabel = computed(() => (
    props.project.category === 'entretenimento' ? 'Entretenimento' : 'Profissional'
));
</script>

<template>
    <article>
        <Head :title="project.title">
            <meta head-key="description" name="description" :content="project.summary">
        </Head>

        <div class="mx-auto max-w-6xl px-6 pt-12 md:pt-16">
            <Link class="font-mono text-xs tracking-[0.18em] text-muted uppercase hover:text-ink" href="/#trabalho">
                ← Trabalho
            </Link>

            <p class="mt-10 font-mono text-xs tracking-[0.22em] text-muted uppercase">
                {{ categoryLabel }}
            </p>
            <h1 class="mt-4 max-w-4xl font-serif text-5xl tracking-tight md:text-7xl">
                {{ project.title }}
            </h1>
            <p class="mt-6 max-w-2xl text-lg leading-relaxed text-muted">
                {{ project.summary }}
            </p>

            <div v-if="project.url || project.repository_url" class="mt-8 flex flex-wrap gap-3">
                <a
                    v-if="project.url"
                    class="inline-flex h-12 items-center rounded-full bg-ink px-5 font-medium text-paper transition hover:bg-white"
                    :href="project.url"
                    rel="noopener noreferrer"
                    target="_blank"
                >
                    Abrir o site
                </a>
                <a
                    v-if="project.repository_url"
                    class="inline-flex h-12 items-center rounded-full border border-line px-5 font-medium transition hover:border-ink"
                    :href="project.repository_url"
                    rel="noopener noreferrer"
                    target="_blank"
                >
                    Ver o código
                </a>
            </div>
        </div>

        <div v-if="shots.length" class="mx-auto mt-12 max-w-6xl px-6">
            <img
                :src="shots[0].src"
                :alt="shots[0].alt"
                class="w-full border border-line"
            >
        </div>

        <div class="mx-auto grid max-w-6xl gap-12 px-6 py-16 md:grid-cols-[minmax(0,1fr)_16rem] md:py-20">
            <div class="max-w-2xl text-lg leading-relaxed whitespace-pre-line">
                {{ project.description }}
            </div>
            <aside v-if="project.stack.length" class="border-t border-line pt-6 md:border-t-0 md:border-l md:pt-0 md:pl-8">
                <p class="font-mono text-xs tracking-[0.18em] text-muted uppercase">Stack</p>
                <ul class="mt-4 space-y-2 text-sm">
                    <li v-for="item in project.stack" :key="item">{{ item }}</li>
                </ul>
            </aside>
        </div>

        <div v-if="gallery.length" class="mx-auto grid max-w-6xl gap-6 px-6 pb-16 md:grid-cols-2">
            <figure v-for="shot in gallery" :key="shot.src">
                <img
                    :src="shot.src"
                    :alt="shot.alt"
                    class="w-full border border-line"
                >
                <figcaption class="mt-2 text-sm text-muted">
                    {{ shot.alt }}
                </figcaption>
            </figure>
        </div>

        <Link
            v-if="next"
            :href="next.href"
            prefetch
            class="group block border-t border-line"
        >
            <span class="mx-auto flex max-w-6xl items-end justify-between gap-6 px-6 py-10">
                <span>
                    <span class="font-mono text-xs tracking-[0.18em] text-muted uppercase">Próximo</span>
                    <span class="mt-3 block font-serif text-4xl tracking-tight md:text-5xl">{{ next.title }}</span>
                </span>
                <span class="text-sm text-muted transition group-hover:text-ink">Ver case</span>
            </span>
        </Link>
    </article>
</template>
