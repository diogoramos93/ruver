<?php

namespace App\Http\Controllers;

use App\Models\PublicPage;

class PublicPageViewController extends Controller
{
    /**
     * Exibe uma página pública publicada pelo slug (/p/{slug}).
     * Páginas em rascunho retornam 404 automaticamente.
     */
    public function show(string $slug)
    {
        $page = PublicPage::publicadas()
            ->where('slug', $slug)
            ->firstOrFail();

        $htmlConteudo = $page->renderHtml();

        return view('public-page-show', compact('page', 'htmlConteudo'));
    }
}
