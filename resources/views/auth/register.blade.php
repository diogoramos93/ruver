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
    <title>Cadastro - {{ $brandName }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased min-h-screen flex flex-col bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]">

    <div class="flex-grow flex flex-col items-center justify-center p-4 py-10">
        <!-- Card de Registro -->
        <div class="bg-white rounded-3xl shadow-xl border border-gray-100 w-full max-w-2xl p-8 sm:p-10 relative overflow-hidden">
            
            @if($hasBrandLogo)
                <!-- Cabeçalho colorido para garantir contraste da logo White-Label -->
                <div class="-mx-8 sm:-mx-10 -mt-8 sm:-mt-10 mb-7 px-8 py-6 text-center" style="background-color: {{ $brandColor }};">
                    <a href="{{ route('home') }}" class="inline-block">
                        <img src="{{ $brandLogo }}" alt="{{ $brandName }}" class="h-10 max-h-12 w-auto mx-auto object-contain transition-transform hover:scale-105">
                    </a>
                </div>
                <div class="text-center mb-8">
                    <h2 class="text-2xl font-extrabold text-gray-900">Crie sua conta</h2>
                    <p class="text-sm text-gray-500 mt-1">Junte-se a nós e garanta sua vaga nos melhores eventos.</p>
                </div>
            @else
                <div class="absolute top-0 left-0 w-full h-2" style="background-color: {{ $brandColor }};"></div>

                <!-- Header -->
                <div class="text-center mb-8 mt-2">
                    <a href="{{ route('home') }}" class="inline-block mb-5">
                        <img src="{{ $brandLogo }}" alt="{{ $brandName }}" class="h-10 w-auto mx-auto transition-transform hover:scale-105">
                    </a>
                    <h2 class="text-2xl font-extrabold text-gray-900">Crie sua conta</h2>
                    <p class="text-sm text-gray-500 mt-1">Junte-se a nós e garanta sua vaga nos melhores eventos.</p>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <!-- Nome Completo -->
                    <div class="sm:col-span-2">
                        <label for="name" class="block text-sm font-bold text-gray-700 mb-1.5">Nome Completo *</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" 
                               class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black px-4 py-3 text-sm transition"
                               placeholder="Digite seu nome completo">
                        @error('name') <p class="text-red-500 text-xs font-bold mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    <!-- E-mail -->
                    <div class="sm:col-span-2">
                        <label for="email" class="block text-sm font-bold text-gray-700 mb-1.5">E-mail *</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" 
                               class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black px-4 py-3 text-sm transition"
                               placeholder="exemplo@email.com">
                        @error('email') <p class="text-red-500 text-xs font-bold mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    <!-- CPF -->
                    <div>
                        <label for="cpf" class="block text-sm font-bold text-gray-700 mb-1.5">CPF</label>
                        <input id="cpf" type="text" name="cpf" value="{{ old('cpf') }}" inputmode="numeric" maxlength="14"
                               class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black px-4 py-3 text-sm transition"
                               placeholder="000.000.000-00">
                        @error('cpf') <p class="text-red-500 text-xs font-bold mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    <!-- Passaporte -->
                    <div>
                        <label for="passaporte" class="block text-sm font-bold text-gray-700 mb-1.5">Passaporte</label>
                        <input id="passaporte" type="text" name="passaporte" value="{{ old('passaporte') }}" 
                               class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black px-4 py-3 text-sm transition"
                               placeholder="Para estrangeiros">
                        @error('passaporte') <p class="text-red-500 text-xs font-bold mt-1.5">{{ $message }}</p> @enderror
                    </div>
                    
                    <div class="sm:col-span-2 -mt-3 mb-1">
                        <p class="text-xs text-gray-500 font-medium">* Preencha obrigatoriamente o CPF ou o Passaporte.</p>
                    </div>

                    <!-- Data de Nascimento -->
                    <div>
                        <label for="data_nascimento" class="block text-sm font-bold text-gray-700 mb-1.5">Data de Nascimento *</label>
                        <input id="data_nascimento" type="date" name="data_nascimento" value="{{ old('data_nascimento') }}" required
                               class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black px-4 py-3 text-sm transition text-gray-600">
                        @error('data_nascimento') <p class="text-red-500 text-xs font-bold mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    <!-- Telefone -->
                    <div>
                        <label for="telefone" class="block text-sm font-bold text-gray-700 mb-1.5">WhatsApp / Telefone *</label>
                        <input id="telefone" type="text" name="telefone" value="{{ old('telefone') }}" required inputmode="tel" maxlength="20"
                               class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black px-4 py-3 text-sm transition"
                               placeholder="+00(00) 00000-0000">
                        @error('telefone') <p class="text-red-500 text-xs font-bold mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    <!-- Senha -->
                    <div>
                        <label for="password" class="block text-sm font-bold text-gray-700 mb-1.5">Senha *</label>
                        <input id="password" type="password" name="password" required autocomplete="new-password" 
                               class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black px-4 py-3 text-sm transition"
                               placeholder="••••••••">
                        @error('password') <p class="text-red-500 text-xs font-bold mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    <!-- Confirmar Senha -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-bold text-gray-700 mb-1.5">Confirmar Senha *</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" 
                               class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black px-4 py-3 text-sm transition"
                               placeholder="••••••••">
                        @error('password_confirmation') <p class="text-red-500 text-xs font-bold mt-1.5">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Aceite dos Termos de Uso -->
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-4">
                    <label class="flex items-start gap-3 cursor-pointer select-none">
                        <input id="aceite_termos" type="checkbox" name="aceite_termos" value="1" {{ old('aceite_termos') ? 'checked' : '' }} required
                               class="mt-0.5 rounded border-gray-300 text-black focus:ring-black w-4 h-4 shrink-0 cursor-pointer">
                        <span class="text-xs text-gray-600 leading-relaxed">
                            Li e concordo com os
                            <a href="{{ url('/p/termos-de-uso') }}" target="_blank" rel="noopener noreferrer"
                               class="font-extrabold text-gray-900 underline hover:text-black">
                                Termos de Uso
                            </a>
                            da plataforma. *
                        </span>
                    </label>
                    @error('aceite_termos') <p class="text-red-500 text-xs font-bold mt-1.5">{{ $message }}</p> @enderror
                </div>

                <!-- Botão de Cadastro -->
                <button type="submit" class="w-full bg-black hover:bg-gray-800 text-white font-bold py-4 px-4 rounded-xl shadow-md transition-all flex justify-center items-center mt-6 group">
                    Criar Minha Conta
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </button>
            </form>

            <!-- Link de Login -->
            <div class="mt-8 text-center text-sm text-gray-600 border-t border-gray-100 pt-6">
                Já possui uma conta? 
                <a href="{{ route('login') }}" class="font-extrabold text-black hover:underline transition">Faça login aqui</a>
            </div>

        </div>
        
        <!-- Rodapé -->
        <div class="mt-8 w-full text-center text-xs text-gray-400 font-medium">
            &copy; {{ date('Y') }} {{ $brandName }}. Todos os direitos reservados.
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const cpfInput = document.getElementById('cpf');
            const telInput = document.getElementById('telefone');

            if (cpfInput) {
                const aplicarMascaraCpf = (valor) => {
                    let v = valor.replace(/\D/g, '').slice(0, 11);
                    v = v.replace(/(\d{3})(\d)/, '$1.$2');
                    v = v.replace(/(\d{3})(\d)/, '$1.$2');
                    v = v.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
                    return v;
                };
                cpfInput.addEventListener('input', function () {
                    this.value = aplicarMascaraCpf(this.value);
                });
            }

            if (telInput) {
                const aplicarMascaraTel = (valor) => {
                    if (valor.trim().startsWith('+')) {
                        return '+' + valor.replace(/[^\d\s()-]/g, '').slice(0, 19);
                    }
                    let v = valor.replace(/\D/g, '').slice(0, 11);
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
                telInput.addEventListener('input', function () {
                    this.value = aplicarMascaraTel(this.value);
                });
            }
        });
    </script>

</body>
</html>