<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'I.E.P. JESAL | Jesús el Salvador')</title>
        <meta name="description" content="@yield('meta_description', 'Educación inicial, primaria y secundaria en Curahuasi. Formación en valores, acompañamiento personalizado y educación de calidad.')">
        <meta property="og:type" content="website">
        <meta property="og:locale" content="es_PE">
        <meta property="og:title" content="@yield('og_title', 'I.E.P. JESAL | Jesús el Salvador')">
        <meta property="og:description" content="@yield('og_description', 'Formamos estudiantes con valores, acompañamiento y exigencia académica en Curahuasi.')">
        <meta property="og:image" content="@yield('og_image', 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1200&q=85')">
        <link rel="icon" type="image/png" href="{{ asset('images/jesal-logo.png') }}">
        <meta name="theme-color" content="#0D1230">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('head')
    </head>
    <body class="min-h-screen bg-background font-sans text-text-primary antialiased">
        <x-public.header />

        <main>
            @yield('content')
        </main>

        <x-public.footer />
        <x-public.mobile-nav />
        <x-public.whatsapp-button />
    </body>
</html>
