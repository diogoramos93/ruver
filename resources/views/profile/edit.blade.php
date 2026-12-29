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
        <title>Configurações da Conta - {{ $brandName }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-50 text-gray-900 font-sans antialiased flex flex-col min-h-screen">

        <!-- Navbar Customizada (Igual à do Meu Painel) -->
        <nav class="shadow-md" style="background-color: {{ $brandColor }};">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex justify-between items-center">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center">
                    <img src="{{ $brandLogo }}" alt="{{ $brandName }}" class="{{ $hasBrandLogo ? 'h-6 md:h-8 max-h-10' : 'h-6' }} w-auto object-contain">
                </a>

                <div class="flex items-center space-x-4">
                    <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-gray-300 hover:text-white transition">← Início</a>
                </div>
            </div>
        </nav>

        <!-- Conteúdo Principal -->
        <main class="max-w-4xl mx-auto px-4 py-10 flex-grow w-full space-y-6">
            
            <!-- Cabeçalho da Página -->
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-gray-900">Configurações da Conta</h1>
                <p class="text-sm text-gray-500 mt-1">Atualize seus dados pessoais, senha e gerencie sua segurança.</p>
            </div>

            <!-- Box: Informações do Perfil (onde estão os campos que criamos) -->
            <div class="p-4 sm:p-8 bg-white shadow-sm sm:rounded-2xl border border-gray-200">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Box: Atualizar Senha -->
            <div class="p-4 sm:p-8 bg-white shadow-sm sm:rounded-2xl border border-gray-200">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Box: Excluir Conta -->
            <div class="p-4 sm:p-8 bg-white shadow-sm sm:rounded-2xl border border-gray-200">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
            
        </main>

        <!-- Footer -->
        <footer class="bg-black text-gray-400 py-6 mt-12 border-t border-gray-900 text-xs">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <p class="text-gray-300">&copy; {{ date('Y') }} {{ $brandName }}. Todos os direitos reservados.</p>
            </div>
        </footer>

    </body>
</html>