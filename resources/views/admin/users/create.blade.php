<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}">
    <title>Novo Usuário Cliente - Super Admin</title>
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

    <main class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex-grow w-full">
        <div class="mb-6">
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Cadastrar Novo Cliente</h1>
            <p class="text-sm text-gray-500 mt-1">Cria uma conta com perfil <strong>cliente</strong>. Organizadores devem ser criados em <a href="{{ route('admin.organizers.create') }}" class="underline font-bold text-gray-700">Organizadores</a>.</p>
        </div>

        @if($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-2xl text-sm font-medium">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.users.store') }}" class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 sm:p-8 space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-gray-700 mb-1">Nome Completo *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black text-sm">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">E-mail *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black text-sm">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">WhatsApp / Telefone *</label>
                    <input type="tel" name="telefone" value="{{ old('telefone') }}" required placeholder="(48) 99999-9999 ou +DDI" class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black text-sm">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">CPF (Residente no Brasil)</label>
                    <input type="text" name="cpf" value="{{ old('cpf') }}" placeholder="000.000.000-00" class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black text-sm">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Passaporte (Estrangeiro)</label>
                    <input type="text" name="passaporte" value="{{ old('passaporte') }}" placeholder="Nº Passaporte" class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black text-sm">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Data de Nascimento</label>
                    <input type="date" name="data_nascimento" value="{{ old('data_nascimento') }}" class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black text-sm">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Sexo</label>
                    <select name="sexo" class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black text-sm">
                        <option value="">Não informado</option>
                        <option value="Masculino" @selected(old('sexo') === 'Masculino')>Masculino</option>
                        <option value="Feminino" @selected(old('sexo') === 'Feminino')>Feminino</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-gray-700 mb-1">Cidade</label>
                    <input type="text" name="cidade" value="{{ old('cidade') }}" placeholder="Ex: Sombrio - SC" class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black text-sm">
                </div>

                <div class="md:col-span-2 border-t border-gray-100 pt-5">
                    <label class="block text-sm font-bold text-gray-700 mb-1">Senha <span class="text-gray-400 font-normal">(Opcional — mín. 8 caracteres)</span></label>
                    <input type="password" name="password" placeholder="Deixe em branco para gerar senha aleatória segura" class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black text-sm">
                    <p class="text-xs text-gray-400 mt-1">O cliente consegue entrar normalmente usando CPF/Passaporte + WhatsApp.</p>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('admin.users.index') }}" class="text-xs font-bold text-gray-500 hover:text-gray-800 px-4 py-3 transition">
                    Cancelar
                </a>
                <button type="submit" class="bg-black hover:bg-gray-800 text-white font-bold text-sm px-6 py-3 rounded-xl transition shadow-sm">
                    Salvar Cliente
                </button>
            </div>
        </form>
    </main>

</body>
</html>
