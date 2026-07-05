<?php

namespace App\Http\Controllers\Tournament;

use App\Http\Controllers\Controller;
use App\Services\TournamentService;
use Illuminate\Http\Request;

class PlayoffController extends Controller
{
    public function index(Request $request, TournamentService $service)
    {
        $this->requireAdmin($request);

        return view('tournament.playoffs.index', [
            'role' => 'admin',
            'editable' => true,
            'state' => $service->playoffState(),
            'service' => $service,
        ]);
    }

    public function save(Request $request, TournamentService $service)
    {
        $this->requireAdmin($request);

        if ($request->has('refresh')) {
            $service->resetPlayoffs();

            return redirect()->route('admin.playoffs')->with('success', 'Playoff bracket refreshed.');
        }

        if ($request->has('confirm')) {
            $service->confirmQuarterFinals(
                $request->input('team1', []),
                $request->input('team2', [])
            );

            return redirect()->route('admin.playoffs')->with('success', 'Quarter final matchups confirmed.');
        }

        $service->savePlayoffScores(
            $request->input('round', []),
            $request->input('team1', []),
            $request->input('team2', []),
            $request->input('score_team1', []),
            $request->input('score_team2', [])
        );

        return redirect()->route('admin.playoffs')->with('success', 'Playoff scores saved.');
    }

    private function requireAdmin(Request $request): void
    {
        abort_unless($request->session()->has('admin_id') || $request->session()->has('staId'), 403, 'Admin access required.');
    }
}
