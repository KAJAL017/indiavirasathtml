<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    @include('frontend.partials._seo')
    
    {{-- Assets & Fonts --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    {{-- Global & Page Specific Styles --}}
    @include('frontend.partials._styles')
    @stack('styles')
</head>
<body class="scroll-smooth">

    @include('frontend.partials._announcement')

    @include('frontend.partials._header')

    @include('frontend.partials._mobile-menu')

    {{-- Main Content Slot --}}
    <main id="main-content">
        @yield('content')
    </main>

    {{-- Footer Section --}}
    @include('frontend.partials._footer')

    {{-- Overlays & Modals (Matches index.html order) --}}
    <div id="overlay" class="overlay fixed inset-0 bg-black bg-opacity-50 z-50"></div>
    @include('frontend.partials._search-modal')
    @include('frontend.partials._account-sidebar')
    @include('frontend.partials._cart-sidebar')

    {{-- Toast Notifications --}}
    @if(session('success'))
        <x-frontend.toast type="success" :message="session('success')" />
    @endif
    @if(session('error'))
        <x-frontend.toast type="error" :message="session('error')" />
    @endif

    {{-- Scripts --}}
    @include('frontend.partials._scripts')

    @yield('extra_html')
</body>
</html>
