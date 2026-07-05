<?php

namespace App\Http\Controllers\Tournament;

use App\Http\Controllers\Controller;
use App\Models\TournamentResult;
use App\Services\TournamentService;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    public function index(Request $request)
    {
        $this->requireAdmin($request);

        $selected = $request->input('tournament_year');

        return view('tournament.results.index', [
            'results' => TournamentResult::query()
                ->whereNotNull('tournament_year')
                ->orderByDesc('tournament_year')
                ->get(),
            'selected' => $selected ? TournamentResult::query()->where('tournament_year', $selected)->first() : null,
            'selectedName' => $selected,
        ]);
    }

    public function saveForm(Request $request)
    {
        $this->requireAdmin($request);

        return view('tournament.results.save', [
            'archive' => null,
        ]);
    }

    public function save(Request $request, TournamentService $service)
    {
        $this->requireAdmin($request);

        $data = $request->validate([
            'tournament_name' => ['required', 'string', 'max:80'],
            'tournament_year' => ['required', 'integer', 'min:1900', 'max:2100'],
        ]);

        $archive = $service->archiveResults($data['tournament_name'], (string) $data['tournament_year']);

        return view('tournament.results.save', compact('archive'));
    }

    public function addDate(Request $request)
    {
        $this->requireAdmin($request);

        $data = $request->validate([
            'tournament_date' => ['required', 'date'],
        ]);

        TournamentResult::query()->create([
            'tournament_date' => $data['tournament_date'],
        ]);

        return redirect()->route('admin.results')->with('success', 'Tournament date added successfully.');
    }

    private function requireAdmin(Request $request): void
    {
        abort_unless($request->session()->has('admin_id') || $request->session()->has('staId'), 403, 'Admin access required.');
    }
}
