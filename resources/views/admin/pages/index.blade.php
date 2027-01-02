<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}">
    <title>Páginas Públicas - Super Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased min-h-screen flex flex-col">

    <!-- HEADER / NAV -->
    <nav class="bg-black shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex justify-between items-center">
            <div class="flex items-center space-x-8">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2">
                    <img src="{{ asset('images/1-Ruver Logo.svg') }}" alt="Ruver" class="h-8 w-auto">
                    <span class="bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 text-[10px] font-extrabold uppercase px-2 py-0.5 rounded-full tracking-wider">Super Admin</span>
                </a>
                <div class="hidden md:flex space-x-6">
                    <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-gray-400 hover:text-white transition pb-1">Dashboard</a>
                    <a href="{{ route('admin.organizers.index') }}" class="text-sm font-semibold text-gray-400 hover:text-white transition pb-1">Organizadores</a>
                    <a href="{{ route('admin.events.index') }}" class="text-sm font-semibold text-gray-400 hover:text-white transition pb-1">Todos os Eventos</a>
                    <a href="{{ route('admin.pages.index') }}" class="text-sm font-bold text-white border-b-2 border-white pb-1">Páginas Públicas</a>
                    <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-gray-400 hover:text-white transition pb-1">Usuários</a>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('admin.pages.create') }}" class="bg-white hover:bg-gray-100 text-black font-extrabold text-xs px-4 py-2 rounded-xl transition shadow-sm">
                    + Adicionar Página
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex-grow w-full space-y-8">

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-sm font-bold shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Páginas Públicas</h1>
                <p class="text-xs text-gray-500 mt-1">Crie e gerencie Termos de Uso, Política de Privacidade e páginas acessíveis apenas por link direto</p>
            </div>
            <form method="GET" action="{{ route('admin.pages.index') }}" class="w-full sm:w-80">
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por título ou slug..." class="w-full bg-white border-gray-300 rounded-xl shadow-sm focus:ring-black focus:border-black text-xs pl-4 pr-10 py-2.5">
                    @if(request('search'))
                        <a href="{{ route('admin.pages.index') }}" class="absolute right-3 top-2.5 text-gray-400 hover:text-gray-600 text-xs font-bold">✕</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="bg-white border border-gray-100 shadow-xl sm:rounded-3xl p-6 sm:p-8">
            <div class="overflow-x-auto border border-gray-200 rounded-2xl">
                <table class="min-w-full divide-y divide-gray-200 text-left text-xs">
                    <thead class="bg-gray-50 text-gray-500 uppercase font-bold">
                        <tr>
                            <th class="px-5 py-3">Título</th>
                            <th class="px-5 py-3">Slug / Link Público</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse($pages as $page)
                            @php
                                $publicUrl = route('public.page.show', $page->slug);
                            @endphp
                            <tr class="hover:bg-gray-50/70 transition">
                                <td class="px-5 py-4">
                                    <div class="font-bold text-gray-900 text-sm">{{ $page->titulo }}</div>
                                    <div class="text-[11px] text-gray-400 mt-0.5">
                                        Atualizada em {{ $page->updated_at->format('d/m/Y H:i') }}
                                        @if($page->exibir_no_rodape)
                                            <span class="ml-2 inline-flex items-center px-1.5 py-0.5 rounded bg-indigo-50 text-indigo-700 font-semibold text-[10px]">Rodapé</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center space-x-2">
                                        @if($page->isPublicada())
                                            <a href="{{ $publicUrl }}" target="_blank" class="font-mono text-indigo-600 hover:underline font-semibold">
                                                /p/{{ $page->slug }} ↗
                                            </a>
                                        @else
                                            <span class="font-mono text-gray-400 line-through">
                                                /p/{{ $page->slug }}
                                            </span>
                                        @endif
                                        <button type="button"
                                                onclick="copiarLinkPagina('{{ $publicUrl }}', this)"
                                                class="inline-flex items-center px-2.5 py-1 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-[11px] transition">
                                            Copiar Link
                                        </button>
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    <form action="{{ route('admin.pages.toggle', $page->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        @if($page->isPublicada())
                                            <button type="submit" title="Clique para desativar (Rascunho)" class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 hover:bg-emerald-200 transition">
                                                ● Publicada (Ativa)
                                            </button>
                                        @else
                                            <button type="submit" title="Clique para publicar" class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 hover:bg-amber-200 transition">
                                                ○ Rascunho (Inativa)
                                            </button>
                                        @endif
                                    </form>
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center space-x-2">
                                        <a href="{{ route('admin.pages.edit', $page->id) }}" class="text-gray-700 hover:text-black font-bold bg-gray-100 hover:bg-gray-200 px-3 py-1.5 rounded-lg transition">
                                            ✏️ Editar
                                        </a>
                                        <form action="{{ route('admin.pages.destroy', $page->id) }}" method="POST" class="inline" onsubmit="return confirm('Tem certeza que deseja excluir a página \'{{ addslashes($page->titulo) }}\'?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 font-bold bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition">
                                                Excluir
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center text-gray-500">
                                    <p class="font-bold text-sm text-gray-700 mb-1">Nenhuma página pública criada ainda.</p>
                                    <p class="text-xs mb-4">Crie páginas como Termos de Uso e Política de Privacidade para gerar links públicos diretos.</p>
                                    <a href="{{ route('admin.pages.create') }}" class="inline-block bg-black hover:bg-gray-800 text-white font-bold text-xs px-5 py-2.5 rounded-xl transition">
                                        + Adicionar Primeira Página
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($pages->hasPages())
                <div class="mt-6">
                    {{ $pages->links() }}
                </div>
            @endif
        </div>

    </main>

    <script>
        function copiarLinkPagina(url, btn) {
            const textoOriginal = btn.textContent;
            const confirmarCopia = () => {
                btn.textContent = '✓ Copiado!';
                btn.classList.remove('bg-gray-100', 'text-gray-700');
                btn.classList.add('bg-emerald-100', 'text-emerald-800');
                setTimeout(() => {
                    btn.textContent = textoOriginal;
                    btn.classList.remove('bg-emerald-100', 'text-emerald-800');
                    btn.classList.add('bg-gray-100', 'text-gray-700');
                }, 2000);
            };

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(url).then(confirmarCopia);
            } else {
                const temp = document.createElement('input');
                temp.value = url;
                document.body.appendChild(temp);
                temp.select();
                document.execCommand('copy');
                document.body.removeChild(temp);
                confirmarCopia();
            }
        }
    </script>

</body>
</html>
