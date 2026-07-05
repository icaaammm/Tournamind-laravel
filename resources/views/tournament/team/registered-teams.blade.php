@extends('tournament.layouts.app', ['title' => 'Registered Teams', 'role' => 'team'])

@section('content')
<div class="container">
    <div class="page-header">
        <h1>
            <i class="fas fa-trophy"></i>
            Registered Teams
        </h1>
        <div class="sub-header">
            <i class="fas fa-info-circle"></i>
            Browse every team that has joined the tournament.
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
            <i class="fas fa-check-circle"></i>
            <span>Registration directory</span>
        </div>
    </div>

    @if ($teams->isNotEmpty())
        <div class="table-card">
            <div class="table-header">
                <h2>
                    <i class="fas fa-clipboard-list"></i>
                    Teams Directory
                </h2>
                <div class="team-count">
                    <i class="fas fa-users"></i> {{ $teams->count() }} Team(s)
                </div>
            </div>
            <div class="table-wrapper">
                <table class="teams-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Team Name</th>
                            <th>Manager / Coach</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($teams as $team)
                            <tr>
                                <td class="number-cell">{{ sprintf('%02d', $loop->iteration) }}</td>
                                <td class="team-name"><i class="fas fa-shield-alt"></i> {{ $team->team_name }}</td>
                                <td><span class="manager-badge"><i class="fas fa-user-tie"></i> {{ $team->manager_name }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <h3>No Teams Registered</h3>
            <p>Team registrations will appear here once available.</p>
        </div>
    @endif

    <div class="info-footer">
        <i class="fas fa-shield-alt"></i>
        Tournament records are synchronized with the database
        <i class="fas fa-database"></i>
    </div>
</div>
@endsection