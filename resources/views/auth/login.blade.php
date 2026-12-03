<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - {{ config('app.name', 'IngressosApp') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased min-h-screen flex flex-col bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]">

    <div class="flex-grow flex flex-col items-center justify-center p-4 py-10">
        <!-- Card de Login -->
        <div class="bg-white rounded-3xl shadow-xl border border-gray-100 w-full max-w-md p-8 sm:p-10 relative overflow-hidden">
            
            <!-- Detalhe de cor no topo do card -->
            <div class="absolute top-0 left-0 w-full h-2 bg-black"></div>

            <!-- Header -->
            <div class="text-center mb-8 mt-2">
                <a href="{{ route('home') }}" class="inline-block mb-5">
                    <img src="{{ asset('images/1-Ruver Logo.svg') }}" alt="Ruver" class="h-10 w-auto mx-auto transition-transform hover:scale-105">
                </a>
                <h2 class="text-2xl font-extrabold text-gray-900">Acesse sua conta</h2>
                <p class="text-sm text-gray-500 mt-1">Bem-vindo de volta! Sinta a emoção do esporte.</p>
            </div>

            <!-- Session Status -->
            @if (session('status'))
                <div class="mb-5 font-bold text-sm text-green-600 bg-green-50 p-3 rounded-xl border border-green-200 text-center">
                    {{ session('status') }}
                </div>
            @endif

            @php
                $abaInicial = (session('status') || (($errors->has('email') || $errors->has('password') || old('email')) && !$errors->has('cpf') && !$errors->has('telefone')))
                    ? 'email'
                    : 'atleta';
            @endphp

            <!-- Abas de Acesso -->
            <div class="grid grid-cols-2 gap-1.5 bg-gray-100 p-1 rounded-2xl mb-6">
                <button type="button" id="tab-btn-atleta" onclick="selecionarAbaLogin('atleta')"
                        class="py-2.5 px-3 rounded-xl text-xs font-extrabold transition-all {{ $abaInicial === 'atleta' ? 'bg-black text-white shadow-sm' : 'text-gray-600 hover:text-black' }}">
                    Atleta (CPF + WhatsApp)
                </button>
                <button type="button" id="tab-btn-email" onclick="selecionarAbaLogin('email')"
                        class="py-2.5 px-3 rounded-xl text-xs font-extrabold transition-all {{ $abaInicial === 'email' ? 'bg-black text-white shadow-sm' : 'text-gray-600 hover:text-black' }}">
                    E-mail e Senha
                </button>
            </div>

            <!-- ABA 1: LOGIN RÁPIDO DO ATLETA (CPF + TELEFONE) -->
            <form id="form-login-atleta" method="POST" action="{{ route('login.atleta') }}" class="space-y-5 {{ $abaInicial === 'atleta' ? '' : 'hidden' }}">
                @csrf

                <!-- Campo CPF -->
                <div>
                    <label for="atleta_cpf" class="block text-sm font-bold text-gray-700 mb-1.5">CPF</label>
                    <input id="atleta_cpf" type="text" name="cpf" value="{{ old('cpf') }}" required inputmode="numeric" maxlength="18" autocomplete="off"
                           class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black px-4 py-3 text-sm transition"
                           placeholder="000.000.000-00">
                    @error('cpf')
                        <p class="text-red-500 text-xs font-bold mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Campo WhatsApp / Telefone -->
                <div>
                    <label for="atleta_telefone" class="block text-sm font-bold text-gray-700 mb-1.5">WhatsApp / Telefone</label>
                    <input id="atleta_telefone" type="text" name="telefone" value="{{ old('telefone') }}" required inputmode="tel" maxlength="20" autocomplete="tel"
                           class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black px-4 py-3 text-sm transition"
                           placeholder="(00) 00000-0000">
                    @error('telefone')
                        <p class="text-red-500 text-xs font-bold mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Lembre-me -->
                <div class="flex items-center mt-2">
                    <input id="atleta_remember_me" type="checkbox" name="remember"
                           class="rounded border-gray-300 text-black shadow-sm focus:ring-black w-4 h-4 cursor-pointer">
                    <label for="atleta_remember_me" class="ml-2 text-sm text-gray-600 font-medium cursor-pointer">Lembrar de mim na próxima vez</label>
                </div>

                <!-- Botão de Acesso Atleta -->
                <button type="submit" class="w-full bg-black hover:bg-gray-800 text-white font-bold py-3.5 px-4 rounded-xl shadow-md transition-all flex justify-center items-center mt-2 group">
                    Entrar como Atleta
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </button>
            </form>

            <!-- ABA 2: LOGIN CLÁSSICO (E-MAIL E SENHA - ORGANIZADORES, ADMIN E ESTRANGEIROS) -->
            <form id="form-login-email" method="POST" action="{{ route('login') }}" class="space-y-5 {{ $abaInicial === 'email' ? '' : 'hidden' }}">
                @csrf

                <p class="text-xs text-gray-500 bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-center font-medium">
                    Para Organizadores, Administradores e Atletas Estrangeiros (Passaporte).
                </p>

                <!-- Campo E-mail -->
                <div>
                    <label for="email" class="block text-sm font-bold text-gray-700 mb-1.5">E-mail</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" 
                           class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black px-4 py-3 text-sm transition"
                           placeholder="Digite seu e-mail">
                    @error('email')
                        <p class="text-red-500 text-xs font-bold mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Campo Senha -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-sm font-bold text-gray-700">Senha</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-xs font-bold text-gray-400 hover:text-black transition">
                                Esqueceu a senha?
                            </a>
                        @endif
                    </div>
                    <input id="password" type="password" name="password" required autocomplete="current-password" 
                           class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black px-4 py-3 text-sm transition"
                           placeholder="••••••••">
                    @error('password')
                        <p class="text-red-500 text-xs font-bold mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Lembre-me -->
                <div class="flex items-center mt-2">
                    <input id="remember_me" type="checkbox" name="remember" 
                           class="rounded border-gray-300 text-black shadow-sm focus:ring-black w-4 h-4 cursor-pointer">
                    <label for="remember_me" class="ml-2 text-sm text-gray-600 font-medium cursor-pointer">Lembrar de mim na próxima vez</label>
                </div>

                <!-- Botão de Acesso -->
                <button type="submit" class="w-full bg-black hover:bg-gray-800 text-white font-bold py-3.5 px-4 rounded-xl shadow-md transition-all flex justify-center items-center mt-2 group">
                    Entrar na Plataforma
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </button>
            </form>

            <!-- Link de Cadastro -->
            @if (Route::has('register'))
                <div class="mt-8 text-center text-sm text-gray-600 border-t border-gray-100 pt-6">
                    Ainda não tem conta? 
                    <a href="{{ route('register') }}" class="font-extrabold text-black hover:underline transition">Cadastre-se agora</a>
                </div>
            @endif

        </div>
        
        <!-- Rodapé simples na tela de login -->
        <div class="mt-8 w-full text-center text-xs text-gray-400 font-medium">
            &copy; {{ date('Y') }} {{ config('app.name', 'IngressosApp') }}. Todos os direitos reservados.
        </div>
    </div>

    <script>
        function selecionarAbaLogin(aba) {
            const formAtleta = document.getElementById('form-login-atleta');
            const formEmail = document.getElementById('form-login-email');
            const btnAtleta = document.getElementById('tab-btn-atleta');
            const btnEmail = document.getElementById('tab-btn-email');

            const ativoClasses = ['bg-black', 'text-white', 'shadow-sm'];
            const inativoClasses = ['text-gray-600', 'hover:text-black'];

            if (aba === 'email') {
                formAtleta.classList.add('hidden');
                formEmail.classList.remove('hidden');
                btnEmail.classList.add(...ativoClasses);
                btnEmail.classList.remove(...inativoClasses);
                btnAtleta.classList.remove(...ativoClasses);
                btnAtleta.classList.add(...inativoClasses);
            } else {
                formEmail.classList.add('hidden');
                formAtleta.classList.remove('hidden');
                btnAtleta.classList.add(...ativoClasses);
                btnAtleta.classList.remove(...inativoClasses);
                btnEmail.classList.remove(...ativoClasses);
                btnEmail.classList.add(...inativoClasses);
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const cpfInput = document.getElementById('atleta_cpf');
            const telInput = document.getElementById('atleta_telefone');

            if (cpfInput) {
                const aplicarMascaraCpf = (valor) => {
                    let v = valor.replace(/\D/g, '').slice(0, 11);
                    v = v.replace(/(\d{3})(\d)/, '$1.$2');
                    v = v.replace(/(\d{3})(\d)/, '$1.$2');
                    v = v.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
                    return v;
                };
                if (cpfInput.value) {
                    cpfInput.value = aplicarMascaraCpf(cpfInput.value);
                }
                cpfInput.addEventListener('input', function () {
                    this.value = aplicarMascaraCpf(this.value);
                });
            }

            if (telInput) {
                const aplicarMascaraTel = (valor) => {
                    let v = valor.replace(/\D/g, '');
                    if (v.startsWith('55') && v.length >= 12 && v.length <= 13) {
                        v = v.slice(2);
                    }
                    v = v.slice(0, 11);
                    if (v.length > 10) {
                        v = v.replace(/^(\d{2})(\d{5})(\d{4}).*/, '($1) $2-$3');
                    } else if (v.length > 6) {
                        v = v.replace(/^(\d{2})(\d{4})(\d{0,4}).*/, '($1) $2-$3');
                    } else if (v.length > 2) {
                        v = v.replace(/^(\d{2})(\d{0,5})/, '($1) $2');
                    } else if (v.length > 0) {
                        v = v.replace(/^(\d*)/, '($1');
                    }
                    return v;
                };
                if (telInput.value) {
                    telInput.value = aplicarMascaraTel(telInput.value);
                }
                telInput.addEventListener('input', function () {
                    this.value = aplicarMascaraTel(this.value);
                });
            }
        });
    </script>

</body>
</html>