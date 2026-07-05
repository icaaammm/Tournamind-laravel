@extends('tournament.layouts.app', ['title' => 'Group Standings', 'role' => $role])

@section('content')
<div class="container">
    <div class="page-header">
        <h1>
            <i class="fas fa-ranking-star"></i>
            Group Standings
        </h1>
        <div class="sub-info">
            <i class="fas fa-chart-simple"></i> Official tournament standings - updated after each match. Sorted by points, goal difference, goals for and fewer goals against.
        </div>
    </div>

    @php $hasAny = false; @endphp
    @foreach (['A', 'B', 'C', 'D'] as $group)
        @php $rows = collect($standings[$group] ?? []); @endphp
        @if ($rows->isNotEmpty())
            @php $hasAny = true; @endphp
            <div class="group-card standings-card">
                <div class="group-header">
                    <div class="group-title">
                        <i class="fas fa-flag"></i>
                        Group {{ $group }}
                    </div>
                    <div class="stats-badge">
                        <i class="fas fa-chart-simple"></i> {{ $rows->count() }} teams
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="standings-table">
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>Team</th>
                                <th>W</th>
                                <th>D</th>
                                <th>L</th>
                                <th>GF</th>
                                <th>GA</th>
                                <th>GD</th>
                                <th>Pts</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $teamKey => $row)
                                @php
                                    $isArray = is_array($row);
                                    $teamName = $isArray ? $teamKey : $row->team_name;
                                    $wins = $isArray ? $row['wins'] : $row->wins;
                                    $draws = $isArray ? $row['draws'] : $row->draws;
                                    $loses = $isArray ? $row['loses'] : $row->loses;
                                    $gf = $isArray ? $row['goals_for'] : $row->goals_for;
                                    $ga = $isArray ? $row['goals_against'] : $row->goals_against;
                                    $gd = $isArray ? $row['goal_difference'] : $row->goal_difference;
                                    $points = $isArray ? $row['points'] : $row->points;
                                @endphp
                                <tr>
                                    <td class="rank-cell">{{ $loop->iteration }}</td>
                                    <td class="team-cell"><i class="fas fa-shield-alt"></i> {{ $teamName }}</td>
                                    <td class="stat-number">{{ $wins }}</td>
                                    <td class="stat-number">{{ $draws }}</td>
                                    <td class="stat-number">{{ $loses }}</td>
                                    <td class="stat-number">{{ $gf }}</td>
                                    <td class="stat-number">{{ $ga }}</td>
                                    <td class="stat-number {{ $gd >= 0 ? 'positive' : 'negative' }}">{{ $gd >= 0 ? '+' : '' }}{{ $gd }}</td>
                                    <td><span class="points-badge {{ $points >= 6 ? 'high' : '' }}">{{ $points }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    @endforeach

    @unless ($hasAny)
        <div class="alert-message info">
            <i class="fas fa-info-circle"></i>
            <span>No teams have been assigned to groups yet. Please register teams and assign them to groups.</span>
        </div>
    @endunless

    <div class="tie-breaker-note">
        <i class="fas fa-check-circle"></i> Tie-breakers: Points -> Goal Diff -> Goals For -> Fewer goals against
    </div>

    <div class="footer-note">
        <i class="fas fa-database"></i> Standings automatically synchronized | Last updated: {{ now()->format('d M Y, h:i A') }}
    </div>
</div>
@endsection