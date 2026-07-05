@extends('tournament.layouts.app', ['title' => 'Tournament Results', 'role' => 'admin'])

@section('content')
<div class="container">
    <div class="page-header">
        <h1>
            <i class="fas fa-trophy"></i>
            Result
        </h1>
        <div class="sub-header">
            <i class="fas fa-info-circle"></i>
            View historical tournament results and final standings.
        </div>
    </div>

    <div class="selection-card">
        <div class="selection-header">
            <h2>
                <i class="fas fa-calendar-alt"></i>
                Select Tournament
            </h2>
            <a href="{{ route('admin.results.save') }}" class="btn-primary">
                <i class="fas fa-save"></i> Save New Result
            </a>
        </div>
        <div class="selection-body">
            <form method="get" action="{{ route('admin.results') }}" class="selection-form">
                <div class="form-group">
                    <label for="tournament_year"><i class="fas fa-trophy"></i> Tournament:</label>
                    <select id="tournament_year" name="tournament_year">
                        <option value="">Select Tournament</option>
                        @foreach ($results as $result)
                            <option value="{{ $result->tournament_year }}" @selected($selectedName === $result->tournament_year)>{{ $result->tournament_year }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" name="submit_year" value="1" class="btn-submit">
                    <i class="fas fa-search"></i> View Results
                </button>
            </form>
        </div>
    </div>

    @if ($selected)
        <div class="results-card">
            <div class="results-header">
                <h2>
                    <i class="fas fa-trophy"></i>
                    Tournament Results
                </h2>
                <div class="tournament-badge">
                    <i class="fas fa-calendar-alt"></i> {{ $selected->tournament_year }}
                </div>
            </div>
            <div class="results-body">
                <table class="results-table">
                    <tr>
                        <td class="position-label"><i class="fas fa-crown gold"></i> Winner</td>
                        <td class="team-value"><i class="fas fa-shield-alt team-icon"></i> {{ $selected->winner }}</td>
                    </tr>
                    <tr>
                        <td class="position-label"><i class="fas fa-medal silver"></i> Runner-up</td>
                        <td class="team-value"><i class="fas fa-shield-alt team-icon"></i> {{ $selected->runner_up }}</td>
                    </tr>
                    <tr>
                        <td class="position-label"><i class="fas fa-medal bronze"></i> Third Place</td>
                        <td class="team-value"><i class="fas fa-shield-alt team-icon"></i> {{ $selected->third_place }}</td>
                    </tr>
                    <tr>
                        <td class="position-label"><i class="fas fa-medal muted-medal"></i> Fourth Place</td>
                        <td class="team-value"><i class="fas fa-shield-alt team-icon"></i> {{ $selected->fourth_place }}</td>
                    </tr>
                    <tr>
                        <td class="position-label"><i class="fas fa-users"></i> Remaining Teams</td>
                        <td class="team-value">
                            @if (count($selected->remainingTeams()) > 0)
                                <ul class="remaining-teams-list">
                                    @foreach ($selected->remainingTeams() as $team)
                                        <li><i class="fas fa-shield-alt"></i> {{ $team }}</li>
                                    @endforeach
                                </ul>
                            @else
                                <span class="muted">No remaining teams</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    @elseif ($selectedName)
        <div class="no-results">
            <i class="fas fa-calendar-times"></i>
            <h3>No Results Found</h3>
            <p>No tournament results found for "{{ $selectedName }}".</p>
        </div>
    @endif

    <div class="info-footer">
        <i class="fas fa-shield-alt"></i>
        Results are stored in the tournament database
        <i class="fas fa-database"></i>
    </div>
</div>
@endsection