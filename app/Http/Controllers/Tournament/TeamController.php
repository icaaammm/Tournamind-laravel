<?php

namespace App\Http\Controllers\Tournament;

use App\Http\Controllers\Controller;
use App\Models\GroupStanding;
use App\Models\MatchGame;
use App\Models\Player;
use App\Models\Team;
use App\Models\TeamGroup;
use App\Services\TournamentService;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function dashboard(Request $request)
    {
        $team = $this->currentTeam($request);
        $teamName = $team->team_name;

        return view('tournament.team.dashboard', [
            'team' => $team,
            'totalPlayers' => Player::query()->where('player_team', $teamName)->count(),
            'totalMatches' => MatchGame::query()->where('team1', $teamName)->orWhere('team2', $teamName)->count(),
            'totalWins' => MatchGame::query()
                ->where(function ($query) use ($teamName) {
                    $query->where('team1', $teamName)->whereColumn('score_team1', '>', 'score_team2');
                })
                ->orWhere(function ($query) use ($teamName) {
                    $query->where('team2', $teamName)->whereColumn('score_team2', '>', 'score_team1');
                })
                ->count(),
            'teamPosition' => optional(TeamGroup::query()->where('team_name', $teamName)->first())->position ?? 'N/A',
        ]);
    }

    public function edit(Request $request)
    {
        return view('tournament.team.edit', [
            'team' => $this->currentTeam($request),
        ]);
    }

    public function update(Request $request)
    {
        $team = $this->currentTeam($request);

        $data = $request->validate([
            'manager_name' => ['required', 'string', 'max:100'],
            'manager_phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string'],
        ]);

        $team->update($data);

        return redirect()->route('team.players.index')->with('success', 'Team information updated successfully.');
    }

    public function registeredTeams(Request $request)
    {
        $this->currentTeam($request);

        return view('tournament.team.registered-teams', [
            'teams' => Team::query()->orderBy('team_name')->get(),
        ]);
    }

    public function groups(Request $request, TournamentService $service)
    {
        $this->currentTeam($request);

        return view('tournament.groups.show', [
            'role' => 'team',
            'groups' => $service->groupedTeams(),
            'validation' => null,
            'groupsExist' => $service->groupsExist(),
            'teams' => Team::query()->orderBy('team_name')->get(),
        ]);
    }

    public function matches(Request $request, TournamentService $service)
    {
        $this->currentTeam($request);

        return view('tournament.matches.index', [
            'role' => 'team',
            'matches' => $service->orderedGroupMatches(),
            'editable' => false,
        ]);
    }

    public function standings(Request $request, TournamentService $service)
    {
        $this->currentTeam($request);

        return view('tournament.standings.index', [
            'role' => 'team',
            'standings' => $service->standingsFromDatabase() ?: $service->recalculateStandings(),
        ]);
    }

    public function playoff(Request $request, TournamentService $service)
    {
        $this->currentTeam($request);

        return view('tournament.playoffs.index', [
            'role' => 'team',
            'editable' => false,
            'state' => $service->playoffState(),
            'service' => $service,
        ]);
    }

    private function currentTeam(Request $request): Team
    {
        abort_unless($request->session()->has('team_name'), 403, 'Team access required.');

        return Team::query()->where('team_name', $request->session()->get('team_name'))->firstOrFail();
    }
}
