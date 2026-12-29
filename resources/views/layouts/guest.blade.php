<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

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
                : null;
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
        <title>{{ $brandName }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
            <div>
                <a href="{{ route('home') }}">
                    @if($hasBrandLogo)
                        <div class="px-5 py-3 rounded-2xl shadow-md" style="background-color: {{ $brandColor }};">
                            <img src="{{ $brandLogo }}" alt="{{ $brandName }}" class="h-10 max-h-12 w-auto object-contain">
                        </div>
                    @else
                        <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                    @endif
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
