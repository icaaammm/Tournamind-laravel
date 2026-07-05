@extends('tournament.layouts.app', ['title' => 'Team Players', 'role' => 'admin'])

@section('content')
<div class="container">
    <div class="page-header">
        <h1>
            <i class="fas fa-users"></i>
            Team Players
        </h1>
        <div class="team-info-badge">
            <i class="fas fa-shield-alt"></i>
            {{ $teamName ?: 'Not Specified' }}
            <i class="fas fa-users"></i>
            {{ $players->count() }} Player(s)
        </div>
    </div>

    @if ($players->isNotEmpty())
        <div class="table-card">
            <div class="table-header">
                <h2>
                    <i class="fas fa-clipboard-list"></i>
                    Player Information
                </h2>
                <div class="player-count">
                    <i class="fas fa-user-friends"></i> {{ $players->count() }} Player(s)
                </div>
            </div>
            <div class="table-wrapper">
                <table class="players-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Player Name</th>
                            <th>Age</th>
                            <th>IC Number</th>
                            <th>Phone Number</th>
                            <th>Team</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($players as $player)
                            <tr>
                                <td class="number-cell">{{ sprintf('%02d', $loop->iteration) }}</td>
                                <td class="player-name"><i class="fas fa-user-circle"></i> {{ $player->player_name }}</td>
                                <td><span class="age-badge"><i class="fas fa-calendar-alt"></i> {{ $player->player_age }}</span></td>
                                <td><span class="ic-badge">{{ $player->player_ic }}</span></td>
                                <td><div class="contact-info"><i class="fas fa-phone"></i> {{ $player->player_phone }}</div></td>
                                <td><span class="team-badge-cell"><i class="fas fa-shield-alt"></i> {{ $player->player_team }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-user-slash"></i>
            <h3>No Players Found</h3>
            <p>This team has not registered any players yet.</p>
        </div>
    @endif

    <div class="back-section">
        <a href="{{ route('admin.teams') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Team List
        </a>
    </div>

    <div class="info-footer">
        <i class="fas fa-shield-alt"></i>
        Player records are synchronized with the database
        <i class="fas fa-database"></i>
    </div>
</div>
@endsection