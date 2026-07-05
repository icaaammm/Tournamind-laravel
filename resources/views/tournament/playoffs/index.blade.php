@extends('tournament.layouts.app', ['title' => 'Play-Off Bracket', 'role' => $role])

@section('content')
<div class="container">
    <div class="page-header">
        <h1><i class="fas fa-chart-simple"></i> Play-Off Bracket</h1>
        <div class="sub-header"><i class="fas fa-info-circle"></i> Single elimination bracket for quarter finals, semi finals, final and third place match.</div>
    </div>

    @if ($state['totalTeams'] < 5)
        <div class="alert-message warning"><i class="fas fa-exclamation-triangle"></i><span>Insufficient teams to generate playoff matches. Please ensure at least 5 teams are registered.</span></div>
    @endif

    @if ($editable)
        <form method="post" action="{{ route('admin.playoffs.save') }}">
            @csrf
    @endif

    <div class="bracket">
        <div class="round">
            <div class="round-label"><i class="fas fa-flag"></i> Quarter Finals</div>
            @foreach ($state['matchups'] as $matchup)
                @php $score = $service->scoreFor('Quarter Final', $matchup->team1, $matchup->team2); @endphp
                <div class="match">
                    <table>
                        <tr>
                            <td class="team-cell"><i class="fas fa-shield-alt"></i>
                                @if ($editable)
                                    <select name="team1[]">
                                        <option value="">Select Team</option>
                                        @foreach ($state['candidateTeams'] as $team)
                                            <option value="{{ $team }}" @selected($matchup->team1 === $team)>{{ $team }}</option>
                                        @endforeach
                                    </select>
                                @else
                                    {{ $matchup->team1 ?: 'TBD' }}
                                @endif
                            </td>
                            <td class="score-cell">
                                @if ($editable)
                                    <input type="number" name="score_team1[]" min="0" value="{{ $score->score_team1 ?? '' }}">
                                @else
                                    <span class="score-value {{ $score ? '' : 'tbd' }}">{{ $score ? $score->score_team1 : '-' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="team-cell"><i class="fas fa-shield-alt"></i>
                                @if ($editable)
                                    <select name="team2[]">
                                        <option value="">Select Team</option>
                                        @foreach ($state['candidateTeams'] as $team)
                                            <option value="{{ $team }}" @selected($matchup->team2 === $team)>{{ $team }}</option>
                                        @endforeach
                                    </select>
                                @else
                                    {{ $matchup->team2 ?: 'TBD' }}
                                @endif
                            </td>
                            <td class="score-cell">
                                @if ($editable)
                                    <input type="number" name="score_team2[]" min="0" value="{{ $score->score_team2 ?? '' }}">
                                    <input type="hidden" name="round[]" value="Quarter Final">
                                @else
                                    <span class="score-value {{ $score ? '' : 'tbd' }}">{{ $score ? $score->score_team2 : '-' }}</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            @endforeach
        </div>

        <div class="round">
            <div class="round-label"><i class="fas fa-flag"></i> Semi Finals</div>
            @forelse ($state['winners']->chunk(2) as $pair)
                @php $team1 = $pair->get(0, ''); $team2 = $pair->get(1, ''); $score = $service->scoreFor('Semi Final', $team1, $team2); @endphp
                <div class="match">
                    <table>
                        <tr>
                            <td class="team-cell"><i class="fas fa-trophy"></i> {{ $team1 ?: 'TBD' }}</td>
                            <td class="score-cell">
                                @if ($editable)
                                    <input type="hidden" name="team1[]" value="{{ $team1 }}">
                                    <input type="number" name="score_team1[]" min="0" value="{{ $score->score_team1 ?? '' }}">
                                @else
                                    <span class="score-value {{ $score ? '' : 'tbd' }}">{{ $score ? $score->score_team1 : '-' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="team-cell"><i class="fas fa-trophy"></i> {{ $team2 ?: 'TBD' }}</td>
                            <td class="score-cell">
                                @if ($editable)
                                    <input type="hidden" name="team2[]" value="{{ $team2 }}">
                                    <input type="number" name="score_team2[]" min="0" value="{{ $score->score_team2 ?? '' }}">
                                    <input type="hidden" name="round[]" value="Semi Final">
                                @else
                                    <span class="score-value {{ $score ? '' : 'tbd' }}">{{ $score ? $score->score_team2 : '-' }}</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            @empty
                <div class="match muted">Quarter final winners will appear here.</div>
            @endforelse
        </div>

        <div class="round">
            <div class="round-label"><i class="fas fa-trophy"></i> Final</div>
            @forelse ($state['finalists']->chunk(2) as $pair)
                @php $team1 = $pair->get(0, ''); $team2 = $pair->get(1, ''); $score = $service->scoreFor('Final', $team1, $team2); @endphp
                <div class="match winner-box">
                    <table>
                        <tr>
                            <td class="team-cell"><i class="fas fa-crown"></i> {{ $team1 ?: 'TBD' }}</td>
                            <td class="score-cell">
                                @if ($editable)
                                    <input type="hidden" name="team1[]" value="{{ $team1 }}">
                                    <input type="number" name="score_team1[]" min="0" value="{{ $score->score_team1 ?? '' }}">
                                @else
                                    <span class="score-value {{ $score ? '' : 'tbd' }}">{{ $score ? $score->score_team1 : '-' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="team-cell"><i class="fas fa-crown"></i> {{ $team2 ?: 'TBD' }}</td>
                            <td class="score-cell">
                                @if ($editable)
                                    <input type="hidden" name="team2[]" value="{{ $team2 }}">
                                    <input type="number" name="score_team2[]" min="0" value="{{ $score->score_team2 ?? '' }}">
                                    <input type="hidden" name="round[]" value="Final">
                                @else
                                    <span class="score-value {{ $score ? '' : 'tbd' }}">{{ $score ? $score->score_team2 : '-' }}</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            @empty
                <div class="match muted">Semi final winners will appear here.</div>
            @endforelse
        </div>
    </div>

    <div class="bracket third-place-bracket">
        <div class="round third-place-round">
            <div class="round-label third-place-label"><i class="fas fa-medal"></i> Third Place Match</div>
            @forelse ($state['thirdPlaceContenders']->chunk(2) as $pair)
                @php $team1 = $pair->get(0, ''); $team2 = $pair->get(1, ''); $score = $service->scoreFor('Third Place', $team1, $team2); @endphp
                <div class="match">
                    <table>
                        <tr>
                            <td class="team-cell"><i class="fas fa-medal"></i> {{ $team1 ?: 'TBD' }}</td>
                            <td class="score-cell">
                                @if ($editable)
                                    <input type="hidden" name="team1[]" value="{{ $team1 }}">
                                    <input type="number" name="score_team1[]" min="0" value="{{ $score->score_team1 ?? '' }}">
                                @else
                                    <span class="score-value {{ $score ? '' : 'tbd' }}">{{ $score ? $score->score_team1 : '-' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="team-cell"><i class="fas fa-medal"></i> {{ $team2 ?: 'TBD' }}</td>
                            <td class="score-cell">
                                @if ($editable)
                                    <input type="hidden" name="team2[]" value="{{ $team2 }}">
                                    <input type="number" name="score_team2[]" min="0" value="{{ $score->score_team2 ?? '' }}">
                                    <input type="hidden" name="round[]" value="Third Place">
                                @else
                                    <span class="score-value {{ $score ? '' : 'tbd' }}">{{ $score ? $score->score_team2 : '-' }}</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            @empty
                <div class="match muted">Semi final losers will appear here.</div>
            @endforelse
        </div>
    </div>

    @if ($editable)
        <div class="action-section">
            <button type="submit" name="confirm" value="1" class="btn-primary"><i class="fas fa-check-circle"></i> Confirm Matchups</button>
            <button type="submit" name="submit" value="1" class="btn-success"><i class="fas fa-save"></i> Submit Scores</button>
            <button type="submit" name="refresh" value="1" class="btn-secondary" onclick="return confirm('Refresh playoff bracket?')"><i class="fas fa-sync"></i> Refresh</button>
            <a href="{{ route('admin.results.save') }}" class="btn-update-results"><i class="fas fa-database"></i> Update Results</a>
        </div>
        </form>
    @endif

    <div class="info-footer">
        <i class="fas fa-shield-alt"></i>
        Playoff bracket automatically follows saved match scores
        <i class="fas fa-chart-line"></i>
    </div>
</div>
@endsection