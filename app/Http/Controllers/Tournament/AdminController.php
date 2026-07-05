<?php

namespace App\Http\Controllers\Tournament;

use App\Http\Controllers\Controller;
use App\Models\MatchGame;
use App\Models\Player;
use App\Models\Team;
use App\Models\TeamGroup;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $this->requireAdmin($request);

        return view('tournament.admin.dashboard', [
            'totalTeams' => Team::query()->count(),
            'totalMatches' => MatchGame::query()->count(),
            'totalGroups' => TeamGroup::query()->distinct('group_name')->count('group_name'),
            'totalPlayers' => Player::query()->count(),
        ]);
    }

    public function teams(Request $request)
    {
        $this->requireAdmin($request);

        return view('tournament.admin.teams', [
            'teams' => Team::query()->withCount('players')->orderBy('team_name')->get(),
            'deleteMode' => false,
        ]);
    }

    public function deleteTeams(Request $request)
    {
        $this->requireAdmin($request);

        return view('tournament.admin.teams', [
            'teams' => Team::query()->withCount('players')->orderBy('team_name')->get(),
            'deleteMode' => true,
        ]);
    }

    public function destroyTeam(Request $request)
    {
        $this->requireAdmin($request);

        $data = $request->validate([
            'team_name' => ['required', 'exists:teams,team_name'],
        ]);

        $teamName = $data['team_name'];

        Team::query()->where('team_name', $teamName)->delete();

        return redirect()->route('admin.teams.delete')->with('success', "Team '{$teamName}' has been deleted.");
    }

    private function requireAdmin(Request $request): void
    {
        abort_unless($request->session()->has('admin_id') || $request->session()->has('staId'), 403, 'Admin access required.');
    }
}
