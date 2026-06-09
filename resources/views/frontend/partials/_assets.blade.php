{{-- Styles --}}
@vite(['resources/css/app.css', 'resources/js/app.js'])

{{-- Custom Fonts --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
    :root {
        --primary: {{ $settings->general['primary_color'] ?? '#000000' }};
        --secondary: {{ $settings->general['secondary_color'] ?? '#ffffff' }};
    }
    body {
        font-family: 'Inter', sans-serif;
    }
</style>

@stack('styles')
