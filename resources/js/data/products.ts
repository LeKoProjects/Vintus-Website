export type ProductImage = {
    src: string;
    label: string;
};

export type Product = {
    slug: string;
    name: string;
    description: string;
    highlights: string[];
    // Prints do projeto em /public/images/projetos/<slug>/.
    // Lista vazia mostra o espaço reservado.
    images: ProductImage[];
};

export const products: Product[] = [
    {
        slug: 'chat',
        name: 'Vintus Chat',
        description:
            'Chat no site com chatbot por menu, fila de atendimento e painel por empresa. Sem IA e sem custo por mensagem.',
        highlights: [
            'Widget personalizável',
            'Chatbot por menu e FAQ',
            'Fila e atribuição',
            'Multiempresa',
        ],
        images: [
            { src: '/images/projetos/chat/inbox.webp', label: 'Atendimento' },
            {
                src: '/images/projetos/chat/widget.webp',
                label: 'Widget no site',
            },
            { src: '/images/projetos/chat/chatbot.webp', label: 'Chatbot' },
            { src: '/images/projetos/chat/dashboard.webp', label: 'Dashboard' },
            {
                src: '/images/projetos/chat/sites-widget.webp',
                label: 'Personalização',
            },
            {
                src: '/images/projetos/chat/atendentes.webp',
                label: 'Atendentes',
            },
        ],
    },
    {
        slug: 'ponto',
        name: 'Ponto digital',
        description:
            'Colaborador bate o ponto pelo app no celular ou computador liberado. O RH acompanha quem está trabalhando, aprova ajustes e gera o espelho e os arquivos fiscais.',
        highlights: [
            'App do colaborador',
            'Espelho de ponto',
            'Ajustes com aprovação',
            'Arquivos fiscais',
        ],
        images: [
            {
                src: '/images/projetos/ponto/dashboard.webp',
                label: 'Quem está trabalhando',
            },
            {
                src: '/images/projetos/ponto/app.webp',
                label: 'App do colaborador',
            },
            {
                src: '/images/projetos/ponto/espelho.webp',
                label: 'Espelho de ponto',
            },
            { src: '/images/projetos/ponto/ajustes.webp', label: 'Ajustes' },
            {
                src: '/images/projetos/ponto/fiscal.webp',
                label: 'Arquivos fiscais',
            },
            {
                src: '/images/projetos/ponto/config.webp',
                label: 'Configurações',
            },
        ],
    },
    {
        slug: 'agendamento',
        name: 'Agendamento',
        description:
            'Agenda online com confirmação automática, lembretes e relatório financeiro por profissional.',
        highlights: [
            'Agenda por profissional',
            'Lembretes',
            'Relatório financeiro',
        ],
        images: [
            {
                src: '/images/projetos/agendamento/agenda.webp',
                label: 'Agenda da semana',
            },
        ],
    },
    {
        slug: 'pagamentos',
        name: 'Pagamentos',
        description:
            'Integração com Santander, Mercado Pago e outros bancos e gateways. Pix, boleto e cartão gerados e conciliados direto no seu sistema.',
        highlights: [
            'Santander',
            'Mercado Pago',
            'Outros bancos',
            'Pix, boleto e cartão',
            'Conciliação automática',
        ],
        images: [
            {
                src: '/images/projetos/pagamentos/cobrancas.webp',
                label: 'Cobranças e integrações',
            },
        ],
    },
    {
        slug: 'helpdesk',
        name: 'Helpdesk',
        description:
            'Central de chamados com SLA, inventário e notificações. Cada setor vê só o que é dele.',
        highlights: ['SLA por setor', 'Inventário', 'Notificações'],
        images: [
            {
                src: '/images/projetos/helpdesk/chamados.webp',
                label: 'Chamados',
            },
        ],
    },
    {
        slug: 'backup',
        name: 'Backup',
        description:
            'Backup automático dos servidores com cópia externa e teste de restauração.',
        highlights: ['Agendado', 'Cópia externa', 'Restauração testada'],
        images: [
            {
                src: '/images/projetos/backup/visao-geral.webp',
                label: 'Visão geral',
            },
        ],
    },
];
