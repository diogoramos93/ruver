@extends('layouts.organizer')

@section('title', 'Produtos - ' . $event->titulo)

@section('content')

    <div class="mb-6">
        <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Gerenciar Evento: {{ $event->titulo }}</h2>
    </div>

    @include('organizer.partials.submenu')

    <!-- Cabeçalho da Página -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-3">
        <div>
            <h3 class="text-xl font-extrabold text-gray-900 tracking-tight">Produtos do Evento</h3>
            <p class="text-xs sm:text-sm text-gray-500 mt-0.5">Gerencie produtos adicionais para vender com os ingressos deste evento.</p>
        </div>
        <a href="{{ route('organizer.events.products.create', $event->id) }}" class="inline-flex items-center px-4 py-2.5 bg-black hover:bg-gray-800 text-white text-sm font-bold rounded-xl shadow-sm transition">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 mr-1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Novo Produto
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-2.5 rounded-xl mb-5 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    <!-- Grid de Produtos (mais denso e compacto) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">

        @forelse($products as $product)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition flex flex-col justify-between">
                <div>
                    <!-- Imagem Compacta -->
                    <div class="h-36 bg-gray-100 relative">
                        @if($product->foto)
                            <img src="{{ asset('storage/' . $product->foto) }}" alt="{{ $product->titulo }}" class="w-full h-full object-cover">
                        @else
                            <div class="flex items-center justify-center h-full text-gray-400">
                                <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        @endif
                        <span class="absolute top-2 right-2 px-2 py-0.5 text-[11px] font-bold rounded-md shadow-sm {{ $product->ativo ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $product->ativo ? 'Ativo' : 'Inativo' }}
                        </span>
                    </div>

                    <!-- Info do Produto -->
                    <div class="p-3.5">
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block truncate">
                            {{ $product->categoria }} • {{ ucfirst($product->tipo) }}
                        </span>
                        <h3 class="text-sm font-bold text-gray-900 leading-snug mt-0.5 line-clamp-1" title="{{ $product->titulo }}">
                            {{ $product->titulo }}
                        </h3>

                        <p class="text-base font-extrabold text-black mt-1.5">
                            R$ {{ number_format($product->preco_base, 2, ',', '.') }}
                        </p>

                        <!-- Variações / Atributos -->
                        @if($product->attributes->count() > 0)
                            <div class="mt-2.5 pt-2.5 border-t border-gray-100">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($product->attributes->take(4) as $attr)
                                        <span class="inline-flex items-center px-1.5 py-0.5 bg-gray-50 border border-gray-200 rounded text-[11px] text-gray-700">
                                            {{ $attr->nome }}
                                            <span class="ml-1 text-gray-400">({{ $attr->estoque }})</span>
                                        </span>
                                    @endforeach
                                    @if($product->attributes->count() > 4)
                                        <span class="inline-flex items-center px-1.5 py-0.5 text-[11px] font-semibold text-gray-500">
                                            +{{ $product->attributes->count() - 4 }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Rodapé Compacto -->
                <div class="px-3.5 py-2.5 border-t border-gray-100 bg-gray-50/50 flex items-center justify-between gap-2">
                    <a href="{{ route('organizer.events.products.edit', [$event->id, $product->id]) }}" class="flex-1 text-center py-1.5 bg-white hover:bg-gray-100 border border-gray-200 text-gray-800 text-xs font-bold rounded-lg transition">
                        Editar
                    </a>

                    <form action="{{ route('organizer.events.products.destroy', [$event->id, $product->id]) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir este produto?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-2.5 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold rounded-lg transition">
                            Excluir
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <!-- Estado Vazio -->
            <div class="col-span-full bg-white rounded-2xl border border-dashed border-gray-300 p-10 text-center">
                <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                <h3 class="text-base font-bold text-gray-900">Nenhum produto cadastrado</h3>
                <p class="text-sm text-gray-500 mt-1 mb-5">Crie camisetas, copos, ou combos para vender junto com seus ingressos.</p>
                <a href="{{ route('organizer.events.products.create', $event->id) }}" class="inline-flex items-center px-5 py-2.5 bg-black hover:bg-gray-800 text-white text-sm font-bold rounded-xl shadow-sm transition">
                    Criar Primeiro Produto
                </a>
            </div>
        @endforelse

    </div>

@endsection