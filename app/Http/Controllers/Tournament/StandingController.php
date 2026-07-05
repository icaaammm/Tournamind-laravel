<?php

namespace App\Http\Controllers\Tournament;

use App\Http\Controllers\Controller;
use App\Services\TournamentService;
use Illuminate\Http\Request;

class StandingController extends Controller
{
    public function index(Request $request, TournamentService $service)
    {
        $this->requireAdmin($request);

        return view('tournament.standings.index', [
            'role' => 'admin',
            'standings' => $service->recalculateStandings(),
        ]);
    }

    private function requireAdmin(Request $request): void
    {
        abort_unless($request->session()->has('admin_id') || $request->session()->has('staId'), 403, 'Admin access required.');
    }
}
