export const WHATSAPP_NUMBER = '5575988351050';

const DEFAULT_MESSAGE =
    'Olá! Vim pelo site da Vintus e quero agendar uma conversa.';

export function whatsappLink(contato?: string): string {
    const extra = contato?.trim();
    const text = extra
        ? `${DEFAULT_MESSAGE}\nMeu contato/empresa: ${extra}`
        : DEFAULT_MESSAGE;

    return `https://wa.me/${WHATSAPP_NUMBER}?text=${encodeURIComponent(text)}`;
}
