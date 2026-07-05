@extends('tournament.layouts.app', ['title' => $deleteMode ? 'Delete Team' : 'Registered Teams', 'role' => 'admin'])

@section('content')
<div class="container">
    <div class="page-header">
        <h1>
            <i class="fas {{ $deleteMode ? 'fa-trash-alt' : 'fa-trophy' }}"></i>
            {{ $deleteMode ? 'Delete Team' : 'Registered Teams' }}
        </h1>
        <div class="sub-header">
            <i class="fas {{ $deleteMode ? 'fa-exclamation-triangle' : 'fa-info-circle' }}"></i>
            {{ $deleteMode ? 'Select a team to permanently remove from tournament records.' : 'Complete list of teams currently registered for this tournament.' }}
        </div>
    </div>

    <div class="stats-bar">
        <div class="stats-item">
            <i class="fas fa-building"></i>
            <span>Total Teams: <strong>{{ $teams->count() }}</strong></span>
        </div>
        <div class="stats-item">
            <i class="fas fa-calendar-alt"></i>
            <span>Updated: <strong>{{ now()->format('d M Y') }}</strong></span>
        </div>
        <div class="stats-item">
            <i class="fas {{ $deleteMode ? 'fa-shield-alt' : 'fa-check-circle' }}"></i>
            <span>{{ $deleteMode ? 'Delete mode enabled' : 'Active registrations' }}</span>
        </div>
    </div>

    <div class="table-card">
        <div class="table-header">
            <h2>
                <i class="fas fa-clipboard-list"></i>
                {{ $deleteMode ? 'Team Removal List' : 'Teams Directory' }}
            </h2>
            <div class="{{ $deleteMode ? 'warning-badge' : 'team-count' }}">
                <i class="fas {{ $deleteMode ? 'fa-exclamation-circle' : 'fa-users' }}"></i>
                {{ $deleteMode ? 'Delete Mode' : $teams->count() . ' Team(s)' }}
            </div>
        </div>

        @if ($teams->isNotEmpty())
            <div class="table-wrapper">
                <table class="teams-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Team Name</th>
                            <th>Manager / Coach</th>
                            @unless ($deleteMode)
                                <th>Phone</th>
                                <th>Address</th>
                                <th>Players</th>
                            @endunless
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($teams as $team)
                            <tr>
                                <td class="number-cell">{{ sprintf('%02d', $loop->iteration) }}</td>
                                <td class="team-name"><i class="fas fa-shield-alt"></i> {{ $team->team_name }}</td>
                                <td><span class="manager-badge"><i class="fas fa-user-tie"></i> {{ $team->manager_name }}</span></td>
                                @unless ($deleteMode)
                                    <td><div class="contact-info"><i class="fas fa-phone"></i> {{ $team->manager_phone }}</div></td>
                                    <td class="address-cell"><i class="fas fa-map-pin"></i> {{ $team->address }}</td>
                                    <td><span class="team-badge-cell"><i class="fas fa-users"></i> {{ $team->players_count }}</span></td>
                                @endunless
                                <td class="action-cell">
                                    @if ($deleteMode)
                                        <form method="post" action="{{ route('admin.teams.destroy') }}" onsubmit="return confirm('Are you sure you want to delete this team?')">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="team_name" value="{{ $team->team_name }}">
                                            <button class="btn-delete-team" type="submit">
                                                <i class="fas fa-trash-alt"></i> Delete
                                            </button>
                                        </form>
                                    @else
                                        <a class="btn-view-players" href="{{ route('admin.players.list', ['team_name' => $team->team_name]) }}">
                                            <i class="fas fa-users"></i> View Players
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h3>No Teams Registered</h3>
                <p>Team registrations will appear here once they sign up.</p>
            </div>
        @endif
    </div>

    <div class="info-footer">
        <i class="fas fa-shield-alt"></i>
        Tournament records are synchronized with the database
        <i class="fas fa-database"></i>
    </div>
</div>
@endsection