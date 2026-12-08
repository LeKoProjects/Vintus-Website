@php
    $siteUrl = 'https://vintus.com.br';
    $seoTitle = 'Vintus | Chat com chatbot, ponto digital e agendamento para empresas em Salvador';
    $seoDescription = 'A Vintus implanta sistemas para empresas: chat no site com chatbot, ponto digital, agendamento online, helpdesk e cobranças num lugar só. Atendimento em Salvador, BA e todo o Brasil.';
    $ogImage = $siteUrl.'/og-image.png';
    $products = ['Vintus Chat', 'Ponto digital', 'Agendamento', 'Pagamentos', 'Helpdesk', 'Backup'];
    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Organization',
                '@id' => $siteUrl.'/#organization',
                'name' => 'Vintus',
                'url' => $siteUrl.'/',
                'logo' => $siteUrl.'/apple-touch-icon.png',
                'email' => 'contato@vintus.com.br',
                'slogan' => 'Tecnologia que evolui',
            ],
            [
                '@type' => 'LocalBusiness',
                '@id' => $siteUrl.'/#business',
                'name' => 'Vintus',
                'url' => $siteUrl.'/',
                'image' => $ogImage,
                'email' => 'contato@vintus.com.br',
                'telephone' => '+55 75 98835-1050',
                'description' => $seoDescription,
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressLocality' => 'Salvador',
                    'addressRegion' => 'BA',
                    'addressCountry' => 'BR',
                ],
                'areaServed' => ['Salvador', 'Bahia', 'Brasil'],
                'parentOrganization' => ['@id' => $siteUrl.'/#organization'],
            ],
            [
                '@type' => 'WebSite',
                '@id' => $siteUrl.'/#website',
                'url' => $siteUrl.'/',
                'name' => 'Vintus',
                'inLanguage' => 'pt-BR',
                'publisher' => ['@id' => $siteUrl.'/#organization'],
            ],
            [
                '@type' => 'ItemList',
                'name' => 'Sistemas da Vintus',
                'itemListElement' => array_map(fn ($name, $i) => [
                    '@type' => 'ListItem',
                    'position' => $i + 1,
                    'item' => ['@type' => 'SoftwareApplication', 'name' => $name, 'applicationCategory' => 'BusinessApplication', 'operatingSystem' => 'Web'],
                ], $products, array_keys($products)),
            ],
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="pt-BR" @class(['dark' => ($appearance ?? 'system') == 'dark'])>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <meta name="description" content="{{ $seoDescription }}">
        <meta name="robots" content="index, follow, max-image-preview:large">
        <link rel="canonical" href="{{ $siteUrl }}/">
        <meta name="theme-color" content="#050505">

        <meta property="og:type" content="website">
        <meta property="og:locale" content="pt_BR">
        <meta property="og:site_name" content="Vintus">
        <meta property="og:url" content="{{ $siteUrl }}/">
        <meta property="og:title" content="{{ $seoTitle }}">
        <meta property="og:description" content="{{ $seoDescription }}">
        <meta property="og:image" content="{{ $ogImage }}">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta property="og:image:alt" content="Vintus: os sistemas da sua empresa, funcionando juntos">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $seoTitle }}">
        <meta name="twitter:description" content="{{ $seoDescription }}">
        <meta name="twitter:image" content="{{ $ogImage }}">

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.ts', "resources/js/pages/{$page['component']}.vue"])
        <x-inertia::head>
            <title>{{ $seoTitle }}</title>
        </x-inertia::head>
    </head>
    <body class="font-sans antialiased">
        <x-inertia::app />
    </body>
</html>
