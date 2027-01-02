<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}">
    <title>Gerenciar Usuários - Super Admin</title>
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
                    <a href="{{ route('admin.pages.index') }}" class="text-sm font-semibold text-gray-400 hover:text-white transition pb-1">Páginas Públicas</a>
                    <a href="{{ route('admin.users.index') }}" class="text-sm font-bold text-white border-b-2 border-white pb-1">Usuários</a>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.users.create') }}" class="bg-white hover:bg-gray-100 text-black font-extrabold text-xs px-4 py-2 rounded-xl transition shadow-sm">
                    + Novo Cliente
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

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-2xl text-sm font-bold shadow-sm">
                {{ session('error') }}
            </div>
        @endif

        <!-- CABEÇALHO -->
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Usuários e Clientes</h1>
                <p class="text-sm text-gray-500 mt-1">Consulte cadastros, histórico completo de pedidos e gerencie exclusões seguras.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <!-- Recurso reservado para etapa futura (desabilitado propositalmente) -->
                <button type="button" disabled title="Disponível em uma próxima etapa"
                        class="bg-gray-100 text-gray-400 border border-gray-200 font-bold text-xs px-4 py-2.5 rounded-xl cursor-not-allowed flex items-center gap-1.5">
                    <span>Exportar CSV</span>
                    <span class="bg-gray-200 text-gray-500 text-[9px] uppercase px-1.5 py-0.5 rounded-md">Em breve</span>
                </button>
                <span title="Disponível em uma próxima etapa"
                      class="bg-gray-100 text-gray-400 border border-gray-200 font-bold text-xs px-4 py-2.5 rounded-xl cursor-not-allowed flex items-center gap-1.5">
                    <span>Opt-in Marketing (LGPD)</span>
                    <span class="bg-gray-200 text-gray-500 text-[9px] uppercase px-1.5 py-0.5 rounded-md">Em breve</span>
                </span>
            </div>
        </div>

        <!-- KPIs -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white border border-gray-100 p-5 rounded-3xl shadow-sm">
                <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Total de Usuários</span>
                <div class="text-2xl font-extrabold text-gray-900 font-mono mt-2">{{ $resumo['total'] }}</div>
            </div>
            <div class="bg-white border border-gray-100 p-5 rounded-3xl shadow-sm">
                <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Clientes</span>
                <div class="text-2xl font-extrabold text-gray-900 font-mono mt-2">{{ $resumo['clientes'] }}</div>
            </div>
            <div class="bg-white border border-gray-100 p-5 rounded-3xl shadow-sm">
                <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Com Pedido Pago</span>
                <div class="text-2xl font-extrabold text-emerald-600 font-mono mt-2">{{ $resumo['com_pago'] }}</div>
            </div>
            <div class="bg-white border border-gray-100 p-5 rounded-3xl shadow-sm">
                <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Clientes Sem Pedidos</span>
                <div class="text-2xl font-extrabold text-amber-600 font-mono mt-2">{{ $resumo['sem_pedidos'] }}</div>
            </div>
        </div>

        <!-- BUSCA E FILTROS -->
        <form method="GET" action="{{ route('admin.users.index') }}" class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <div class="md:col-span-5">
                <label class="block text-[10px] font-extrabold text-gray-500 uppercase tracking-wider mb-1">Buscar</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nome, e-mail, CPF, passaporte, telefone ou cidade..."
                       class="block w-full border-gray-200 rounded-xl text-sm focus:ring-black focus:border-black">
            </div>
            <div class="md:col-span-3">
                <label class="block text-[10px] font-extrabold text-gray-500 uppercase tracking-wider mb-1">Perfil</label>
                <select name="perfil" class="block w-full border-gray-200 rounded-xl text-sm focus:ring-black focus:border-black">
                    <option value="todos" @selected($perfil === 'todos')>Todos os perfis</option>
                    <option value="cliente" @selected($perfil === 'cliente')>Clientes</option>
                    <option value="organizador" @selected($perfil === 'organizador')>Organizadores</option>
                    <option value="admin" @selected($perfil === 'admin')>Admins</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-[10px] font-extrabold text-gray-500 uppercase tracking-wider mb-1">Histórico</label>
                <select name="compra" class="block w-full border-gray-200 rounded-xl text-sm focus:ring-black focus:border-black">
                    <option value="todos" @selected($compra === 'todos')>Todos</option>
                    <option value="pago" @selected($compra === 'pago')>Já pagaram</option>
                    <option value="pendente" @selected($compra === 'pendente')>Com pendente</option>
                    <option value="sem_pedidos" @selected($compra === 'sem_pedidos')>Sem pedidos</option>
                </select>
            </div>
            <div class="md:col-span-2 flex items-center gap-2">
                <button type="submit" class="w-full bg-black hover:bg-gray-800 text-white font-bold text-sm px-4 py-2.5 rounded-xl transition shadow-sm h-[42px]">
                    Filtrar
                </button>
                @if(request()->hasAny(['search', 'perfil', 'compra']))
                    <a href="{{ route('admin.users.index') }}" class="text-xs font-bold text-gray-400 hover:text-gray-700 px-2 shrink-0">Limpar</a>
                @endif
            </div>
        </form>

        <!-- TABELA -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100 text-sm">
                    <thead class="bg-gray-50/80 text-[11px] font-extrabold text-gray-500 uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4 text-left">Usuário</th>
                            <th class="px-6 py-4 text-left">Perfil</th>
                            <th class="px-6 py-4 text-left">Documento / Contato</th>
                            <th class="px-6 py-4 text-left">Pedidos</th>
                            <th class="px-6 py-4 text-right">Total Pago</th>
                            <th class="px-6 py-4 text-left">Cadastro</th>
                            <th class="px-6 py-4 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($users as $item)
                            @php
                                $podeExcluir = $item->id !== auth()->id()
                                    && $item->role === 'cliente'
                                    && !$item->organizer_exists
                                    && $item->total_pedidos === 0;
                            @endphp
                            <tr class="hover:bg-gray-50/60 transition">
                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.users.show', $item) }}" class="font-bold text-gray-900 hover:underline block">
                                        {{ $item->name }}
                                    </a>
                                    <span class="text-xs text-gray-500">{{ $item->email }}</span>
                                    @if($item->cidade)
                                        <span class="block text-[11px] text-gray-400">{{ $item->cidade }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if($item->role === 'admin')
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-black text-white">Admin</span>
                                    @elseif($item->role === 'organizador')
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-indigo-50 text-indigo-700 border border-indigo-200">Organizador</span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-gray-100 text-gray-700">Cliente</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <div class="font-mono font-semibold text-gray-800">{{ $item->cpf ?: ($item->passaporte ?: '—') }}</div>
                                    <div class="text-gray-500 mt-0.5">{{ $item->telefone ?: 'Sem telefone' }}</div>
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    @if($item->total_pedidos === 0)
                                        <span class="text-gray-400 font-semibold">Nenhum pedido</span>
                                    @else
                                        <div class="flex flex-wrap gap-1">
                                            @if($item->pedidos_pagos_count > 0)
                                                <span class="px-2 py-0.5 rounded-full font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    {{ $item->pedidos_pagos_count }} pago{{ $item->pedidos_pagos_count > 1 ? 's' : '' }}
                                                </span>
                                            @endif
                                            @if($item->pedidos_pendentes_count > 0)
                                                <span class="px-2 py-0.5 rounded-full font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                                    {{ $item->pedidos_pendentes_count }} pend.
                                                </span>
                                            @endif
                                            @if($item->pedidos_cancelados_count > 0)
                                                <span class="px-2 py-0.5 rounded-full font-bold bg-red-50 text-red-700 border border-red-200">
                                                    {{ $item->pedidos_cancelados_count }} canc.
                                                </span>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right font-mono font-bold text-gray-900">
                                    R$ {{ number_format((float) ($item->total_pago ?? 0), 2, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-500">
                                    {{ $item->created_at?->format('d/m/Y') ?? '—' }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.users.show', $item) }}" class="text-xs font-bold bg-gray-100 hover:bg-gray-200 text-gray-900 px-3 py-1.5 rounded-lg transition">
                                            Histórico
                                        </a>
                                        @if($podeExcluir)
                                            <form method="POST" action="{{ route('admin.users.destroy', $item) }}" onsubmit="return confirm('Tem certeza que deseja excluir este cliente sem histórico de pedidos?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs font-bold bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 px-3 py-1.5 rounded-lg transition">
                                                    Excluir
                                                </button>
                                            </form>
                                        @else
                                            <span title="Protegido: possui pedidos ou não é conta de cliente"
                                                  class="text-[11px] font-bold bg-gray-50 text-gray-400 border border-gray-200 px-2.5 py-1.5 rounded-lg">
                                                Protegido
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-500 text-sm">
                                    Nenhum usuário encontrado para os filtros selecionados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($users->hasPages())
                <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/50">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </main>

</body>
</html>
