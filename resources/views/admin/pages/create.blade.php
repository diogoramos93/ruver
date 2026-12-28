<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}">
    <title>Adicionar Página Pública - Super Admin</title>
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
            </div>
            <a href="{{ route('admin.pages.index') }}" class="text-xs font-bold text-gray-300 hover:text-white transition">
                &larr; Voltar para Páginas Públicas
            </a>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex-grow w-full space-y-8">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Adicionar Página Pública</h1>
            <p class="text-xs text-gray-500 mt-1">Crie uma nova página institucional acessível exclusivamente pelo link direto gerado</p>
        </div>

        <div class="bg-white border border-gray-100 shadow-xl sm:rounded-3xl p-6 sm:p-8">
            <form action="{{ route('admin.pages.store') }}" method="POST" class="space-y-6">
                @csrf

                @include('admin.pages._form')

                <div class="pt-4 border-t border-gray-100 flex justify-end space-x-3">
                    <a href="{{ route('admin.pages.index') }}" class="text-xs font-bold text-gray-500 hover:text-gray-800 px-4 py-3 transition">
                        Cancelar
                    </a>
                    <button type="submit" class="bg-black hover:bg-gray-800 text-white font-bold text-xs px-6 py-3 rounded-xl transition shadow-md">
                        Salvar Página
                    </button>
                </div>
            </form>
        </div>
    </main>

</body>
</html>
