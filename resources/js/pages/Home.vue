<script setup>
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';
import ProjectCard from '../components/ProjectCard.vue';
import SocialIcon from '../components/SocialIcon.vue';
import SocialLinks from '../components/SocialLinks.vue';
import { mailHref, whatsappHref } from '../contact';

const props = defineProps({
    profile: {
        type: Object,
        required: true,
    },
    skills: {
        type: Array,
        required: true,
    },
    projects: {
        type: Array,
        required: true,
    },
});

const featuredOrder = [
    'Laravel', 'Vue.js', 'Inertia', 'PHP', 'Tailwind CSS', 'MySQL', 'Docker',
    'REST API', 'GitHub', 'Nginx', 'PM2', 'Hostinger', 'Cloudflare',
    'Asaas', 'PayPal', 'Pagar.me',
    'API do WhatsApp', 'API da Meta', 'Google Auth', 'NF-e', 'OneSignal', 'Google Play e App Store',
];

const featuredSkills = computed(() => featuredOrder
    .map((name) => props.skills.find((skill) => skill.name === name && skill.featured))
    .filter(Boolean));

const skillGroups = computed(() => {
    const groups = [];

    for (const skill of props.skills) {
        let group = groups.find((item) => item.category === skill.category);

        if (!group) {
            group = { category: skill.category, skills: [] };
            groups.push(group);
        }

        group.skills.push(skill);
    }

    return groups;
});

const projectGroups = computed(() => [
    {
        title: 'Profissionais',
        description: 'Marketplaces, redes e produtos em produção.',
        projects: props.projects.filter((project) => project.category === 'profissional'),
    },
    {
        title: 'Entretenimento',
        description: 'Jogos e experimentos construídos para explorar outras linguagens.',
        projects: props.projects.filter((project) => project.category === 'entretenimento'),
    },
]);

const mailLink = computed(() => mailHref(props.profile.email));
const whatsappLink = computed(() => whatsappHref(props.profile.whatsapp));

const facts = computed(() => [
    { label: 'Onde', value: props.profile.location },
    { label: 'Formação', value: props.profile.education },
    {
        label: 'Foco',
        value: featuredSkills.value.slice(0, 4).map((skill) => skill.name).join(' · ') || 'PHP e Laravel',
    },
]);

function projectIndex(project) {
    const position = props.projects.findIndex((item) => item.id === project.id) + 1;

    return String(position).padStart(2, '0');
}
</script>

<template>
    <div>
        <Head>
            <meta head-key="description" name="description" :content="profile.description">
        </Head>

        <section class="mx-auto max-w-6xl px-6 pt-14 pb-16 md:pt-20 md:pb-24">
            <div class="grid items-start gap-10 md:grid-cols-[minmax(0,1fr)_14rem] lg:grid-cols-[minmax(0,1fr)_18rem] lg:gap-16">
                <div>
                    <p class="font-mono text-xs tracking-[0.22em] text-muted uppercase">
                        {{ profile.role }}
                    </p>
                    <h1 class="mt-5 max-w-4xl text-5xl leading-[0.95] font-medium tracking-tight md:text-6xl lg:text-7xl">
                        {{ profile.name }}
                    </h1>
                    <p class="mt-6 max-w-2xl text-lg leading-relaxed text-ink/85 md:text-xl">
                        {{ profile.summary }}
                    </p>
                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a
                            class="inline-flex h-12 items-center gap-3 rounded-full bg-ink px-5 font-medium text-paper transition hover:bg-white"
                            href="#trabalho"
                        >
                            Ver o trabalho
                        </a>
                        <a
                            class="inline-flex h-12 items-center gap-3 rounded-full border border-line px-5 font-medium transition hover:border-ink"
                            href="#contato"
                        >
                            <SocialIcon name="mail" />
                            Falar de um projeto
                        </a>
                    </div>
                </div>

                <img
                    src="/brand/eliander.jpg"
                    alt="Foto de Eliander Gomes"
                    class="aspect-[4/5] w-44 object-cover object-[center_18%] ring-1 ring-white/15 sm:w-56 md:w-full"
                >
            </div>

            <dl class="mt-14 grid border-y border-line sm:grid-cols-3">
                <div
                    v-for="fact in facts"
                    :key="fact.label"
                    class="border-b border-line px-0 py-5 last:border-b-0 sm:border-b-0 sm:px-6 sm:first:pl-0 sm:last:pr-0 sm:[&:not(:first-child)]:border-l"
                >
                    <dt class="font-mono text-xs tracking-[0.18em] text-muted uppercase">{{ fact.label }}</dt>
                    <dd class="mt-2 text-sm leading-relaxed">{{ fact.value }}</dd>
                </div>
            </dl>
        </section>

        <section id="trabalho" class="scroll-mt-20 border-t border-line">
            <div class="mx-auto max-w-6xl px-6 py-16 md:py-24">
                <p class="font-mono text-xs tracking-[0.22em] text-muted uppercase">01 — Trabalho</p>
                <div class="mt-4 flex flex-col justify-between gap-4 md:flex-row md:items-end">
                    <h2 class="font-serif text-5xl tracking-tight md:text-6xl">Projetos selecionados</h2>
                    <p class="max-w-sm text-sm leading-relaxed text-muted">
                        Uma amostra do que pode ser mostrado. Sistemas empresariais e projetos sob confidencialidade ficam de fora.
                    </p>
                </div>

                <div v-for="group in projectGroups" :key="group.title" class="mt-16">
                    <div class="flex flex-col gap-2 border-b border-line pb-5 sm:flex-row sm:items-end sm:justify-between">
                        <h3 class="text-2xl font-medium tracking-tight">{{ group.title }}</h3>
                        <p class="max-w-md text-sm text-muted">{{ group.description }}</p>
                    </div>

                    <p v-if="group.projects.length === 0" class="mt-6 text-muted">
                        Nenhum projeto publicado ainda.
                    </p>

                    <div v-else class="mt-8 grid gap-14">
                        <ProjectCard
                            v-for="(project, index) in group.projects"
                            :key="project.id"
                            :project="project"
                            :index="projectIndex(project)"
                            :featured="index === 0"
                        />
                    </div>
                </div>
            </div>
        </section>

        <section id="stack" class="scroll-mt-20 border-t border-line">
            <span id="capacidades" class="sr-only">Capacidades</span>
            <div class="mx-auto max-w-6xl px-6 py-16 md:py-24">
                <p class="font-mono text-xs tracking-[0.22em] text-muted uppercase">02 — Stack</p>
                <h2 class="mt-4 max-w-3xl font-serif text-5xl tracking-tight md:text-6xl">
                    Com o que eu trabalho
                </h2>
                <p class="mt-4 max-w-xl text-muted">
                    PHP e Laravel no centro, com Vue.js na interface. O restante entra conforme o projeto pede.
                </p>

                <p v-if="skillGroups.length === 0" class="mt-10 text-muted">
                    Nenhuma capacidade cadastrada ainda.
                </p>

                <div v-else class="mt-12 grid gap-px border border-line bg-line sm:grid-cols-2 xl:grid-cols-3">
                    <article
                        v-for="group in skillGroups"
                        :key="group.category"
                        class="bg-paper p-6"
                    >
                        <h3 class="font-mono text-xs tracking-[0.18em] text-muted uppercase">
                            {{ group.category }}
                        </h3>
                        <ul class="mt-4 flex flex-wrap gap-x-1.5 gap-y-1 text-sm leading-7">
                            <li
                                v-for="(skill, index) in group.skills"
                                :key="skill.id"
                                :class="skill.featured ? 'font-medium text-ink' : 'text-muted'"
                            >
                                {{ skill.name }}<span v-if="index < group.skills.length - 1" class="font-normal text-white/30"> ·</span>
                            </li>
                        </ul>
                    </article>
                </div>
            </div>
        </section>

        <section id="contato" class="scroll-mt-20 border-t border-line">
            <div class="mx-auto grid max-w-6xl gap-12 px-6 py-16 md:grid-cols-[minmax(0,1.2fr)_minmax(18rem,0.8fr)] md:py-24">
                <div>
                    <p class="font-mono text-xs tracking-[0.22em] text-muted uppercase">03 — Contato</p>
                    <h2 class="mt-4 max-w-xl font-serif text-5xl leading-[0.95] tracking-tight md:text-6xl">
                        Se quiser falar de um projeto, é por aqui.
                    </h2>
                    <p class="mt-5 max-w-lg leading-relaxed text-muted">
                        O e-mail e o WhatsApp chegam direto. No LinkedIn, GitHub e Instagram dá para ver o trabalho e o dia a dia.
                    </p>
                    <div class="mt-8 flex flex-col items-start gap-3">
                        <a
                            class="text-xl font-medium underline decoration-line underline-offset-4 transition hover:decoration-ink md:text-2xl"
                            :href="mailLink"
                        >
                            {{ profile.email }}
                        </a>
                        <a
                            v-if="whatsappLink"
                            class="inline-flex h-12 items-center gap-3 rounded-full bg-ink px-5 font-medium text-paper transition hover:bg-white"
                            :href="whatsappLink"
                            rel="noopener noreferrer"
                            target="_blank"
                        >
                            <SocialIcon name="whatsapp" />
                            Chamar no WhatsApp
                        </a>
                    </div>
                </div>
                <SocialLinks :profile="profile" />
            </div>
        </section>
    </div>
</template>
