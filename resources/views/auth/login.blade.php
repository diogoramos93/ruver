<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $organizer = request()->get('currentOrganizer');
        $hasBrandLogo = $organizer
            && !empty($organizer->logo)
            && \Illuminate\Support\Facades\Storage::disk('public')->exists($organizer->logo);
        $hasBrandIcon = $organizer
            && !empty($organizer->icone)
            && \Illuminate\Support\Facades\Storage::disk('public')->exists($organizer->icone);
        $brandVersion = $organizer?->updated_at?->timestamp ?? 2;

        $brandLogo = $hasBrandLogo
            ? asset('storage/' . $organizer->logo) . '?v=' . $brandVersion
            : asset('images/1-Ruver Logo.svg');
        $brandColor = ($organizer && !empty($organizer->cor_marca))
            ? $organizer->cor_marca
            : '#000000';
        $brandIcon = $hasBrandIcon
            ? asset('storage/' . $organizer->icone) . '?v=' . $brandVersion
            : asset('images/favicon.png');
        $brandIconExt = strtolower(pathinfo($hasBrandIcon ? $organizer->icone : 'favicon.png', PATHINFO_EXTENSION));
        $brandIconType = match ($brandIconExt) {
            'svg' => 'image/svg+xml',
            'ico' => 'image/x-icon',
            'webp' => 'image/webp',
            'jpg', 'jpeg' => 'image/jpeg',
            default => 'image/png',
        };
        $brandName = ($organizer && !empty($organizer->nome)) ? $organizer->nome : config('app.name', 'Ruver');
    @endphp
    <link rel="icon" type="{{ $brandIconType }}" href="{{ $brandIcon }}">
    <link rel="shortcut icon" href="{{ $brandIcon }}">
    <title>Login - {{ $brandName }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased min-h-screen flex flex-col bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]">

    <div class="flex-grow flex flex-col items-center justify-center p-4 py-10">
        <!-- Card de Login -->
        <div class="bg-white rounded-3xl shadow-xl border border-gray-100 w-full max-w-md p-8 sm:p-10 relative overflow-hidden">
            
            @if($hasBrandLogo)
                <!-- Cabeçalho colorido para garantir contraste da logo White-Label -->
                <div class="-mx-8 sm:-mx-10 -mt-8 sm:-mt-10 mb-7 px-8 py-6 text-center" style="background-color: {{ $brandColor }};">
                    <a href="{{ route('home') }}" class="inline-block">
                        <img src="{{ $brandLogo }}" alt="{{ $brandName }}" class="h-10 max-h-12 w-auto mx-auto object-contain transition-transform hover:scale-105">
                    </a>
                </div>
                <div class="text-center mb-8">
                    <h2 class="text-2xl font-extrabold text-gray-900">Acesse sua conta</h2>
                    <p class="text-sm text-gray-500 mt-1">Bem-vindo de volta! Sinta a emoção do esporte.</p>
                </div>
            @else
                <!-- Detalhe de cor no topo do card -->
                <div class="absolute top-0 left-0 w-full h-2" style="background-color: {{ $brandColor }};"></div>

                <!-- Header -->
                <div class="text-center mb-8 mt-2">
                    <a href="{{ route('home') }}" class="inline-block mb-5">
                        <img src="{{ $brandLogo }}" alt="{{ $brandName }}" class="h-10 w-auto mx-auto transition-transform hover:scale-105">
                    </a>
                    <h2 class="text-2xl font-extrabold text-gray-900">Acesse sua conta</h2>
                    <p class="text-sm text-gray-500 mt-1">Bem-vindo de volta! Sinta a emoção do esporte.</p>
                </div>
            @endif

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
                $docInicial = old('tipo_documento', 'cpf');
            @endphp

            <!-- Abas de Acesso -->
            <div class="grid grid-cols-2 gap-1.5 bg-gray-100 p-1 rounded-2xl mb-6">
                <button type="button" id="tab-btn-atleta" onclick="selecionarAbaLogin('atleta')"
                        class="py-2.5 px-3 rounded-xl text-xs font-extrabold transition-all {{ $abaInicial === 'atleta' ? 'bg-black text-white shadow-sm' : 'text-gray-600 hover:text-black' }}">
                    Sou Atleta
                </button>
                <button type="button" id="tab-btn-email" onclick="selecionarAbaLogin('email')"
                        class="py-2.5 px-3 rounded-xl text-xs font-extrabold transition-all {{ $abaInicial === 'email' ? 'bg-black text-white shadow-sm' : 'text-gray-600 hover:text-black' }}">
                    Sou organizador
                </button>
            </div>

            <!-- ABA 1: LOGIN RÁPIDO DO ATLETA (CPF / PASSAPORTE + TELEFONE) -->
            <form id="form-login-atleta" method="POST" action="{{ route('login.atleta') }}" class="space-y-5 {{ $abaInicial === 'atleta' ? '' : 'hidden' }}">
                @csrf

                <!-- Dropdown Moderno de Tipo de Documento -->
                <div class="relative" id="dropdown-doc-wrapper">
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">Tipo de Documento</label>
                    <input type="hidden" name="tipo_documento" id="input_tipo_documento" value="{{ $docInicial }}">

                    <!-- Botão Principal Cinza Moderno com Texto Preto -->
                    <button type="button" id="btn-dropdown-doc" onclick="toggleDropdownDoc()"
                            class="w-full bg-gray-100 hover:bg-gray-200/80 border border-gray-200 text-gray-900 font-bold text-sm rounded-xl px-4 py-3 shadow-sm flex items-center justify-between transition-all focus:outline-none focus:border-black focus:ring-1 focus:ring-black">
                        <span class="flex items-center gap-2.5">
                            <!-- Ícone Documento -->
                            <svg id="icon-doc-cpf" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-gray-700 {{ $docInicial === 'cpf' ? '' : 'hidden' }}">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6-10.125a1.875 1.875 0 1 1-3.75 0 1.875 1.875 0 0 1 3.75 0Zm1.294 6.336a6.721 6.721 0 0 1-3.17.789 6.721 6.721 0 0 1-3.168-.789 3.376 3.376 0 0 1 6.338 0Z" />
                            </svg>
                            <!-- Ícone Globo (Estrangeiro) -->
                            <svg id="icon-doc-passaporte" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-gray-700 {{ $docInicial === 'passaporte' ? '' : 'hidden' }}">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418" />
                            </svg>
                            <span id="texto-dropdown-doc">
                                {{ $docInicial === 'passaporte' ? 'Estrangeiro (Passaporte)' : 'CPF (Brasil)' }}
                            </span>
                        </span>
                        <svg id="seta-dropdown-doc" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 text-gray-600 transition-transform duration-200">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>

                    <!-- Menu Suspenso (Caixinha que abre para baixo) -->
                    <div id="menu-dropdown-doc" class="hidden absolute left-0 right-0 mt-1.5 bg-white border border-gray-200 rounded-2xl shadow-xl z-20 overflow-hidden py-1">
                        <button type="button" onclick="selecionarOpcaoDoc('cpf')"
                                class="w-full px-4 py-3 text-left text-sm flex items-center justify-between hover:bg-gray-100 transition-colors">
                            <div>
                                <p class="font-extrabold text-gray-900">CPF</p>
                                <p class="text-xs text-gray-500">Para atletas brasileiros</p>
                            </div>
                            <svg id="check-doc-cpf" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 text-black {{ $docInicial === 'cpf' ? '' : 'hidden' }}">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        </button>

                        <div class="border-t border-gray-100"></div>

                        <button type="button" onclick="selecionarOpcaoDoc('passaporte')"
                                class="w-full px-4 py-3 text-left text-sm flex items-center justify-between hover:bg-gray-100 transition-colors">
                            <div>
                                <p class="font-extrabold text-gray-900">Passaporte</p>
                                <p class="text-xs text-gray-500">Para atletas estrangeiros</p>
                            </div>
                            <svg id="check-doc-passaporte" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 text-black {{ $docInicial === 'passaporte' ? '' : 'hidden' }}">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Campo CPF / Passaporte -->
                <div>
                    <label id="label_atleta_cpf" for="atleta_cpf" class="block text-sm font-bold text-gray-700 mb-1.5">CPF</label>
                    <input id="atleta_cpf" type="text" name="cpf" value="{{ old('cpf') }}" required inputmode="numeric" maxlength="20" autocomplete="off"
                           class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black px-4 py-3 text-sm transition uppercase"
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

            <!-- ABA 2: LOGIN CLÁSSICO (E-MAIL E SENHA - ORGANIZADORES E ADMIN) -->
            <form id="form-login-email" method="POST" action="{{ route('login') }}" class="space-y-5 {{ $abaInicial === 'email' ? '' : 'hidden' }}">
                @csrf

                <p class="text-xs text-gray-500 bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-center font-medium">
                    Acesso exclusivo para Organizadores e Administradores.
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
            &copy; {{ date('Y') }} {{ $brandName }}. Todos os direitos reservados.
        </div>
    </div>

    <script>
        let tipoDocumentoAtual = "{{ $docInicial }}";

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

        function toggleDropdownDoc(forcarFechar = false) {
            const menu = document.getElementById('menu-dropdown-doc');
            const seta = document.getElementById('seta-dropdown-doc');
            if (!menu) return;

            if (forcarFechar || !menu.classList.contains('hidden')) {
                menu.classList.add('hidden');
                if (seta) seta.classList.remove('rotate-180');
            } else {
                menu.classList.remove('hidden');
                if (seta) seta.classList.add('rotate-180');
            }
        }

        function selecionarOpcaoDoc(tipo) {
            document.getElementById('input_tipo_documento').value = tipo;
            document.getElementById('texto-dropdown-doc').textContent = tipo === 'passaporte' ? 'Estrangeiro (Passaporte)' : 'CPF (Brasil)';

            // Alterna ícones do botão principal e checks do menu
            document.getElementById('icon-doc-cpf').classList.toggle('hidden', tipo !== 'cpf');
            document.getElementById('icon-doc-passaporte').classList.toggle('hidden', tipo !== 'passaporte');
            document.getElementById('check-doc-cpf').classList.toggle('hidden', tipo !== 'cpf');
            document.getElementById('check-doc-passaporte').classList.toggle('hidden', tipo !== 'passaporte');

            toggleDropdownDoc(true);
            alternarTipoDocumento(tipo, true);
        }

        function alternarTipoDocumento(tipo, limparCampo = true) {
            tipoDocumentoAtual = tipo;
            const cpfInput = document.getElementById('atleta_cpf');
            const cpfLabel = document.getElementById('label_atleta_cpf');
            const telInput = document.getElementById('atleta_telefone');

            if (!cpfInput) return;

            if (limparCampo) {
                cpfInput.value = '';
                cpfInput.focus();
            }

            if (tipo === 'passaporte') {
                cpfLabel.textContent = 'Número do Passaporte';
                cpfInput.placeholder = 'Ex: AB123456';
                cpfInput.setAttribute('inputmode', 'text');
                if (telInput) telInput.placeholder = '+1 000 000-0000';
            } else {
                cpfLabel.textContent = 'CPF';
                cpfInput.placeholder = '000.000.000-00';
                cpfInput.setAttribute('inputmode', 'numeric');
                if (telInput) telInput.placeholder = '(00) 00000-0000';
            }
        }

        // Fecha o dropdown ao clicar fora dele
        document.addEventListener('click', function (e) {
            const wrapper = document.getElementById('dropdown-doc-wrapper');
            if (wrapper && !wrapper.contains(e.target)) {
                toggleDropdownDoc(true);
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            const cpfInput = document.getElementById('atleta_cpf');
            const telInput = document.getElementById('atleta_telefone');

            const aplicarMascaraCpf = (valor) => {
                let v = valor.replace(/\D/g, '').slice(0, 11);
                v = v.replace(/(\d{3})(\d)/, '$1.$2');
                v = v.replace(/(\d{3})(\d)/, '$1.$2');
                v = v.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
                return v;
            };

            const formatarPassaporte = (valor) => {
                return valor.replace(/[^a-zA-Z0-9]/g, '').toUpperCase().slice(0, 20);
            };

            if (cpfInput) {
                alternarTipoDocumento(tipoDocumentoAtual, false);

                if (cpfInput.value) {
                    cpfInput.value = tipoDocumentoAtual === 'cpf'
                        ? aplicarMascaraCpf(cpfInput.value)
                        : formatarPassaporte(cpfInput.value);
                }

                cpfInput.addEventListener('input', function () {
                    if (tipoDocumentoAtual === 'cpf') {
                        this.value = aplicarMascaraCpf(this.value);
                    } else {
                        this.value = formatarPassaporte(this.value);
                    }
                });
            }

            if (telInput) {
                const aplicarMascaraTel = (valor) => {
                    if (tipoDocumentoAtual === 'passaporte') {
                        return valor.replace(/[^0-9+\s()-]/g, '').slice(0, 20);
                    }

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