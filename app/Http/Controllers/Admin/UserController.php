<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller
{
    /**
     * Lista todos os usuários da plataforma com filtros e resumo de pedidos.
     */
    public function index(Request $request)
    {
        $query = User::query()
            ->withExists('organizer')
            ->withCount([
                'orders as total_pedidos',
                'orders as pedidos_pagos_count' => fn ($q) => $q->where('status', 'pago'),
                'orders as pedidos_pendentes_count' => fn ($q) => $q->where('status', 'pendente'),
                'orders as pedidos_cancelados_count' => fn ($q) => $q->where('status', 'cancelado'),
            ])
            ->withSum([
                'orders as total_pago' => fn ($q) => $q->where('status', 'pago'),
            ], 'valor_total');

        if ($request->filled('search')) {
            $busca = trim($request->search);
            $buscaDigitos = preg_replace('/\D/', '', $busca);

            $query->where(function ($q) use ($busca, $buscaDigitos) {
                $q->where('name', 'like', "%{$busca}%")
                    ->orWhere('email', 'like', "%{$busca}%")
                    ->orWhere('cpf', 'like', "%{$busca}%")
                    ->orWhere('passaporte', 'like', "%{$busca}%")
                    ->orWhere('telefone', 'like', "%{$busca}%")
                    ->orWhere('cidade', 'like', "%{$busca}%");

                if ($buscaDigitos !== '') {
                    $q->orWhereRaw("REPLACE(REPLACE(REPLACE(cpf, '.', ''), '-', ''), ' ', '') LIKE ?", ["%{$buscaDigitos}%"])
                        ->orWhereRaw("REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(telefone, '(', ''), ')', ''), '-', ''), ' ', ''), '+', '') LIKE ?", ["%{$buscaDigitos}%"]);
                }
            });
        }

        $perfil = $request->input('perfil', 'todos');
        if (in_array($perfil, ['cliente', 'organizador', 'admin'], true)) {
            $query->where('role', $perfil);
        }

        $compra = $request->input('compra', 'todos');
        if ($compra === 'pago') {
            $query->whereHas('orders', fn ($q) => $q->where('status', 'pago'));
        } elseif ($compra === 'pendente') {
            $query->whereHas('orders', fn ($q) => $q->where('status', 'pendente'));
        } elseif ($compra === 'sem_pedidos') {
            $query->whereDoesntHave('orders');
        }

        $users = $query->latest()->paginate(20)->withQueryString();

        $resumo = [
            'total' => User::count(),
            'clientes' => User::where('role', 'cliente')->count(),
            'com_pago' => User::whereHas('orders', fn ($q) => $q->where('status', 'pago'))->count(),
            'sem_pedidos' => User::where('role', 'cliente')->whereDoesntHave('orders')->count(),
        ];

        return view('admin.users.index', compact('users', 'resumo', 'perfil', 'compra'));
    }

    /**
     * Formulário para criar um novo usuário cliente.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Salva um novo usuário cliente (sempre com role 'cliente').
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'cpf' => [
                'required_without:passaporte',
                'nullable',
                'string',
                'max:18',
                function ($attribute, $value, $fail) {
                    $digits = User::normalizeCpf($value);
                    if (strlen($digits) !== 11) {
                        $fail('Informe um CPF válido com 11 dígitos.');
                        return;
                    }

                    $exists = User::whereRaw("REPLACE(REPLACE(REPLACE(cpf, '.', ''), '-', ''), ' ', '') = ?", [$digits])->exists();
                    if ($exists) {
                        $fail('Este CPF já está cadastrado na plataforma.');
                    }
                },
            ],
            'passaporte' => ['required_without:cpf', 'nullable', 'string', 'max:30', 'unique:users,passaporte'],
            'telefone' => [
                'required',
                'string',
                'max:20',
                function ($attribute, $value, $fail) use ($request) {
                    $digits = preg_replace('/\D/', '', (string) $value);
                    $minDigits = $request->filled('cpf') ? 10 : 7;
                    if (strlen($digits) < $minDigits) {
                        $fail($request->filled('cpf')
                            ? 'Informe um WhatsApp / Telefone válido com DDD.'
                            : 'Informe um WhatsApp / Telefone válido.');
                    }
                },
            ],
            'data_nascimento' => ['nullable', 'date'],
            'sexo' => ['nullable', 'in:Masculino,Feminino'],
            'cidade' => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:8'],
        ], [
            'cpf.required_without' => 'Informe o CPF ou o Passaporte.',
            'passaporte.required_without' => 'Informe o Passaporte ou o CPF.',
            'email.unique' => 'Este e-mail já está cadastrado na plataforma.',
            'passaporte.unique' => 'Este Passaporte já está cadastrado na plataforma.',
        ]);

        $cpfDigits = User::normalizeCpf($request->cpf);
        $cpfFormatado = $cpfDigits !== '' ? User::formatCpf($cpfDigits) : null;

        $senha = $request->filled('password')
            ? $request->password
            : Str::random(32);

        $user = User::create([
            'name' => trim($request->name),
            'email' => strtolower(trim($request->email)),
            'password' => Hash::make($senha),
            'role' => 'cliente',
            'cpf' => $cpfFormatado,
            'passaporte' => $request->filled('passaporte') ? trim($request->passaporte) : null,
            'telefone' => trim($request->telefone),
            'data_nascimento' => $request->data_nascimento ?: null,
            'sexo' => $request->sexo ?: null,
            'cidade' => $request->filled('cidade') ? trim($request->cidade) : null,
        ]);

        return redirect()
            ->route('admin.users.show', $user)
            ->with('success', 'Usuário cliente cadastrado com sucesso!');
    }

    /**
     * Ficha completa do usuário e histórico integral de pedidos.
     */
    public function show(User $user)
    {
        $user->load([
            'organizer',
            'favoritos.organizer',
            'orders' => fn ($q) => $q->with(['ticket.event.organizer', 'participants'])->latest(),
        ]);

        $orders = $user->orders;
        $pedidosPagos = $orders->where('status', 'pago');
        $pedidosPendentes = $orders->where('status', 'pendente');
        $pedidosCancelados = $orders->where('status', 'cancelado');

        $totalPago = (float) $pedidosPagos->sum('valor_total');
        $qtdPagos = $pedidosPagos->count();
        $totalIngressosPagos = (int) $pedidosPagos->sum(fn ($order) => $order->participants->count() ?: (int) $order->quantidade);
        $ticketMedio = $qtdPagos > 0 ? $totalPago / $qtdPagos : 0;

        $categoriasInteresse = $pedidosPagos
            ->map(fn ($order) => $order->ticket?->event?->categoria)
            ->filter()
            ->countBy()
            ->sortDesc();

        $ultimoPedido = $orders->first();
        $podeExcluir = $user->id !== auth()->id()
            && $user->role === 'cliente'
            && !$user->organizer
            && $orders->isEmpty();

        return view('admin.users.show', compact(
            'user',
            'orders',
            'pedidosPagos',
            'pedidosPendentes',
            'pedidosCancelados',
            'totalPago',
            'qtdPagos',
            'totalIngressosPagos',
            'ticketMedio',
            'categoriasInteresse',
            'ultimoPedido',
            'podeExcluir'
        ));
    }

    /**
     * Exclui apenas usuários 'cliente' sem nenhum pedido e sem vínculo com organizador.
     */
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Você não pode excluir a sua própria conta.');
        }

        if ($user->role !== 'cliente') {
            return redirect()->back()->with('error', 'Apenas contas de cliente podem ser excluídas por esta tela.');
        }

        if ($user->organizer()->exists()) {
            return redirect()->back()->with('error', 'Não é possível excluir: este usuário está vinculado a um organizador.');
        }

        if ($user->orders()->exists()) {
            return redirect()->back()->with('error', 'Não é possível excluir: este cliente possui histórico de pedidos (pago, pendente ou cancelado).');
        }

        $nome = $user->name;
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Cliente \"{$nome}\" excluído com sucesso.");
    }
}
