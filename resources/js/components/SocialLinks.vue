<script setup>
import { computed } from 'vue';
import { mailHref } from '../contact';
import SocialIcon from './SocialIcon.vue';

const props = defineProps({
    profile: {
        type: Object,
        required: true,
    },
    variant: {
        type: String,
        default: 'cards',
    },
});

const networks = computed(() => [
    {
        key: 'linkedin',
        label: 'LinkedIn',
        hint: 'Perfil profissional',
        href: props.profile.linkedin,
    },
    {
        key: 'github',
        label: 'GitHub',
        hint: 'Código e projetos',
        href: props.profile.github,
    },
    {
        key: 'instagram',
        label: 'Instagram',
        hint: 'Dia a dia',
        href: props.profile.instagram,
    },
    {
        key: 'mail',
        label: 'E-mail',
        hint: props.profile.email,
        href: mailHref(props.profile.email),
    },
]);

const items = computed(() => (
    props.variant === 'icons'
        ? networks.value
        : networks.value.filter((item) => item.key !== 'mail')
));
</script>

<template>
    <div v-if="variant === 'icons'" class="flex flex-wrap gap-2">
        <a
            v-for="item in items"
            :key="item.key"
            class="grid size-10 place-items-center rounded-full border border-line text-muted transition hover:border-ink hover:text-ink"
            :href="item.href"
            :aria-label="item.key === 'mail' ? item.hint : item.label"
            :rel="item.href.startsWith('http') ? 'noopener noreferrer' : undefined"
            :target="item.href.startsWith('http') ? '_blank' : undefined"
        >
            <SocialIcon :name="item.key" />
        </a>
    </div>

    <div v-else class="divide-y divide-line border-y border-line">
        <a
            v-for="item in items"
            :key="item.key"
            class="group flex items-center justify-between gap-4 py-4 transition hover:text-ink"
            :href="item.href"
            rel="noopener noreferrer"
            target="_blank"
        >
            <span class="flex items-center gap-4">
                <span class="grid size-10 shrink-0 place-items-center rounded-full border border-line text-muted transition group-hover:border-ink group-hover:text-ink">
                    <SocialIcon :name="item.key" />
                </span>
                <span>
                    <span class="block font-medium">{{ item.label }}</span>
                    <span class="mt-0.5 block text-sm text-muted">{{ item.hint }}</span>
                </span>
            </span>
            <span class="font-mono text-xs tracking-[0.16em] text-muted uppercase transition group-hover:text-ink">Abrir</span>
        </a>
    </div>
</template>
