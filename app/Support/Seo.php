<?php

namespace App\Support;

/**
 * Título, descrição e dados estruturados de cada página pública.
 * O Google lê isso no HTML que o servidor entrega (sem depender do JavaScript).
 */
class Seo
{
    public const SITE_URL = 'https://vintus.com.br';

    public const PHONE = '+55 75 98835-1050';

    public const EMAIL = 'contato@vintus.com.br';

    /**
     * Sistemas: slug => [nome, título da página, descrição].
     *
     * @var array<string, array{name: string, title: string, description: string}>
     */
    public const PRODUCTS = [
        'chat' => [
            'name' => 'Vintus Chat',
            'title' => 'Vintus Chat: chat no site com chatbot por menu',
            'description' => 'Chat no site com chatbot por menu e FAQ, fila de atendimento e painel por empresa. Sem IA e sem custo por mensagem. Implantação em Salvador e todo o Brasil.',
        ],
        'ponto' => [
            'name' => 'Ponto digital',
            'title' => 'Ponto digital: app do colaborador e espelho de ponto',
            'description' => 'Ponto digital pelo celular ou computador liberado, ajustes com aprovação, espelho de ponto e arquivos fiscais para o RH. Vintus, Salvador-BA.',
        ],
        'agendamento' => [
            'name' => 'Agendamento',
            'title' => 'Agendamento online com lembretes automáticos',
            'description' => 'Agenda online por profissional com confirmação automática, lembretes e relatório financeiro. Sistema de agendamento da Vintus, Salvador-BA.',
        ],
        'pagamentos' => [
            'name' => 'Pagamentos',
            'title' => 'Pagamentos: Pix, boleto e cartão integrados',
            'description' => 'Integração com Santander, Mercado Pago e outros bancos. Pix, boleto e cartão gerados e conciliados direto no seu sistema.',
        ],
        'helpdesk' => [
            'name' => 'Helpdesk',
            'title' => 'Helpdesk: central de chamados com SLA',
            'description' => 'Central de chamados com SLA por setor, inventário e notificações. Cada setor vê só o que é dele. Helpdesk da Vintus.',
        ],
        'backup' => [
            'name' => 'Backup',
            'title' => 'Backup automático de servidores',
            'description' => 'Backup automático dos servidores com cópia externa e teste de restauração. Vintus, tecnologia para empresas em Salvador-BA.',
        ],
    ];

    /** Perguntas frequentes (aparecem na Home e viram FAQPage no schema). */
    public const FAQ = [
        ['q' => 'O que a Vintus faz?', 'a' => 'A Vintus implanta sistemas para empresas: chat no site com chatbot, ponto digital, agendamento online, pagamentos, helpdesk e backup, tudo funcionando junto.'],
        ['q' => 'O chatbot do Vintus Chat usa inteligência artificial?', 'a' => 'Não. O chatbot funciona por menu e FAQ, com respostas previsíveis e sem custo por mensagem. Quando precisa, a conversa passa para um atendente.'],
        ['q' => 'A Vintus atende só em Salvador?', 'a' => 'A Vintus fica em Salvador, BA, e atende empresas de toda a Bahia e do Brasil. A implantação pode ser feita de forma remota.'],
        ['q' => 'Quanto tempo leva para o sistema funcionar?', 'a' => 'Em geral, cerca de 3 semanas da primeira conversa até o sistema rodando: diagnóstico na primeira semana e implantação nas semanas seguintes.'],
        ['q' => 'Como começo?', 'a' => 'Agende uma conversa de 30 minutos, sem compromisso, pelo WhatsApp (75) 98835-1050 ou pelo e-mail contato@vintus.com.br.'],
    ];

    /**
     * @return array{title: string, description: string, canonical: string, schema: array<int, array<string, mixed>>}
     */
    public static function page(string $key, ?string $slug = null): array
    {
        $url = self::SITE_URL;
        $p = self::PRODUCTS[(string) $slug] ?? self::PRODUCTS['chat'];

        return match ($key) {
            'home' => self::make(
                'Vintus | Chat com chatbot, ponto digital e agendamento para empresas em Salvador',
                'A Vintus implanta sistemas para empresas: chat no site com chatbot, ponto digital, agendamento online, helpdesk e cobranças num lugar só. Atendimento em Salvador, BA e todo o Brasil.',
                '/',
                [self::faqSchema()],
            ),
            'solucoes' => self::make(
                'Soluções | Vintus: sistemas para empresas',
                'Conheça as soluções da Vintus: Vintus Chat, ponto digital, agendamento, pagamentos, helpdesk e backup. Sistemas que funcionam juntos, com implantação em Salvador-BA.',
                '/solucoes',
                [self::breadcrumb(['Soluções' => '/solucoes'])],
            ),
            'produto' => self::make(
                $p['title'].' | Vintus',
                $p['description'],
                '/solucoes/'.$slug,
                [
                    self::breadcrumb(['Soluções' => '/solucoes', $p['name'] => '/solucoes/'.$slug]),
                    [
                        '@type' => 'SoftwareApplication',
                        'name' => $p['name'],
                        'description' => $p['description'],
                        'url' => $url.'/solucoes/'.$slug,
                        'applicationCategory' => 'BusinessApplication',
                        'operatingSystem' => 'Web',
                        'publisher' => ['@id' => $url.'/#organization'],
                    ],
                ],
            ),
            'portfolio' => self::make(
                'Portfólio | Vintus: sistemas em funcionamento',
                'Veja telas reais dos sistemas da Vintus em uso: atendimento com chatbot, ponto digital, agenda, cobranças, chamados e backup. Resultados de clientes em Salvador.',
                '/portfolio',
                [self::breadcrumb(['Portfólio' => '/portfolio'])],
            ),
            'sobre' => self::make(
                'Sobre a Vintus | Tecnologia que evolui',
                'A Vintus é uma empresa de tecnologia de Salvador-BA que conecta e automatiza o dia a dia das empresas com sistemas próprios, em nuvem e com segurança.',
                '/sobre',
                [self::breadcrumb(['Sobre' => '/sobre'])],
            ),
            'contato' => self::make(
                'Contato | Vintus: fale pelo WhatsApp',
                'Fale com a Vintus: WhatsApp (75) 98835-1050 e e-mail contato@vintus.com.br. Agende uma conversa de 30 minutos, sem compromisso. Salvador-BA.',
                '/contato',
                [self::breadcrumb(['Contato' => '/contato']), ['@type' => 'ContactPage', 'url' => $url.'/contato', 'about' => ['@id' => $url.'/#business']]],
            ),
            default => throw new \InvalidArgumentException("Página SEO desconhecida: {$key}"),
        };
    }

    /**
     * @param  array<int, array<string, mixed>>  $extra
     * @return array{title: string, description: string, canonical: string, schema: array<int, array<string, mixed>>}
     */
    private static function make(string $title, string $description, string $path, array $extra = []): array
    {
        return [
            'title' => $title,
            'description' => $description,
            'canonical' => self::SITE_URL.($path === '/' ? '/' : $path),
            'schema' => [...self::baseSchema($description), ...$extra],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private static function baseSchema(string $description): array
    {
        $url = self::SITE_URL;

        return [
            [
                '@type' => 'Organization',
                '@id' => $url.'/#organization',
                'name' => 'Vintus',
                'url' => $url.'/',
                'logo' => $url.'/apple-touch-icon.png',
                'email' => self::EMAIL,
                'slogan' => 'Tecnologia que evolui',
                'contactPoint' => [
                    '@type' => 'ContactPoint',
                    'telephone' => self::PHONE,
                    'contactType' => 'sales',
                    'areaServed' => 'BR',
                    'availableLanguage' => 'Portuguese',
                ],
            ],
            [
                '@type' => 'LocalBusiness',
                '@id' => $url.'/#business',
                'name' => 'Vintus',
                'url' => $url.'/',
                'image' => $url.'/og-image.png',
                'logo' => $url.'/apple-touch-icon.png',
                'email' => self::EMAIL,
                'telephone' => self::PHONE,
                'description' => $description,
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressLocality' => 'Salvador',
                    'addressRegion' => 'BA',
                    'addressCountry' => 'BR',
                ],
                'areaServed' => ['Salvador', 'Bahia', 'Brasil'],
                'parentOrganization' => ['@id' => $url.'/#organization'],
            ],
            [
                '@type' => 'WebSite',
                '@id' => $url.'/#website',
                'url' => $url.'/',
                'name' => 'Vintus',
                'inLanguage' => 'pt-BR',
                'publisher' => ['@id' => $url.'/#organization'],
            ],
            [
                '@type' => 'SiteNavigationElement',
                'name' => ['Soluções', 'Portfólio', 'Sobre', 'Contato'],
                'url' => [$url.'/solucoes', $url.'/portfolio', $url.'/sobre', $url.'/contato'],
            ],
        ];
    }

    /** @return array<string, mixed> */
    private static function faqSchema(): array
    {
        return [
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn (array $f) => [
                '@type' => 'Question',
                'name' => $f['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
            ], self::FAQ),
        ];
    }

    /**
     * @param  array<string, string>  $items  nome => caminho
     * @return array<string, mixed>
     */
    private static function breadcrumb(array $items): array
    {
        $list = [['name' => 'Início', 'path' => '/']];
        foreach ($items as $name => $path) {
            $list[] = ['name' => $name, 'path' => $path];
        }

        return [
            '@type' => 'BreadcrumbList',
            'itemListElement' => array_map(fn (array $item, int $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $item['name'],
                'item' => self::SITE_URL.($item['path'] === '/' ? '/' : $item['path']),
            ], $list, array_keys($list)),
        ];
    }
}
