<!DOCTYPE html>
<html lang="{{ $hiteraLocale ?? 'id' }}" data-theme="{{ $hiteraTheme ?? 'dark' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="theme-color" content="#0a0a0f">
    <meta name="description" content="Manajemen keuangan, kesehatan, dan tugas dalam satu aplikasi.">
    <title>{{ $title ?? 'HITERA - Personal Life Management' }}</title>
    <link rel="icon" href="/logo.png">
    <link rel="apple-touch-icon" href="/logo.png">
    <link rel="manifest" href="/manifest.json">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[var(--bg-primary)] text-[var(--text-primary)] antialiased" @auth data-authenticated="1" @endauth @isset($bodyData) {{ $bodyData }} @endisset>
    {{ $slot }}

    {{-- Toast container (Toast.tsx) --}}
    <div id="toast-container" class="fixed bottom-6 left-1/2 -translate-x-1/2 z-[100] flex flex-col gap-2 pointer-events-none"></div>
    @if (session('toast_success'))
        <div hidden data-toast="{{ session('toast_success') }}" data-toast-type="success"></div>
    @endif
    @if (session('toast_error'))
        <div hidden data-toast="{{ session('toast_error') }}" data-toast-type="error"></div>
    @endif
</body>
</html>
