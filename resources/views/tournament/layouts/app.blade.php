<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Tournament Manager' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/tournament.css') }}">
    @stack('styles')
</head>
<body class="{{ $bodyClass ?? '' }}">
    @isset($role)
        @include('tournament.layouts.nav', ['role' => $role])
    @endisset

    @if (session('success') || session('error') || $errors->any())
        <div class="flash-wrap">
            @if (session('success'))
                <div class="alert-message success"><i class="fas fa-check-circle"></i><span>{{ session('success') }}</span></div>
            @endif
            @if (session('error'))
                <div class="alert-message error"><i class="fas fa-exclamation-circle"></i><span>{{ session('error') }}</span></div>
            @endif
            @if ($errors->any())
                <div class="alert-message error">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif
        </div>
    @endif

    @yield('content')

    @stack('scripts')
</body>
</html>
