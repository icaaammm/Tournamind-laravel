@extends('tournament.layouts.app', ['title' => 'Tournament Manager | Team Dashboard', 'role' => 'team'])

@section('content')
<div class="container">
    <div class="page-header">
        <div class="welcome-section">
            <div class="welcome-text">
                <h1>
                    <i class="fas fa-shield-alt"></i>
                    Selamat datang, <span class="team-name">{{ $team->team_name }}</span>
                </h1>
                <div class="subtitle">
                    <i class="fas fa-info-circle"></i>
                    Tournament Management Dashboard — Manage your team, players, and matches
                </div>
            </div>
            <div class="team-badge">
                <i class="fas fa-check-circle"></i>
                Team Portal Active
                <i class="fas fa-shield-alt" style="margin-left: 4px;"></i>
            </div>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fas fa-users"></i></div>
            <div class="stat-number">{{ $totalPlayers }}</div>
            <div class="stat-label">Registered Players</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-futbol"></i></div>
            <div class="stat-number">{{ $totalMatches }}</div>
            <div class="stat-label">Matches Played</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon gold"><i class="fas fa-trophy"></i></div>
            <div class="stat-number">{{ $totalWins }}</div>
            <div class="stat-label">Wins</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon purple"><i class="fas fa-chart-line"></i></div>
            <div class="stat-number">{{ $teamPosition }}</div>
            <div class="stat-label">Group Standing</div>
        </div>
    </div>

    <div class="quick-actions">
        <a href="{{ route('team.players.create') }}" class="quick-action-card">
            <div class="action-icon blue"><i class="fas fa-user-plus"></i></div>
            <div class="action-info">
                <h3>Add Player</h3>
                <p>Register new team members</p>
            </div>
        </a>
        <a href="{{ route('team.players.index') }}" class="quick-action-card">
            <div class="action-icon green"><i class="fas fa-users"></i></div>
            <div class="action-info">
                <h3>Player List</h3>
                <p>View all registered players</p>
            </div>
        </a>
        <a href="{{ route('team.matches') }}" class="quick-action-card">
            <div class="action-icon gold"><i class="fas fa-futbol"></i></div>
            <div class="action-info">
                <h3>Matches</h3>
                <p>View match schedule & scores</p>
            </div>
        </a>
        <a href="{{ route('team.standings') }}" class="quick-action-card">
            <div class="action-icon purple"><i class="fas fa-chart-line"></i></div>
            <div class="action-info">
                <h3>Standings</h3>
                <p>Check group standings</p>
            </div>
        </a>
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

    <div class="info-footer">
        <i class="fas fa-shield-alt"></i>
        Tournament Management System v2.0 — Secure team portal
        <i class="fas fa-database"></i>
    </div>
</div>
@endsection