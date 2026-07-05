@extends('tournament.layouts.app', ['title' => 'TournaMind | Tournament Management System', 'bodyClass' => 'landing-page'])

@section('content')
<div class="pattern-dots"></div>
<div class="login-container">
    <div class="glass-card main-card">
        <div class="logo-section">
            <div class="logo-item">
                <img src="{{ asset('Images/jasinlogo.png') }}" alt="UiTM Logo">
                <span class="logo-label">Universiti Teknologi MARA</span>
            </div>
            <div class="logo-divider"></div>
            <div class="logo-item">
                <img src="{{ asset('Images/unitsukanlogo.png') }}" alt="Unit Sukan Logo">
                <span class="logo-label">Unit Sukan Kampus Jasin</span>
            </div>
        </div>

        <div class="decorative-line"></div>

        <div class="header">
            <span class="badge"><i class="fas fa-trophy"></i> Volleyball Tournament Management System</span>
            <h1>
                Welcome to
                <span class="highlight">TOURNAMIND</span>
            </h1>
            <p class="subtitle">
                <i class="fas fa-futbol"></i>
                Manage team registration, group stages, playoff brackets, and final results in one place.
            </p>
        </div>

        <a href="{{ route('portal') }}" class="btn-continue">
            Continue
            <i class="fas fa-arrow-right"></i>
        </a>

        <div class="footer-info">
            <span class="info-item"><i class="fas fa-shield-alt"></i> Secure Portal</span>
            <span class="info-item"><span class="dot"></span><i class="fas fa-clock"></i> 24/7 Access</span>
            <span class="info-item"><span class="dot"></span><i class="fas fa-users"></i> Team Management</span>
        </div>
    </div>
</div>
@endsection