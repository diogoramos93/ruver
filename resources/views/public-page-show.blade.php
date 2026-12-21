<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @php
        $organizer = request()->get('currentOrganizer');

        $brandLogo = ($organizer && $organizer->logo)
            ? asset('storage/' . $organizer->logo)
            : asset('images/1-Ruver Logo.svg');

        $brandColor = ($organizer && $organizer->cor_marca)
            ? $organizer->cor_marca
            : '#000000';

        $brandIcon = ($organizer && $organizer->icone)
            ? asset('storage/' . $organizer->icone)
            : asset('images/favicon.png');
    @endphp

    <link rel="icon" type="image/png" href="{{ $brandIcon }}">
    <title>{{ $page->titulo }} - {{ config('app.name', 'Ruver') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .public-page-content h1,
        .public-page-content h2 {
            font-size: 1.25rem;
            font-weight: 800;
            color: #111827;
            margin-top: 1.75rem;
            margin-bottom: 0.75rem;
            line-height: 1.35;
        }
        .public-page-content h3,
        .public-page-content h4 {
            font-size: 1.05rem;
            font-weight: 700;
            color: #1f2937;
            margin-top: 1.25rem;
            margin-bottom: 0.5rem;
        }
        .public-page-content p {
            margin-bottom: 1rem;
            line-height: 1.75;
            color: #374151;
            font-size: 0.95rem;
        }
        .public-page-content ul {
            list-style-type: disc;
            padding-left: 1.5rem;
            margin-bottom: 1rem;
            color: #374151;
        }
        .public-page-content ol {
            list-style-type: decimal;
            padding-left: 1.5rem;
            margin-bottom: 1rem;
            color: #374151;
        }
        .public-page-content li {
            margin-bottom: 0.4rem;
            line-height: 1.65;
            font-size: 0.95rem;
        }
        .public-page-content a {
            color: #4f46e5;
            text-decoration: underline;
            font-weight: 600;
        }
        .public-page-content strong {
            color: #111827;
            font-weight: 700;
        }
        .public-page-content blockquote {
            border-left: 4px solid #e5e7eb;
            padding-left: 1rem;
            color: #4b5563;
            font-style: italic;
            margin: 1rem 0;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased flex flex-col min-h-screen">

    <!-- HEADER SIMPLES (Apenas Logo + Voltar) -->
    <nav class="shadow-md" style="background-color: {{ $brandColor }};">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex justify-between items-center">
            <a href="{{ route('home') }}" class="flex items-center">
                <img src="{{ $brandLogo }}" alt="Logo" class="h-6 w-auto object-contain">
            </a>
            <a href="{{ route('home') }}" class="text-xs font-bold text-gray-300 hover:text-white transition">
                &larr; Voltar
            </a>
        </div>
    </nav>

    <!-- CONTEÚDO DA PÁGINA -->
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex-grow w-full">
        <article class="bg-white border border-gray-100 shadow-xl rounded-3xl p-6 sm:p-10">
            <header class="border-b border-gray-100 pb-6 mb-6">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">{{ $page->titulo }}</h1>
                <p class="text-xs text-gray-400 mt-2">
                    Última atualização em {{ $page->updated_at->format('d/m/Y') }}
                </p>
            </header>

            <div class="public-page-content">
                {!! $htmlConteudo !!}
            </div>
        </article>
    </main>

    <!-- RODAPÉ DISCRETO -->
    <footer class="bg-black text-gray-400 py-6 mt-12 border-t border-gray-900 text-xs">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-gray-300">&copy; {{ date('Y') }} {{ config('app.name', 'Ruver') }}. Todos os direitos reservados.</p>
            @include('partials.footer-public-pages')
        </div>
    </footer>

</body>
</html>
