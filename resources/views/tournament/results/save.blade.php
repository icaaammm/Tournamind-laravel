@extends('tournament.layouts.app', ['title' => 'Save Tournament Results', 'role' => 'admin'])

@section('content')
<div class="container">
    <div class="page-header">
        <h1>
            <i class="fas fa-database"></i>
            Save Tournament Results
        </h1>
        <div class="subtitle">
            <i class="fas fa-info-circle"></i>
            Enter tournament name and year to save the final results to the database.
        </div>
    </div>

    @if ($archive)
        <div class="alert-message {{ $archive['saved'] ? 'success' : 'error' }}">
            <i class="fas {{ $archive['saved'] ? 'fa-check-circle' : 'fa-exclamation-triangle' }}"></i>
            <span>{{ $archive['message'] }}</span>
        </div>
    @endif

    @if (! $archive || ! $archive['saved'])
        <div class="form-card">
            <div class="form-header">
                <h2>
                    <i class="fas fa-calendar-alt"></i>
                    Enter Tournament Details
                </h2>
            </div>
            <div class="form-body">
                <form method="post" action="{{ route('admin.results.store') }}">
                    @csrf
                    <div class="form-row">
                        <div class="form-group">
                            <label for="tournament_name"><i class="fas fa-trophy"></i> Tournament Name:</label>
                            <input type="text" id="tournament_name" name="tournament_name" placeholder="e.g., Piala Rektor, SUPRO, KARISMA" required>
                        </div>
                        <div class="form-group">
                            <label for="tournament_year"><i class="fas fa-calendar"></i> Year:</label>
                            <input type="number" id="tournament_year" name="tournament_year" min="1900" max="2100" placeholder="e.g., 2024" required>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-save"></i> Save Results
                        </button>
                        <a href="{{ route('admin.playoffs') }}" class="btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Playoff Bracket
                        </a>
                    </div>
                </form>
            </div>
        </div>
    @else
        @php $result = $archive['result']; @endphp
        <div class="results-preview">
            <div class="preview-header">
                <h2>
                    <i class="fas fa-trophy"></i>
                    Tournament Results Saved
                </h2>
                <div class="tournament-badge">
                    <i class="fas fa-calendar-alt"></i> {{ $result->tournament_year }}
                </div>
            </div>
            <div class="preview-body">
                <div class="alert-message success">
                    <i class="fas fa-check-circle"></i>
                    <span>Results have been stored successfully.</span>
                </div>
                <table class="results-table">
                    <tr>
                        <td class="position-label"><i class="fas fa-crown gold"></i> Winner</td>
                        <td class="team-value"><i class="fas fa-shield-alt team-icon"></i> {{ $result->winner }}</td>
                    </tr>
                    <tr>
                        <td class="position-label"><i class="fas fa-medal silver"></i> Runner-up</td>
                        <td class="team-value"><i class="fas fa-shield-alt team-icon"></i> {{ $result->runner_up }}</td>
                    </tr>
                    <tr>
                        <td class="position-label"><i class="fas fa-medal bronze"></i> Third Place</td>
                        <td class="team-value"><i class="fas fa-shield-alt team-icon"></i> {{ $result->third_place }}</td>
                    </tr>
                    <tr>
                        <td class="position-label"><i class="fas fa-medal muted-medal"></i> Fourth Place</td>
                        <td class="team-value"><i class="fas fa-shield-alt team-icon"></i> {{ $result->fourth_place }}</td>
                    </tr>
                </table>

                <h3 class="remaining-title"><i class="fas fa-users"></i> Remaining Teams</h3>
                <div class="remaining-teams-grid">
                    @forelse ($result->remainingTeams() as $team)
                        <div class="remaining-team-item">
                            <i class="fas fa-shield-alt"></i>
                            <span class="team-name">{{ $team }}</span>
                        </div>
                    @empty
                        <div class="remaining-team-item muted">No remaining teams</div>
                    @endforelse
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.playoffs') }}" class="btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Playoff Bracket
                    </a>
                    <a href="{{ route('admin.results', ['tournament_year' => $result->tournament_year, 'submit_year' => 1]) }}" class="btn-primary">
                        <i class="fas fa-poll"></i> View All Results
                    </a>
                </div>
            </div>
        </div>
    @endif

    <div class="info-footer">
        <i class="fas fa-shield-alt"></i>
        Final results archive is synchronized with the database
        <i class="fas fa-database"></i>
    </div>
</div>
@endsection