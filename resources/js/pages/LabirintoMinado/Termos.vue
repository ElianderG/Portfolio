<script setup>
import { Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

defineProps({
    updatedAt: {
        type: String,
        required: true,
    },
});

const email = computed(() => usePage().props.profile.email);
</script>

<template>
    <article>
        <Head title="Termos de serviço — Labirinto Minado">
            <meta
                head-key="description"
                name="description"
                content="Termos de serviço do aplicativo Labirinto Minado para Android."
            >
            <meta head-key="robots" name="robots" content="noindex, follow">
        </Head>

        <div class="mx-auto max-w-3xl px-6 py-12 md:py-16" id="conteudo">
            <p class="font-mono text-xs tracking-[0.22em] text-muted uppercase">
                Labirinto Minado
            </p>
            <h1 class="mt-4 font-serif text-4xl tracking-tight text-ink md:text-5xl">
                Termos de serviço
            </h1>
            <p class="mt-4 text-sm text-muted">
                Última atualização: {{ updatedAt }}
            </p>

            <div class="mt-12 space-y-10 text-base leading-relaxed text-ink/90">
                <section class="space-y-3">
                    <p>
                        Estes termos valem para o jogo <strong class="font-medium text-ink">Labirinto Minado</strong>
                        (pacote <code class="rounded bg-line px-1.5 py-0.5 font-mono text-sm text-muted">com.eliander.labirintominado</code>).
                        Ao instalar ou usar o app, você concorda com eles.
                    </p>
                    <p class="text-muted">
                        Responsável: Eliander Gomes — contato:
                        <a class="text-ink underline decoration-line underline-offset-4 hover:decoration-ink" :href="`mailto:${email}`">{{ email }}</a>
                    </p>
                </section>

                <section class="space-y-3">
                    <h2 class="font-serif text-2xl text-ink">
                        O jogo
                    </h2>
                    <p class="text-muted">
                        Labirinto Minado é um jogo para Android. Dá para jogar sem conta e sem internet.
                        O login com Google é opcional e serve para salvar o progresso na nuvem, guardar diamantes
                        e permitir a exclusão da conta.
                    </p>
                </section>

                <section class="space-y-3">
                    <h2 class="font-serif text-2xl text-ink">
                        Conta
                    </h2>
                    <p class="text-muted">
                        Se você entrar com o Google, a conta fica ligada a esse login. Você é responsável pelo uso
                        do aparelho e da conta. Pode apagar a conta no app ou pela página
                        <a class="text-ink underline decoration-line underline-offset-4 hover:decoration-ink" href="/labirintominado/apagar-conta">/labirintominado/apagar-conta</a>.
                    </p>
                </section>

                <section class="space-y-3">
                    <h2 class="font-serif text-2xl text-ink">
                        Moedas, diamantes e itens
                    </h2>
                    <p class="text-muted">
                        Moedas, diamantes, itens, vidas e skins são itens virtuais do jogo. Não são dinheiro,
                        não podem ser trocados por dinheiro e não podem ser transferidos para outra pessoa.
                        Diamantes comprados entram na conta depois da confirmação da Google Play.
                    </p>
                </section>

                <section class="space-y-3">
                    <h2 class="font-serif text-2xl text-ink">
                        Compras
                    </h2>
                    <p class="text-muted">
                        As compras de diamantes são feitas pela Google Play. Preço, pagamento, reembolso e
                        impostos seguem as regras da Google Play. Comprar diamantes exige login, para a compra
                        não se perder se o app for reinstalado.
                    </p>
                </section>

                <section class="space-y-3">
                    <h2 class="font-serif text-2xl text-ink">
                        Uso permitido
                    </h2>
                    <p class="text-muted">
                        Use o jogo só para entretenimento pessoal. Não tente fraudar compras, alterar o app
                        para obter vantagem indevida, atacar o servidor nem usar o jogo de forma ilegal.
                    </p>
                </section>

                <section class="space-y-3">
                    <h2 class="font-serif text-2xl text-ink">
                        Propriedade
                    </h2>
                    <p class="text-muted">
                        O jogo, a arte, os textos e o código pertencem a Eliander Gomes. Estes termos não
                        transferem essa propriedade. Você recebe só o direito de usar o app.
                    </p>
                </section>

                <section class="space-y-3">
                    <h2 class="font-serif text-2xl text-ink">
                        Privacidade
                    </h2>
                    <p class="text-muted">
                        O tratamento de dados está descrito na
                        <a class="text-ink underline decoration-line underline-offset-4 hover:decoration-ink" href="/labirintominado/politica">política de privacidade</a>.
                    </p>
                </section>

                <section class="space-y-3">
                    <h2 class="font-serif text-2xl text-ink">
                        Limitação
                    </h2>
                    <p class="text-muted">
                        O jogo é oferecido como está. Podemos alterar fases, preços internos, itens e estes termos.
                        Quando a mudança for relevante, a data no topo desta página será atualizada.
                    </p>
                </section>

                <section class="space-y-3 border-t border-line pt-10">
                    <h2 class="font-serif text-2xl text-ink">
                        Contato
                    </h2>
                    <p class="text-muted">
                        Eliander Gomes —
                        <a class="text-ink underline decoration-line underline-offset-4 hover:decoration-ink" :href="`mailto:${email}`">{{ email }}</a>
                    </p>
                </section>
            </div>
        </div>
    </article>
</template>
