<?php

namespace App\Http\Controllers\Tournament;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Services\TournamentService;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function index(Request $request, TournamentService $service)
    {
        $this->requireAdmin($request);

        return view('tournament.groups.show', [
            'role' => 'admin',
            'groups' => $service->groupedTeams(),
            'validation' => $service->minimumTeamValidation(),
            'groupsExist' => $service->groupsExist(),
            'teams' => Team::query()->orderBy('team_name')->get(),
        ]);
    }

    public function generate(Request $request, TournamentService $service)
    {
        $this->requireAdmin($request);

        $validation = $service->minimumTeamValidation();
        if (! $validation['valid']) {
            return redirect()->route('admin.groups')->with('error', strip_tags($validation['message']));
        }

        if ($service->groupsExist()) {
            return redirect()->route('admin.groups')->with('error', 'Groups already exist. Reset groups before regenerating.');
        }

        $service->generateShuffledGroups();

        return redirect()->route('admin.groups')->with('success', 'Groups generated successfully.');
    }

    public function seeded(Request $request, TournamentService $service)
    {
        $this->requireAdmin($request);

        $data = $request->validate([
            'champion' => ['nullable', 'exists:teams,team_name'],
            'second' => ['nullable', 'exists:teams,team_name'],
            'third' => ['nullable', 'exists:teams,team_name'],
            'fourth' => ['nullable', 'exists:teams,team_name'],
        ]);

        $service->generateSeededGroups($data);

        return redirect()->route('admin.groups')->with('success', 'Seeded groups generated successfully.');
    }

    public function clear(Request $request, TournamentService $service)
    {
        $this->requireAdmin($request);

        $service->clearGroups();

        return redirect()->route('admin.groups')->with('success', 'Groups cleared successfully.');
    }

    private function requireAdmin(Request $request): void
    {
        abort_unless($request->session()->has('admin_id'), 403, 'Admin access required.');
    }
}
