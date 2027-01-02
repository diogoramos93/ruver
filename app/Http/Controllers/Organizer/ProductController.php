<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Product;
use App\Models\Organizer;
use App\Models\ProductAttribute;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private function resolveAuthorizedOrganizer(Event $event): Organizer
    {
        $user = auth()->user();

        $organizer = $user->organizer
            ?? ($user->organizer_id ? Organizer::find($user->organizer_id) : null)
            ?? Organizer::where('user_id', $user->id)->first()
            ?? Organizer::where('email', $user->email)->first();

        if (!$organizer || (int) $event->organizer_id !== (int) $organizer->id) {
            abort(403, 'Acesso negado.');
        }

        return $organizer;
    }

    private function ensureProductBelongsToEvent(Event $event, Product $product, Organizer $organizer): void
    {
        if ((int) $product->organizer_id !== (int) $organizer->id || (int) $product->event_id !== (int) $event->id) {
            abort(403, 'Acesso negado.');
        }
    }

    public function index(Event $event)
    {
        $organizer = $this->resolveAuthorizedOrganizer($event);

        $products = Product::where('organizer_id', $organizer->id)
            ->where('event_id', $event->id)
            ->with('attributes')
            ->latest()
            ->get();

        return view('organizer.products.index', compact('event', 'products'));
    }

    public function create(Event $event)
    {
        $this->resolveAuthorizedOrganizer($event);

        return view('organizer.products.create', compact('event'));
    }

    public function store(Request $request, Event $event)
    {
        $organizer = $this->resolveAuthorizedOrganizer($event);

        $request->validate([
            'titulo' => 'required|string|max:255',
            'categoria' => 'required|string|max:255',
            'tipo' => 'required|in:fisico,digital',
            'preco_base' => 'required|numeric|min:0',
            'foto' => 'nullable|image|max:2048',
            'atributos' => 'required|array|min:1',
            'atributos.*.nome' => 'required|string|max:255',
            'atributos.*.preco_adicional' => 'required|numeric|min:0',
            'atributos.*.estoque' => 'nullable|integer|min:0',
        ]);

        $caminhoFoto = null;
        if ($request->hasFile('foto')) {
            $caminhoFoto = $request->file('foto')->store('produtos', 'public');
        }

        $product = $organizer->products()->create([
            'event_id' => $event->id,
            'titulo' => $request->titulo,
            'categoria' => $request->categoria,
            'tipo' => $request->tipo,
            'preco_base' => $request->preco_base,
            'foto' => $caminhoFoto,
            'ativo' => true,
        ]);

        foreach ($request->atributos as $atributo) {
            ProductAttribute::create([
                'product_id' => $product->id,
                'nome' => $atributo['nome'],
                'preco_adicional' => $atributo['preco_adicional'],
                'estoque' => $atributo['estoque'] === '' || $atributo['estoque'] === null ? null : (int) $atributo['estoque'],
            ]);
        }

        return redirect()
            ->route('organizer.events.products.index', $event->id)
            ->with('success', 'Produto criado e variações salvas com sucesso!');
    }

    public function edit(Event $event, Product $product)
    {
        $organizer = $this->resolveAuthorizedOrganizer($event);
        $this->ensureProductBelongsToEvent($event, $product, $organizer);

        $product->load('attributes');

        return view('organizer.products.edit', compact('event', 'product'));
    }

    public function update(Request $request, Event $event, Product $product)
    {
        $organizer = $this->resolveAuthorizedOrganizer($event);
        $this->ensureProductBelongsToEvent($event, $product, $organizer);

        $request->validate([
            'titulo' => 'required|string|max:255',
            'categoria' => 'required|string|max:255',
            'tipo' => 'required|in:fisico,digital',
            'preco_base' => 'required|numeric|min:0',
            'foto' => 'nullable|image|max:2048',
            'atributos' => 'required|array|min:1',
            'atributos.*.nome' => 'required|string|max:255',
            'atributos.*.preco_adicional' => 'required|numeric|min:0',
            'atributos.*.estoque' => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('foto')) {
            $product->foto = $request->file('foto')->store('produtos', 'public');
        }

        $product->update([
            'titulo' => $request->titulo,
            'categoria' => $request->categoria,
            'tipo' => $request->tipo,
            'preco_base' => $request->preco_base,
            'ativo' => $request->has('ativo'),
        ]);

        $existingIds = $product->attributes()->pluck('id')->toArray();
        $keptIds = [];

        foreach ($request->atributos as $atributoData) {
            if (isset($atributoData['id']) && in_array($atributoData['id'], $existingIds)) {
                $product->attributes()->where('id', $atributoData['id'])->update([
                    'nome' => $atributoData['nome'],
                    'preco_adicional' => $atributoData['preco_adicional'],
                    'estoque' => $atributoData['estoque'] === '' || $atributoData['estoque'] === null ? null : (int) $atributoData['estoque'],
                ]);
                $keptIds[] = $atributoData['id'];
            } else {
                $newAttr = $product->attributes()->create([
                    'nome' => $atributoData['nome'],
                    'preco_adicional' => $atributoData['preco_adicional'],
                    'estoque' => $atributoData['estoque'] === '' || $atributoData['estoque'] === null ? null : (int) $atributoData['estoque'],
                ]);
                $keptIds[] = $newAttr->id;
            }
        }

        $toDelete = array_diff($existingIds, $keptIds);
        if (!empty($toDelete)) {
            $product->attributes()->whereIn('id', $toDelete)->delete();
        }

        return redirect()
            ->route('organizer.events.products.index', $event->id)
            ->with('success', 'Produto atualizado com sucesso!');
    }

    public function destroy(Event $event, Product $product)
    {
        $organizer = $this->resolveAuthorizedOrganizer($event);
        $this->ensureProductBelongsToEvent($event, $product, $organizer);

        $product->delete();

        return redirect()
            ->route('organizer.events.products.index', $event->id)
            ->with('success', 'Produto removido com sucesso!');
    }
}
