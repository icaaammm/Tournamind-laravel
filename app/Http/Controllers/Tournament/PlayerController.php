<?php

namespace App\Http\Controllers\Tournament;

use App\Http\Controllers\Controller;
use App\Models\Player;
use App\Models\Team;
use Illuminate\Http\Request;

class PlayerController extends Controller
{
    public function index(Request $request)
    {
        $team = $this->currentTeam($request);

        return view('tournament.players.index', [
            'team' => $team,
            'players' => Player::query()->where('player_team', $team->team_name)->orderBy('player_name')->get(),
        ]);
    }

    public function create(Request $request)
    {
        return view('tournament.players.create', [
            'team' => $this->currentTeam($request),
        ]);
    }

    public function store(Request $request)
    {
        $team = $this->currentTeam($request);

        $data = $request->validate([
            'player_name' => ['required', 'array'],
            'player_name.*' => ['required', 'string', 'max:100'],
            'player_age' => ['required', 'array'],
            'player_age.*' => ['required', 'integer', 'min:1', 'max:100'],
            'player_ic' => ['required', 'array'],
            'player_ic.*' => ['required', 'string', 'max:20'],
            'player_phone' => ['required', 'array'],
            'player_phone.*' => ['required', 'string', 'max:20'],
        ]);

        foreach ($data['player_name'] as $index => $name) {
            Player::query()->create([
                'player_name' => $name,
                'player_age' => $data['player_age'][$index],
                'player_ic' => $data['player_ic'][$index],
                'player_phone' => $data['player_phone'][$index],
                'player_team' => $team->team_name,
            ]);
        }

        return redirect()->route('team.players.index')->with('success', 'Player(s) added successfully!');
    }

    public function edit(Request $request)
    {
        $team = $this->currentTeam($request);
        $player = Player::query()
            ->where('player_team', $team->team_name)
            ->where('player_id', $request->query('id'))
            ->firstOrFail();

        return view('tournament.players.edit', compact('team', 'player'));
    }

    public function update(Request $request)
    {
        $team = $this->currentTeam($request);
        $player = Player::query()
            ->where('player_team', $team->team_name)
            ->where('player_id', $request->query('id'))
            ->firstOrFail();

        $data = $request->validate([
            'player_name' => ['required', 'string', 'max:100'],
            'player_age' => ['required', 'integer', 'min:1', 'max:100'],
            'player_ic' => ['required', 'regex:/^[0-9]{12}$/'],
            'player_phone' => ['required', 'regex:/^[0-9]{10,11}$/'],
        ]);

        $player->update($data);

        return redirect()->route('team.players.index')->with('success', 'Player updated successfully.');
    }

    public function destroy(Request $request)
    {
        $team = $this->currentTeam($request);

        Player::query()
            ->where('player_team', $team->team_name)
            ->where('player_id', $request->query('id'))
            ->delete();

        return redirect()->route('team.players.index')->with('success', 'Player deleted successfully.');
    }

    public function adminList(Request $request)
    {
        abort_unless($request->session()->has('admin_id'), 403, 'Admin access required.');

        $teamName = urldecode((string) $request->query('team_name'));

        return view('tournament.players.admin-list', [
            'teamName' => $teamName,
            'players' => $teamName
                ? Player::query()->where('player_team', $teamName)->orderBy('player_name')->get()
                : collect(),
        ]);
    }

    private function currentTeam(Request $request): Team
    {
        abort_unless($request->session()->has('team_name'), 403, 'Team access required.');

        return Team::query()->where('team_name', $request->session()->get('team_name'))->firstOrFail();
    }
}
