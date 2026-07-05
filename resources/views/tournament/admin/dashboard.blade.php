@extends('tournament.layouts.app', ['title' => 'Tournament Manager | Admin Dashboard', 'role' => 'admin'])

@section('content')
<div class="container">
    <div class="page-header centered">
        <h1>
            <i class="fas fa-tachometer-alt"></i>
            ADMIN DASHBOARD
        </h1>
        <div class="sub-header">
            <i class="fas fa-info-circle"></i>
            Tournament Management System — Overview & Controls
        </div>
        <div class="admin-badge">
            <i class="fas fa-check-circle"></i>
            Administrator Access
            <i class="fas fa-shield-alt" style="margin-left: 4px;"></i>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fas fa-users"></i></div>
            <div class="stat-number">{{ $totalTeams }}</div>
            <div class="stat-label">Registered Teams</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-futbol"></i></div>
            <div class="stat-number">{{ $totalMatches }}</div>
            <div class="stat-label">Total Matches</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon gold"><i class="fas fa-trophy"></i></div>
            <div class="stat-number">{{ $totalGroups }}</div>
            <div class="stat-label">Active Groups</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon purple"><i class="fas fa-user-friends"></i></div>
            <div class="stat-number">{{ $totalPlayers }}</div>
            <div class="stat-label">Registered Players</div>
        </div>
    </div>

    <div class="gallery-section">
        <div class="gallery-header">
            <h2><i class="fas fa-images"></i> Tournament Gallery</h2>
            <div class="gallery-count"><i class="fas fa-photo-video"></i> 6 Images</div>
        </div>

        <div class="image-grid">
            @foreach ([
                ['hb1.jpg', 'Opening Ceremony', 'HB1'],
                ['hb3.jpg', 'Match Action', 'HB3'],
                ['hb2.jpg', 'Team Huddle', 'HB2'],
                ['hb4.jpg', 'Victory Moment', 'HB4'],
                ['hb55.jpg', 'Award Ceremony', 'HB55'],
                ['hb5.jpg', 'Team Photo', 'HB5'],
            ] as [$image, $name, $size])
                <div class="image-card">
                    <div class="image-wrapper">
                        <img src="{{ asset('Images/' . $image) }}" alt="{{ $name }}">
                        <div class="image-overlay">
                            <span><i class="fas fa-camera"></i> {{ $name }}</span>
                        </div>
                    </div>
                    <div class="image-footer">
                        <span class="image-name">{{ $name }}</span>
                        <span class="image-size">{{ $size }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="quick-actions">
        <a href="{{ route('admin.teams') }}" class="quick-action-btn"><i class="fas fa-users"></i> View Teams</a>
        <a href="{{ route('admin.matches') }}" class="quick-action-btn"><i class="fas fa-futbol"></i> Manage Matches</a>
        <a href="{{ route('admin.standings') }}" class="quick-action-btn"><i class="fas fa-chart-line"></i> View Standings</a>
        <a href="{{ route('admin.playoffs') }}" class="quick-action-btn"><i class="fas fa-chart-simple"></i> Play-Off Bracket</a>
    </div>

    <div class="info-footer">
        <i class="fas fa-shield-alt"></i>
        Tournament Management System v2.0 — All data is securely managed
        <i class="fas fa-database"></i>
    </div>
</div>
@endsection