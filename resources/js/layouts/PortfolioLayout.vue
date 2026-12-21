<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import SocialLinks from '../components/SocialLinks.vue';

const page = usePage();
const profile = computed(() => page.props.profile);
const menuOpen = ref(false);
const year = new Date().getFullYear();

const links = [
    { href: '/#trabalho', label: 'Trabalho' },
    { href: '/#stack', label: 'Stack' },
    { href: '/#contato', label: 'Contato' },
];

watch(() => page.url, () => {
    menuOpen.value = false;
});
</script>

<template>
    <div class="min-h-screen">
        <a
            href="#conteudo"
            class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-40 focus:bg-ink focus:px-3 focus:py-2 focus:text-paper"
        >
            Ir para o conteúdo
        </a>

        <header class="sticky top-0 z-30 border-b border-line bg-paper/85 backdrop-blur-xl">
            <div class="mx-auto flex h-[4.25rem] max-w-6xl items-center justify-between gap-6 px-6">
                <Link :href="profile.home" class="shrink-0" @click="menuOpen = false">
                    <img src="/brand/logo.svg" alt="Eliander Gomes" class="h-10 w-auto">
                </Link>

                <nav class="hidden items-center gap-8 text-sm md:flex">
                    <a
                        v-for="link in links"
                        :key="link.href"
                        class="text-muted transition hover:text-ink"
                        :href="link.href"
                    >
                        {{ link.label }}
                    </a>
                    <a
                        class="inline-flex h-10 items-center rounded-full bg-ink px-4 text-sm font-medium text-paper transition hover:bg-white"
                        href="/#contato"
                    >
                        Falar de um projeto
                    </a>
                </nav>

                <button
                    type="button"
                    class="inline-flex h-10 items-center rounded-full border border-line px-3 text-sm text-ink md:hidden"
                    :aria-expanded="menuOpen"
                    aria-controls="menu-mobile"
                    @click="menuOpen = !menuOpen"
                >
                    {{ menuOpen ? 'Fechar' : 'Menu' }}
                </button>
            </div>

            <div
                v-if="menuOpen"
                id="menu-mobile"
                class="border-t border-line px-6 py-4 md:hidden"
            >
                <nav class="flex flex-col gap-1 text-base">
                    <a
                        v-for="link in links"
                        :key="link.href"
                        class="py-2 text-muted"
                        :href="link.href"
                        @click="menuOpen = false"
                    >
                        {{ link.label }}
                    </a>
                    <a
                        class="mt-2 inline-flex h-11 items-center justify-center rounded-full bg-ink px-4 font-medium text-paper"
                        href="/#contato"
                        @click="menuOpen = false"
                    >
                        Falar de um projeto
                    </a>
                </nav>
            </div>
        </header>

        <main id="conteudo">
            <slot />
        </main>

        <footer class="border-t border-line">
            <div class="mx-auto flex max-w-6xl flex-col gap-6 px-6 py-10 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="font-medium">{{ profile.name }}</p>
                    <p class="mt-1 text-sm text-muted">{{ profile.role }} · {{ profile.location }}</p>
                    <p class="mt-4 font-mono text-xs tracking-[0.16em] text-muted uppercase">© {{ year }}</p>
                </div>
                <SocialLinks :profile="profile" variant="icons" />
            </div>
        </footer>
    </div>
</template>
