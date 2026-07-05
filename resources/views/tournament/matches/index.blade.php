@extends('tournament.layouts.app', ['title' => 'Matches', 'role' => $role])

@section('content')
@php
    $totalMatches = $matches->count();
    $totalGroups = $matches->pluck('group_name')->filter()->unique()->count();
@endphp
<div class="container">
    <div class="page-header">
        <h1>
            <i class="fas fa-futbol"></i>
            Matches
        </h1>
        <div class="sub-header">
            <i class="fas fa-info-circle"></i>
            Tournament match schedule and group stage scores.
        </div>
    </div>

    <div class="stats-bar">
        <div class="stats-item">
            <i class="fas fa-futbol"></i>
            <span>Total Matches: <strong>{{ $totalMatches }}</strong></span>
        </div>
        <div class="stats-item">
            <i class="fas fa-layer-group"></i>
            <span>Groups: <strong>{{ $totalGroups }}</strong></span>
        </div>
        <div class="stats-item">
            <i class="fas fa-check-circle"></i>
            <span>{{ $editable ? 'Scores editable by admin' : 'Read-only match schedule' }}</span>
        </div>
    </div>

    @if ($totalMatches > 0)
        <div class="table-card">
            @if ($editable)
                <form method="post" action="{{ route('admin.matches.update') }}">
                    @csrf
            @endif
            <div class="table-header">
                <h2>
                    <i class="fas fa-clipboard-list"></i>
                    Match Schedule & Scores
                </h2>
                <div class="match-count">
                    <i class="fas fa-calendar-check"></i> {{ $totalMatches }} Match(es)
                </div>
            </div>
            <div class="table-wrapper">
                <table class="matches-table">
                    <thead>
                        <tr>
                            <th>Group</th>
                            <th>Team 1</th>
                            <th>Position</th>
                            <th>Score</th>
                            <th>VS</th>
                            <th>Score</th>
                            <th>Position</th>
                            <th>Team 2</th>
                            @if ($editable)
                                <th>Action</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($matches as $match)
                            @php $hasScore = $match->score_team1 !== null || $match->score_team2 !== null; @endphp
                            <tr>
                                <td><span class="group-badge"><i class="fas fa-layer-group"></i> {{ $match->group_name }}</span></td>
                                <td><div class="team-name-cell"><i class="fas fa-shield-alt"></i> {{ $match->team1 }}</div></td>
                                <td><span class="position-badge">{{ $match->position_team1 }}</span></td>
                                <td>
                                    @if ($editable)
                                        <input type="number" class="score-input" name="match_scores[{{ $match->match_id }}][team1_score]" value="{{ $match->score_team1 ?? 0 }}" min="0" step="1">
                                    @else
                                        <div class="score-display"><span class="score-box {{ $hasScore ? '' : 'empty-score' }}">{{ $hasScore ? $match->score_team1 : '-' }}</span></div>
                                    @endif
                                </td>
                                <td class="vs-text">VS</td>
                                <td>
                                    @if ($editable)
                                        <input type="number" class="score-input" name="match_scores[{{ $match->match_id }}][team2_score]" value="{{ $match->score_team2 ?? 0 }}" min="0" step="1">
                                    @else
                                        <div class="score-display"><span class="score-box {{ $hasScore ? '' : 'empty-score' }}">{{ $hasScore ? $match->score_team2 : '-' }}</span></div>
                                    @endif
                                </td>
                                <td><span class="position-badge">{{ $match->position_team2 }}</span></td>
                                <td><div class="team-name-cell"><i class="fas fa-shield-alt"></i> {{ $match->team2 }}</div></td>
                                @if ($editable)
                                    <td>
                                        <div class="action-buttons">
                                            <button type="submit" name="update_match" value="{{ $match->match_id }}" class="btn-update">
                                                <i class="fas fa-save"></i> Update
                                            </button>
                                            <a href="{{ route('admin.standings') }}" class="btn-edit">
                                                <i class="fas fa-chart-line"></i> Edit
                                            </a>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($editable)
                <div class="form-actions">
                    <button type="submit" name="update_all_scores" value="1" class="btn-update-standings">
                        <i class="fas fa-sync-alt"></i> Update All & Refresh Standings
                    </button>
                </div>
                </form>
            @endif
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-calendar-times"></i>
            <h3>No Matches Found</h3>
            <p>Assign teams to groups first to generate matches.</p>
        </div>
    @endif

    <div class="info-footer">
        <i class="fas fa-shield-alt"></i>
        Match records are synchronized with the database
        <i class="fas fa-database"></i>
    </div>
</div>
@endsection