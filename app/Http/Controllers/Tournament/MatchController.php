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

        if ($request->has('update_match')) {
            $matchId = $request->input('update_match', $request->input('match_id'));
            $score = $request->input("match_scores.{$matchId}", [
                'team1_score' => $request->input('team1_score', 0),
                'team2_score' => $request->input('team2_score', 0),
            ]);
            $updated = $service->updateGroupScores([$matchId => $score]);

            return redirect()->route('admin.matches')->with('success', "{$updated} match(es) updated successfully!");
        }

        $scores = $request->input('match_scores', []);
        $updated = $service->updateGroupScores($scores);

        return redirect()->route('admin.matches')->with('success', "{$updated} match(es) updated successfully!");
    }

    private function requireAdmin(Request $request): void
    {
        abort_unless($request->session()->has('admin_id') || $request->session()->has('staId'), 403, 'Admin access required.');
    }
}
