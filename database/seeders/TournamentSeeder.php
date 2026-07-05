<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\MatchGame;
use App\Models\Player;
use App\Models\PlayoffMatchup;
use App\Models\SingleEliminationMatch;
use App\Models\Team;
use App\Models\TeamGroup;
use App\Models\TournamentResult;
use App\Services\TournamentService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TournamentSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $this->seedAdmins();
            $this->seedTeamsAndPlayers();
            $this->seedGroups();
            $this->seedGroupMatches();

            app(TournamentService::class)->recalculateStandings();

            $this->seedPlayoffs();
            $this->seedTournamentResult();
        });
    }

    private function seedAdmins(): void
    {
        Admin::query()->updateOrCreate(
            ['Admin_id' => 'admin'],
            ['password' => 'admin123']
        );
    }

    private function seedTeamsAndPlayers(): void
    {
        $teams = [
            ['Jasin FC', 'Aiman Rahman', '0123456701', 'UiTM Jasin, Melaka'],
            ['Alpha United', 'Hakim Zain', '0123456702', 'Ayer Keroh, Melaka'],
            ['Beta Strikers', 'Danish Amir', '0123456703', 'Merlimau, Melaka'],
            ['Cyber Warriors', 'Farid Naim', '0123456704', 'Durian Tunggal, Melaka'],
            ['Delta Rangers', 'Rizal Hafiz', '0123456705', 'Bemban, Melaka'],
            ['Echo City', 'Syafiq Iman', '0123456706', 'Jasin Bestari, Melaka'],
            ['Falcon FC', 'Amirul Faiz', '0123456707', 'Masjid Tanah, Melaka'],
            ['Gamma Titans', 'Irfan Syah', '0123456708', 'Alor Gajah, Melaka'],
            ['Harimau Selatan', 'Luqman Hakim', '0123456709', 'Bukit Katil, Melaka'],
            ['Indera Muda', 'Nazmi Haziq', '0123456710', 'Tangkak, Johor'],
            ['Jebat Warriors', 'Adam Fikri', '0123456711', 'Bandar Hilir, Melaka'],
            ['Keris City', 'Arif Danial', '0123456712', 'Selandar, Melaka'],
        ];

        foreach ($teams as $teamIndex => [$name, $manager, $phone, $address]) {
            Team::query()->updateOrCreate(
                ['team_name' => $name],
                [
                    'manager_name' => $manager,
                    'manager_phone' => $phone,
                    'address' => $address,
                    'password' => 'team123',
                ]
            );

            for ($playerIndex = 1; $playerIndex <= 6; $playerIndex++) {
                $serial = ($teamIndex + 1) * 100 + $playerIndex;
                $ic = '990101' . str_pad((string) $serial, 6, '0', STR_PAD_LEFT);

                Player::query()->updateOrCreate(
                    ['player_ic' => $ic],
                    [
                        'player_name' => "{$name} Player {$playerIndex}",
                        'player_age' => 18 + (($playerIndex + $teamIndex) % 8),
                        'player_phone' => '011' . str_pad((string) (7000000 + $serial), 8, '0', STR_PAD_LEFT),
                        'player_team' => $name,
                    ]
                );
            }
        }
    }

    private function seedGroups(): void
    {
        $groups = [
            'A' => ['Jasin FC', 'Echo City', 'Indera Muda'],
            'B' => ['Alpha United', 'Falcon FC', 'Jebat Warriors'],
            'C' => ['Beta Strikers', 'Gamma Titans', 'Keris City'],
            'D' => ['Cyber Warriors', 'Delta Rangers', 'Harimau Selatan'],
        ];

        foreach ($groups as $group => $teams) {
            foreach ($teams as $index => $team) {
                TeamGroup::query()->updateOrCreate(
                    ['team_name' => $team],
                    [
                        'group_name' => $group,
                        'position' => $group . ($index + 1),
                    ]
                );
            }
        }
    }

    private function seedGroupMatches(): void
    {
        $matches = [
            ['A', 'Jasin FC', 'Echo City', 3, 1],
            ['A', 'Jasin FC', 'Indera Muda', 2, 0],
            ['A', 'Echo City', 'Indera Muda', 1, 1],
            ['B', 'Alpha United', 'Falcon FC', 1, 0],
            ['B', 'Alpha United', 'Jebat Warriors', 2, 2],
            ['B', 'Falcon FC', 'Jebat Warriors', 3, 1],
            ['C', 'Beta Strikers', 'Gamma Titans', 0, 0],
            ['C', 'Beta Strikers', 'Keris City', 2, 1],
            ['C', 'Gamma Titans', 'Keris City', 3, 0],
            ['D', 'Cyber Warriors', 'Delta Rangers', 2, 2],
            ['D', 'Cyber Warriors', 'Harimau Selatan', 1, 3],
            ['D', 'Delta Rangers', 'Harimau Selatan', 0, 2],
        ];

        foreach ($matches as [$group, $team1, $team2, $score1, $score2]) {
            MatchGame::query()->updateOrCreate(
                [
                    'group_name' => $group,
                    'team1' => $team1,
                    'team2' => $team2,
                ],
                [
                    'score_team1' => $score1,
                    'score_team2' => $score2,
                ]
            );
        }
    }

    private function seedPlayoffs(): void
    {
        $quarterFinals = [
            ['Jasin FC', 'Falcon FC', 2, 1],
            ['Gamma Titans', 'Cyber Warriors', 1, 0],
            ['Alpha United', 'Echo City', 3, 2],
            ['Harimau Selatan', 'Beta Strikers', 2, 0],
        ];

        foreach ($quarterFinals as [$team1, $team2, $score1, $score2]) {
            PlayoffMatchup::query()->firstOrCreate([
                'team1' => $team1,
                'team2' => $team2,
            ]);

            $this->saveKnockout('Quarter Final', $team1, $team2, $score1, $score2);
        }

        $this->saveKnockout('Semi Final', 'Jasin FC', 'Gamma Titans', 1, 0);
        $this->saveKnockout('Semi Final', 'Alpha United', 'Harimau Selatan', 1, 2);
        $this->saveKnockout('Final', 'Jasin FC', 'Harimau Selatan', 3, 2);
        $this->saveKnockout('Third Place', 'Gamma Titans', 'Alpha United', 1, 2);
    }

    private function saveKnockout(string $round, string $team1, string $team2, int $score1, int $score2): void
    {
        SingleEliminationMatch::query()->updateOrCreate(
            [
                'round' => $round,
                'team1' => $team1,
                'team2' => $team2,
            ],
            [
                'score_team1' => $score1,
                'score_team2' => $score2,
                'winner' => $score1 > $score2 ? $team1 : $team2,
                'losers' => $score1 > $score2 ? $team2 : $team1,
            ]
        );
    }

    private function seedTournamentResult(): void
    {
        TournamentResult::query()->firstOrCreate(
            ['tournament_year' => 'KARISMA 2026'],
            [
                'winner' => 'Jasin FC',
                'runner_up' => 'Harimau Selatan',
                'third_place' => 'Alpha United',
                'fourth_place' => 'Gamma Titans',
                'remaining_teams' => serialize([
                    'Echo City',
                    'Falcon FC',
                    'Beta Strikers',
                    'Cyber Warriors',
                    'Delta Rangers',
                    'Indera Muda',
                    'Jebat Warriors',
                    'Keris City',
                ]),
            ]
        );
    }
}
