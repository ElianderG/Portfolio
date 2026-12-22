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
        <Head title="Política de privacidade — Labirinto Minado">
            <meta
                head-key="description"
                name="description"
                content="Política de privacidade do aplicativo Labirinto Minado para Android."
            >
            <meta head-key="robots" name="robots" content="noindex, follow">
        </Head>

        <div class="mx-auto max-w-3xl px-6 py-12 md:py-16" id="conteudo">
            <p class="font-mono text-xs tracking-[0.22em] text-muted uppercase">
                Labirinto Minado
            </p>
            <h1 class="mt-4 font-serif text-4xl tracking-tight text-ink md:text-5xl">
                Política de privacidade
            </h1>
            <p class="mt-4 text-sm text-muted">
                Última atualização: {{ updatedAt }}
            </p>

            <div class="mt-12 space-y-10 text-base leading-relaxed text-ink/90">
                <section class="space-y-3">
                    <p>
                        Esta política descreve como o jogo <strong class="font-medium text-ink">Labirinto Minado</strong>
                        (pacote <code class="rounded bg-line px-1.5 py-0.5 font-mono text-sm text-muted">com.eliander.labirintominado</code>)
                        trata informações no Android. O jogo é destinado ao <strong class="font-medium text-ink">público geral</strong>.
                        Não é direcionado especificamente a crianças; pais ou responsáveis podem supervisionar o uso por menores.
                    </p>
                    <p class="text-muted">
                        Responsável: Eliander Gomes — contato:
                        <a class="text-ink underline decoration-line underline-offset-4 hover:decoration-ink" :href="`mailto:${email}`">{{ email }}</a>
                    </p>
                </section>

                <section class="space-y-3">
                    <h2 class="font-serif text-2xl text-ink">
                        Resumo
                    </h2>
                    <ul class="list-disc space-y-2 pl-5 text-muted">
                        <li>É possível jogar <span class="text-ink/90">sem conta</span> e <span class="text-ink/90">sem internet</span>; parte dos dados fica só no aparelho.</li>
                        <li>Com <span class="text-ink/90">login Google</span>, usamos um identificador da conta (sem nome nem e-mail) para nuvem, compras e recompensas.</li>
                        <li>Anúncios e compras na loja envolvem Google e parceiros listados abaixo.</li>
                        <li>Você pode pedir <span class="text-ink/90">exclusão da conta</span> e dos dados na nuvem pelo app ou pelo e-mail acima.</li>
                    </ul>
                </section>

                <section class="space-y-3">
                    <h2 class="font-serif text-2xl text-ink">
                        Dados no aparelho (sem login)
                    </h2>
                    <p class="text-muted">
                        Armazenamos localmente, por exemplo: fase liberada, moedas, vidas, itens, skins, estatísticas e preferências.
                        Esses dados não são enviados automaticamente à nossa nuvem. Desinstalar o app costuma apagá-los do aparelho.
                    </p>
                </section>

                <section class="space-y-3">
                    <h2 class="font-serif text-2xl text-ink">
                        Login com Google e nuvem
                    </h2>
                    <p class="text-muted">
                        Se você conectar a conta Google, tratamos:
                    </p>
                    <ul class="list-disc space-y-2 pl-5 text-muted">
                        <li><span class="text-ink/90">Identificador da conta Google</span> — sessão, progresso e compras;</li>
                        <li><span class="text-ink/90">Progresso do jogo</span> — backup e sincronização entre aparelhos;</li>
                        <li><span class="text-ink/90">Diamantes, skins e compras com diamantes</span> — geridos no servidor;</li>
                        <li><span class="text-ink/90">Token de sessão da API</span> — validade limitada (por exemplo, 90 dias).</li>
                    </ul>
                    <p class="text-muted">
                        Não armazenamos nome nem e-mail da sua conta Google para o funcionamento do jogo. A comunicação usa HTTPS.
                    </p>
                </section>

                <section class="space-y-3">
                    <h2 class="font-serif text-2xl text-ink">
                        Compras de diamantes
                    </h2>
                    <p class="text-muted">
                        As compras são processadas pela Google Play e pelo RevenueCat. Recebemos avisos de compra ou reembolso
                        para creditar diamantes na conta logada. Não processamos dados de cartão. Comprar diamantes exige login,
                        para que a compra não se perca ao reinstalar o app.
                    </p>
                </section>

                <section class="space-y-3">
                    <h2 class="font-serif text-2xl text-ink">
                        Anúncios
                    </h2>
                    <p class="text-muted">
                        O jogo pode exibir anúncios (por exemplo, Google AdMob), com identificadores de publicidade, dados técnicos
                        do dispositivo e interações, conforme as políticas do Google. Onde a lei exigir, pedimos consentimento antes
                        de anúncios personalizados.
                    </p>
                </section>

                <section class="space-y-3">
                    <h2 class="font-serif text-2xl text-ink">
                        Terceiros
                    </h2>
                    <p class="text-muted">
                        Google (login, Play Store, faturamento, AdMob), RevenueCat (compras no app) e provedores de hospedagem da API
                        e desta página. Cada um possui política própria — consulte
                        <a class="text-ink underline decoration-line underline-offset-4 hover:decoration-ink" href="https://policies.google.com/privacy" rel="noopener noreferrer" target="_blank">policies.google.com/privacy</a>.
                    </p>
                </section>

                <section class="space-y-3">
                    <h2 class="font-serif text-2xl text-ink">
                        Base legal (LGPD)
                    </h2>
                    <p class="text-muted">
                        Execução do contrato (jogo, nuvem, compras), legítimo interesse (segurança, antifraude) e consentimento quando
                        necessário (por exemplo, anúncios personalizados).
                    </p>
                </section>

                <section class="space-y-3">
                    <h2 class="font-serif text-2xl text-ink">
                        Retenção e exclusão
                    </h2>
                    <p class="text-muted">
                        Dados no aparelho: enquanto o app estiver instalado. Dados na nuvem: enquanto a conta existir ou conforme a lei.
                        Após apagar a conta, removemos progresso e dados associados. Pode permanecer um resumo técnico embaralhado do
                        identificador Google, somente para não conceder novamente a recompensa única de primeira conexão, sem permitir
                        identificá-lo para outros fins.
                    </p>
                </section>

                <section class="space-y-3">
                    <h2 class="font-serif text-2xl text-ink">
                        Seus direitos
                    </h2>
                    <p class="text-muted">
                        Você pode confirmar tratamento, acessar, corrigir, pedir exclusão, revogar consentimentos e solicitar portabilidade,
                        quando aplicável. Use <strong class="font-medium text-ink">Apagar conta</strong> no app ou a página
                        <a class="text-ink underline decoration-line underline-offset-4 hover:decoration-ink" href="/labirintominado/apagar-conta">/labirintominado/apagar-conta</a>,
                        ou escreva para
                        <a class="text-ink underline decoration-line underline-offset-4 hover:decoration-ink" :href="`mailto:${email}?subject=Labirinto%20Minado%20%E2%80%94%20exclus%C3%A3o%20de%20dados`">{{ email }}</a>
                        com o assunto “Labirinto Minado — exclusão de dados”.
                    </p>
                </section>

                <section class="space-y-3">
                    <h2 class="font-serif text-2xl text-ink">
                        Segurança e alterações
                    </h2>
                    <p class="text-muted">
                        Usamos HTTPS e boas práticas na API; nenhum sistema é totalmente infalível. Podemos atualizar esta política; a data
                        no topo indica a versão vigente. Mudanças relevantes podem ser comunicadas no app ou na loja.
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