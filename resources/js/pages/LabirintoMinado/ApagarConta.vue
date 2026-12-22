<script setup>
import { Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const email = computed(() => usePage().props.profile.email);
</script>

<template>
    <article>
        <Head title="Apagar conta — Labirinto Minado">
            <meta
                head-key="description"
                name="description"
                content="Como apagar a conta e os dados na nuvem do jogo Labirinto Minado."
            >
            <meta head-key="robots" name="robots" content="noindex, follow">
        </Head>

        <div class="mx-auto max-w-3xl px-6 py-12 md:py-16" id="conteudo">
            <p class="font-mono text-xs tracking-[0.22em] text-muted uppercase">
                Labirinto Minado
            </p>
            <h1 class="mt-4 font-serif text-4xl tracking-tight text-ink md:text-5xl">
                Apagar conta
            </h1>
            <p class="mt-4 text-sm text-muted">
                Use esta página se quiser excluir a conta Google ligada ao jogo e os dados guardados na nuvem.
            </p>

            <div class="mt-12 space-y-10 text-base leading-relaxed text-ink/90">
                <section class="space-y-3">
                    <h2 class="font-serif text-2xl text-ink">
                        No aplicativo
                    </h2>
                    <p class="text-muted">
                        Abra <span class="text-ink/90">Contas</span>, entre com o Google se ainda não estiver conectado
                        e toque em <span class="text-ink/90">Apagar conta</span>. A exclusão remove o progresso na nuvem,
                        os diamantes e as skins da conta.
                    </p>
                </section>

                <section class="space-y-3">
                    <h2 class="font-serif text-2xl text-ink">
                        Por e-mail
                    </h2>
                    <p class="text-muted">
                        Se não conseguir usar o app, escreva para
                        <a class="text-ink underline decoration-line underline-offset-4 hover:decoration-ink" :href="`mailto:${email}?subject=Labirinto%20Minado%20%E2%80%94%20exclus%C3%A3o%20de%20dados`">{{ email }}</a>
                        com o assunto “Labirinto Minado — exclusão de dados”. Informe o e-mail da conta Google usada no jogo.
                    </p>
                </section>

                <section class="space-y-3">
                    <h2 class="font-serif text-2xl text-ink">
                        O que permanece
                    </h2>
                    <p class="text-muted">
                        Os dados só do aparelho somem ao desinstalar o jogo. Depois de apagar a conta, pode ficar um resumo
                        técnico embaralhado do identificador Google, só para a recompensa de primeira conexão não se repetir.
                        Detalhes na
                        <a class="text-ink underline decoration-line underline-offset-4 hover:decoration-ink" href="/labirintominado/politica">política de privacidade</a>.
                    </p>
                </section>
            </div>
        </div>
    </article>
</template>
