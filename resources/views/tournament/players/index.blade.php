@extends('tournament.layouts.app', ['title' => 'Player List', 'role' => 'team'])

@section('content')
<div class="container">
    <div class="page-header">
        <div class="header-content">
            <div class="header-left">
                <h1>
                    <i class="fas fa-users"></i>
                    Player List
                </h1>
            </div>
            <div class="header-right">
                <a href="{{ route('team.profile.edit') }}" class="btn-update-team">
                    <i class="fas fa-edit"></i> Update Team
                </a>
                <a href="{{ route('team.players.create') }}" class="btn-add-player">
                    <i class="fas fa-plus-circle"></i> Add Player
                </a>
            </div>
        </div>
        <div class="team-badge">
            <i class="fas fa-shield-alt"></i>
            {{ $team->team_name }}
            <i class="fas fa-user-tie"></i>
            {{ $team->manager_name }}
        </div>
    </div>

    <div class="stats-summary">
        <div class="stat-card">
            <i class="fas fa-user-friends"></i>
            <div class="stat-number">{{ $players->count() }}</div>
            <div class="stat-label">Registered Players</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-calendar-alt"></i>
            <div class="stat-number">{{ now()->format('Y') }}</div>
            <div class="stat-label">Tournament Year</div>
        </div>
    </div>

    @if ($players->isNotEmpty())
        <div class="table-card">
            <div class="table-header">
                <h2>
                    <i class="fas fa-clipboard-list"></i>
                    Team Roster
                </h2>
                <div class="player-count">
                    <i class="fas fa-users"></i> {{ $players->count() }} player(s)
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
                            <th>Action</th>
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
                                <td><span class="team-badge-cell"><i class="fas fa-users"></i> {{ $player->player_team }}</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <a class="btn-edit" href="{{ route('team.players.edit', ['id' => $player->player_id]) }}">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form method="post" action="{{ route('team.players.destroy', ['id' => $player->player_id]) }}" onsubmit="return confirm('Are you sure you want to delete this player?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn-delete" type="submit">
                                                <i class="fas fa-trash-alt"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-user-slash"></i>
            <h3>No Players Registered</h3>
            <p>Add your first player to complete the team roster.</p>
            <a href="{{ route('team.players.create') }}" class="btn-add-player">
                <i class="fas fa-plus-circle"></i> Add Your First Player
            </a>
        </div>
    @endif

    <div class="info-footer">
        <i class="fas fa-shield-alt"></i>
        Player records are synchronized with the database
        <i class="fas fa-database"></i>
    </div>
</div>
@endsection