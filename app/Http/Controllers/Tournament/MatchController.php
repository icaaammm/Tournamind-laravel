<?php

namespace App\Http\Controllers\Tournament;

use App\Http\Controllers\Controller;
use App\Services\TournamentService;
use Illuminate\Http\Request;

class MatchController extends Controller
{
    public function index(Request $request, TournamentService $service)
    {
        $this->requireAdmin($request);

        return view('tournament.matches.index', [
            'role' => 'admin',
            'matches' => $service->orderedGroupMatches(),
            'editable' => true,
        ]);
    }

    public function update(Request $request, TournamentService $service)
    {
        $this->requireAdmin($request);

        $scores = $request->input('match_scores', []);
        $updated = $service->updateGroupScores($scores);
        $service->recalculateStandings();

        return redirect()->route('admin.matches')->with('success', "{$updated} match(es) updated successfully!");
    }

    private function requireAdmin(Request $request): void
    {
        abort_unless($request->session()->has('admin_id'), 403, 'Admin access required.');
    }
}
