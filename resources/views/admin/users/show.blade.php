<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}">
    <title>Usuário: {{ $user->name }} - Super Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased min-h-screen flex flex-col">

    <!-- HEADER / NAV -->
    <nav class="bg-black shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2">
                    <img src="{{ asset('images/1-Ruver Logo.svg') }}" alt="Ruver" class="h-8 w-auto">
                    <span class="bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 text-[10px] font-extrabold uppercase px-2 py-0.5 rounded-full tracking-wider">Super Admin</span>
                </a>
            </div>
            <a href="{{ route('admin.users.index') }}" class="text-xs font-bold text-gray-300 hover:text-white transition">
                &larr; Voltar para Usuários
            </a>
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

        <!-- CABEÇALHO DO USUÁRIO -->
        @php
            $zapDigitos = preg_replace('/\D/', '', (string) ($user->telefone ?? ''));
            if ($zapDigitos !== '' && strlen($zapDigitos) >= 10 && strlen($zapDigitos) <= 11 && !str_starts_with($zapDigitos, '55')) {
                $zapDigitos = '55' . $zapDigitos;
            }
            $idadeUsuario = $user->data_nascimento ? \Carbon\Carbon::parse($user->data_nascimento)->age : null;
        @endphp

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 sm:p-8 flex flex-col lg:flex-row justify-between gap-6">
            <div class="space-y-2">
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">{{ $user->name }}</h1>
                    @if($user->role === 'admin')
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-black text-white">Admin</span>
                    @elseif($user->role === 'organizador')
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-indigo-50 text-indigo-700 border border-indigo-200">Organizador</span>
                    @else
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-gray-100 text-gray-700">Cliente</span>
                    @endif
                </div>
                <p class="text-sm text-gray-600">{{ $user->email }}</p>
                <div class="flex flex-wrap gap-x-6 gap-y-1 text-xs text-gray-500 pt-2">
                    <span><strong>CPF:</strong> <span class="font-mono text-gray-800">{{ $user->cpf ?: '—' }}</span></span>
                    <span><strong>Passaporte:</strong> <span class="font-mono text-gray-800">{{ $user->passaporte ?: '—' }}</span></span>
                    <span><strong>WhatsApp:</strong> <span class="text-gray-800">{{ $user->telefone ?: '—' }}</span></span>
                    <span><strong>Cidade:</strong> <span class="text-gray-800">{{ $user->cidade ?: '—' }}</span></span>
                    <span><strong>Sexo:</strong> <span class="text-gray-800">{{ $user->sexo ?: '—' }}</span></span>
                    <span><strong>Nascimento:</strong> <span class="text-gray-800">{{ $user->data_nascimento ? $user->data_nascimento->format('d/m/Y') . " ({$idadeUsuario} anos)" : '—' }}</span></span>
                    <span><strong>Cadastro:</strong> <span class="text-gray-800">{{ $user->created_at?->format('d/m/Y H:i') ?? '—' }}</span></span>
                    <span><strong>Último pedido:</strong> <span class="text-gray-800">{{ $ultimoPedido?->created_at?->format('d/m/Y H:i') ?? 'Nunca comprou' }}</span></span>
                </div>
            </div>

            <div class="flex flex-wrap lg:flex-col items-start lg:items-end justify-start gap-2 shrink-0">
                @if($zapDigitos !== '')
                    <a href="https://wa.me/{{ $zapDigitos }}" target="_blank" rel="noopener noreferrer"
                       class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs px-4 py-2.5 rounded-xl transition shadow-sm">
                        Chamar no WhatsApp
                    </a>
                @endif

                @if($podeExcluir)
                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Tem certeza que deseja excluir este cliente? Ele não possui nenhum pedido.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 font-bold text-xs px-4 py-2.5 rounded-xl transition">
                            Excluir Cliente
                        </button>
                    </form>
                @else
                    <span class="bg-gray-100 text-gray-500 border border-gray-200 font-bold text-[11px] px-3 py-2 rounded-xl">
                        Exclusão bloqueada (histórico ou perfil protegido)
                    </span>
                @endif

                <!-- Espaço reservado para etapa futura (não funcional) -->
                <span title="Disponível em uma próxima etapa"
                      class="bg-gray-50 text-gray-400 border border-gray-200 font-bold text-[11px] px-3 py-1.5 rounded-xl cursor-not-allowed">
                    Opt-in Marketing (LGPD) · Em breve
                </span>
            </div>
        </div>

        <!-- KPIs DO USUÁRIO -->
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="bg-white border border-gray-100 p-5 rounded-3xl shadow-sm">
                <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Total Pago</span>
                <div class="text-xl font-extrabold text-emerald-600 font-mono mt-2">R$ {{ number_format($totalPago, 2, ',', '.') }}</div>
            </div>
            <div class="bg-white border border-gray-100 p-5 rounded-3xl shadow-sm">
                <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Pedidos Pagos</span>
                <div class="text-xl font-extrabold text-gray-900 font-mono mt-2">{{ $qtdPagos }}</div>
            </div>
            <div class="bg-white border border-gray-100 p-5 rounded-3xl shadow-sm">
                <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Pendentes</span>
                <div class="text-xl font-extrabold text-amber-600 font-mono mt-2">{{ $pedidosPendentes->count() }}</div>
            </div>
            <div class="bg-white border border-gray-100 p-5 rounded-3xl shadow-sm">
                <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Cancelados</span>
                <div class="text-xl font-extrabold text-red-600 font-mono mt-2">{{ $pedidosCancelados->count() }}</div>
            </div>
            <div class="bg-white border border-gray-100 p-5 rounded-3xl shadow-sm">
                <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Ticket Médio</span>
                <div class="text-xl font-extrabold text-gray-900 font-mono mt-2">R$ {{ number_format($ticketMedio, 2, ',', '.') }}</div>
            </div>
        </div>

        <!-- CATEGORIAS & FAVORITOS -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-sm font-extrabold text-gray-900 uppercase tracking-wider mb-4">Categorias Compradas (Pagas)</h2>
                @if($categoriasInteresse->isEmpty())
                    <p class="text-sm text-gray-400">Nenhuma compra paga registrada ainda.</p>
                @else
                    <div class="flex flex-wrap gap-2">
                        @foreach($categoriasInteresse as $categoria => $qtd)
                            <span class="bg-gray-100 text-gray-800 text-xs font-bold px-3 py-1.5 rounded-full">
                                {{ $categoria }} <span class="text-gray-400 ml-1">({{ $qtd }})</span>
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-sm font-extrabold text-gray-900 uppercase tracking-wider mb-4">Eventos Favoritados ({{ $user->favoritos->count() }})</h2>
                @if($user->favoritos->isEmpty())
                    <p class="text-sm text-gray-400">Nenhum evento favoritado.</p>
                @else
                    <div class="space-y-2">
                        @foreach($user->favoritos as $fav)
                            <div class="flex items-center justify-between text-sm bg-gray-50 px-3 py-2 rounded-xl border border-gray-100">
                                <span class="font-bold text-gray-800 truncate pr-2">{{ $fav->titulo }}</span>
                                <span class="text-xs text-gray-500 shrink-0">{{ $fav->cidade }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- HISTÓRICO COMPLETO DE PEDIDOS -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-extrabold text-gray-900">Histórico Completo de Pedidos</h2>
                    <p class="text-xs text-gray-500">Inclui pedidos pagos, pendentes e cancelados.</p>
                </div>
                <span class="text-xs font-bold text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                    {{ $orders->count() }} registro{{ $orders->count() === 1 ? '' : 's' }}
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100 text-sm">
                    <thead class="bg-gray-50/80 text-[11px] font-extrabold text-gray-500 uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4 text-left">Pedido</th>
                            <th class="px-6 py-4 text-left">Evento / Lote</th>
                            <th class="px-6 py-4 text-left">Participantes</th>
                            <th class="px-6 py-4 text-left">Pagamento</th>
                            <th class="px-6 py-4 text-left">Status</th>
                            <th class="px-6 py-4 text-right">Valor</th>
                            <th class="px-6 py-4 text-left">Data</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($orders as $order)
                            <tr class="hover:bg-gray-50/60 transition align-top">
                                <td class="px-6 py-4 font-mono font-bold text-gray-900">#{{ $order->id }}</td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-900">{{ $order->ticket?->event?->titulo ?? 'Evento removido' }}</div>
                                    <div class="text-xs text-gray-500">{{ $order->ticket?->nome ?? 'Lote removido' }}</div>
                                    @if($order->ticket?->event?->organizer)
                                        <div class="text-[11px] text-gray-400">Org.: {{ $order->ticket->event->organizer->nome }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-700">
                                    @if($order->participants->isEmpty())
                                        <span class="text-gray-400">{{ $order->quantidade }} ingresso(s)</span>
                                    @else
                                        <ul class="space-y-0.5">
                                            @foreach($order->participants as $p)
                                                <li>
                                                    <span class="font-semibold">{{ $p->nome }}</span>
                                                    @if($p->checkin_at)
                                                        <span class="text-[10px] text-emerald-600 font-bold ml-1">✓ Check-in</span>
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs uppercase font-semibold text-gray-600">
                                    {{ str_replace('_', ' ', $order->forma_pagamento ?? '—') }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($order->status === 'pago')
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">Pago</span>
                                    @elseif($order->status === 'pendente')
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-amber-50 text-amber-700 border border-amber-200">Pendente</span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-red-50 text-red-700 border border-red-200">{{ ucfirst($order->status ?? 'Cancelado') }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right font-mono font-bold text-gray-900">
                                    R$ {{ number_format((float) $order->valor_total, 2, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-500 whitespace-nowrap">
                                    {{ $order->created_at?->format('d/m/Y H:i') ?? '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-500 text-sm">
                                    Este usuário ainda não realizou nenhum pedido.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </main>

</body>
</html>
