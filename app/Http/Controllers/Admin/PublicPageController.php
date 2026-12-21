<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PublicPage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PublicPageController extends Controller
{
    /**
     * Lista todas as páginas públicas no painel do Super Admin.
     */
    public function index(Request $request)
    {
        $query = PublicPage::query();

        if ($request->filled('search')) {
            $busca = $request->string('search')->toString();
            $query->where(function ($q) use ($busca) {
                $q->where('titulo', 'like', "%{$busca}%")
                  ->orWhere('slug', 'like', "%{$busca}%");
            });
        }

        $pages = $query->latest()->paginate(15)->withQueryString();

        return view('admin.pages.index', compact('pages'));
    }

    /**
     * Exibe formulário de criação de nova página.
     */
    public function create()
    {
        return view('admin.pages.create');
    }

    /**
     * Salva uma nova página pública.
     */
    public function store(Request $request)
    {
        $dados = $this->validatePage($request);

        PublicPage::create($dados);

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Página pública criada com sucesso!');
    }

    /**
     * Exibe formulário de edição da página.
     */
    public function edit(PublicPage $page)
    {
        return view('admin.pages.edit', compact('page'));
    }

    /**
     * Atualiza uma página pública existente.
     */
    public function update(Request $request, PublicPage $page)
    {
        $dados = $this->validatePage($request, $page->id);

        $page->update($dados);

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Página pública atualizada com sucesso!');
    }

    /**
     * Alterna rapidamente o status entre publicada e rascunho.
     */
    public function toggleStatus(PublicPage $page)
    {
        $novoStatus = $page->isPublicada() ? 'rascunho' : 'publicada';
        $page->update(['status' => $novoStatus]);

        $rotulo = $novoStatus === 'publicada' ? 'Publicada' : 'Rascunho (Inativa)';

        return back()->with('success', "Status da página '{$page->titulo}' alterado para {$rotulo}.");
    }

    /**
     * Exclui uma página pública.
     */
    public function destroy(PublicPage $page)
    {
        $titulo = $page->titulo;
        $page->delete();

        return redirect()
            ->route('admin.pages.index')
            ->with('success', "Página '{$titulo}' excluída com sucesso.");
    }

    /**
     * Normaliza o slug e valida os campos da página de forma uniforme.
     */
    private function validatePage(Request $request, ?int $ignoreId = null): array
    {
        $slugInput = $request->input('slug') ?: $request->input('titulo');
        $request->merge([
            'slug' => Str::slug((string) $slugInput),
        ]);

        $validated = $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('public_pages', 'slug')->ignore($ignoreId),
            ],
            'conteudo' => ['required', 'string'],
            'status' => ['required', 'in:publicada,rascunho'],
        ], [
            'slug.required' => 'Informe um slug válido para a URL da página.',
            'slug.alpha_dash' => 'O slug deve conter apenas letras, números e hífens.',
            'slug.unique' => 'Já existe outra página utilizando este slug/link.',
        ]);

        $validated['exibir_no_rodape'] = $request->boolean('exibir_no_rodape');

        return $validated;
    }
}
