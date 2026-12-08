const subject = 'Quero falar de um projeto';
const body = 'Olá, Eliander. Vi seu portfólio e quero conversar sobre um projeto.';

export function mailHref(email) {
    return `mailto:${email}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
}

export function whatsappHref(phone) {
    const digits = String(phone ?? '').replace(/\D/g, '');

    if (!digits) {
        return null;
    }

    return `https://wa.me/${digits}?text=${encodeURIComponent(body)}`;
}
