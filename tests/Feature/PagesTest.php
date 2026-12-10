<?php

use App\Support\Seo;

dataset('pages', [
    ['/', 'Home'],
    ['/solucoes', 'Solucoes'],
    ['/solucoes/chat', 'Produto'],
    ['/solucoes/ponto', 'Produto'],
    ['/portfolio', 'Portfolio'],
    ['/sobre', 'Sobre'],
    ['/contato', 'Contato'],
]);

test('public pages render with their own title and canonical', function (string $path, string $component) {
    $response = $this->get($path);

    $response->assertOk()
        ->assertInertia(fn ($page) => $page->component($component, false))
        ->assertSee('<link rel="canonical" href="'.Seo::SITE_URL.($path === '/' ? '/' : $path).'">', false)
        ->assertSee('"@type":"LocalBusiness"', false);
})->with('pages');

test('unknown solution returns 404', function () {
    $this->get('/solucoes/nao-existe')->assertNotFound();
});

test('home has FAQ structured data', function () {
    $this->get('/')->assertSee('"@type":"FAQPage"', false);
});

test('sitemap lists every page', function () {
    $sitemap = file_get_contents(public_path('sitemap.xml'));

    foreach (['/solucoes', '/portfolio', '/sobre', '/contato', ...array_map(fn ($s) => '/solucoes/'.$s, array_keys(Seo::PRODUCTS))] as $path) {
        expect($sitemap)->toContain(Seo::SITE_URL.$path.'<');
    }
});
