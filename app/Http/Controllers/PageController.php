<?php

namespace App\Http\Controllers;

use App\Support\Seo;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function home(): Response
    {
        return $this->render('Home', 'home', ['faq' => Seo::FAQ]);
    }

    public function solucoes(): Response
    {
        return $this->render('Solucoes', 'solucoes');
    }

    public function produto(string $slug): Response
    {
        abort_unless(isset(Seo::PRODUCTS[$slug]), 404);

        return $this->render('Produto', 'produto', ['slug' => $slug], $slug);
    }

    public function portfolio(): Response
    {
        return $this->render('Portfolio', 'portfolio');
    }

    public function sobre(): Response
    {
        return $this->render('Sobre', 'sobre');
    }

    public function contato(): Response
    {
        return $this->render('Contato', 'contato');
    }

    /** @param  array<string, mixed>  $props */
    private function render(string $component, string $seoKey, array $props = [], ?string $slug = null): Response
    {
        $seo = Seo::page($seoKey, $slug);

        return Inertia::render($component, [...$props, 'seoTitle' => $seo['title']])
            ->withViewData(['seo' => $seo]);
    }
}
