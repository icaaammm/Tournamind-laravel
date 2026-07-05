<?php

namespace App\Services;

use App\Models\GroupStanding;
use App\Models\MatchGame;
use App\Models\PlayoffMatchup;
use App\Models\SingleEliminationMatch;
use App\Models\Team;
use App\Models\TeamGroup;
use App\Models\TournamentResult;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class TournamentService
{
    public const GROUPS = ['A', 'B', 'C', 'D'];

    public function minimumTeamValidation(int $minimumTeams = 5, int $minimumPlayers = 6): array
    {
        $teams = Team::withCount('players')->orderBy('team_name')->get();

        if ($teams->count() < $minimumTeams) {
            return [
                'valid' => false,
                'message' => "Currently, there are only {$teams->count()} registered team(s). A minimum of {$minimumTeams} teams is required.",
                'teams' => $teams,
            ];
        }

        $underfilled = $teams->filter(fn (Team $team) => $team->players_count < $minimumPlayers);

        if ($underfilled->isNotEmpty()) {
            $list = $underfilled
                ->map(fn (Team $team) => "{$team->team_name} ({$team->players_count}/{$minimumPlayers} players)")
                ->implode('<br>');

            return [
                'valid' => false,
                'message' => "The following teams need at least {$minimumPlayers} players:<br>{$list}",
                'teams' => $teams,
            ];
        }

        return [
            'valid' => true,
            'message' => "All teams have at least {$minimumPlayers} players.",
            'teams' => $teams,
        ];
    }

    public function groupsExist(): bool
    {
        return TeamGroup::query()->exists();
    }

    public function groupedTeams(): array
    {
        $rows = TeamGroup::query()
            ->orderBy('group_name')
            ->orderBy('position')
            ->orderBy('team_name')
            ->get()
            ->groupBy('group_name');

        $groups = [];
        foreach (self::GROUPS as $group) {
            $groups[$group] = $rows->get($group, collect())->values();
        }

        return $groups;
    }

    public function clearGroups(): void
    {
        TeamGroup::query()->delete();
    }

    public function generateShuffledGroups(): void
    {
        DB::transaction(function () {
            $teams = Team::query()->orderBy('team_name')->pluck('team_name')->all();
            shuffle($teams);

            $groups = $this->groupsForTeamCount(count($teams));

            TeamGroup::query()->delete();
            $this->clearGeneratedData();

            foreach ($teams as $index => $teamName) {
                $group = $groups[$index % count($groups)];
                $position = intdiv($index, count($groups)) + 1;

                TeamGroup::query()->updateOrCreate(
                    ['team_name' => $teamName],
                    [
                        'group_name' => $group,
                        'position' => $group . $position,
                    ]
                );
            }
        });
    }

    public function generateSeededGroups(array $seededTeams): void
    {
        DB::transaction(function () use ($seededTeams) {
            TeamGroup::query()->delete();
            $this->clearGeneratedData();

            $seedMap = [
                'champion' => 'A',
                'second' => 'B',
                'third' => 'C',
                'fourth' => 'D',
            ];

            foreach ($seedMap as $key => $group) {
                $teamName = $seededTeams[$key] ?? null;

                if ($teamName) {
                    TeamGroup::query()->updateOrCreate(
                        ['team_name' => $teamName],
                        [
                            'group_name' => $group,
                            'position' => $group . '1',
                        ]
                    );
                }
            }

            $seededNames = array_values(array_filter($seededTeams));
            $remaining = Team::query()
                ->whereNotIn('team_name', $seededNames)
                ->orderBy('team_name')
                ->pluck('team_name')
                ->all();

            shuffle($remaining);

            foreach ($remaining as $index => $teamName) {
                $group = self::GROUPS[$index % count(self::GROUPS)];
                $position = intdiv($index, count(self::GROUPS)) + 2;

                TeamGroup::query()->updateOrCreate(
                    ['team_name' => $teamName],
                    [
                        'group_name' => $group,
                        'position' => $group . $position,
                    ]
                );
            }
        });
    }

    public function ensureGroupMatches(): void
    {
        if (MatchGame::query()->exists()) {
            return;
        }

        foreach (self::GROUPS as $group) {
            $teams = TeamGroup::query()
                ->where('group_name', $group)
                ->orderBy('position')
                ->pluck('team_name')
                ->values()
                ->all();

            for ($i = 0; $i < count($teams); $i++) {
                for ($j = $i + 1; $j < count($teams); $j++) {
                    MatchGame::query()->create([
                        'group_name' => $group,
                        'team1' => $teams[$i],
                        'team2' => $teams[$j],
                    ]);
                }
            }
        }
    }

    public function orderedGroupMatches(): Collection
    {
        $this->ensureGroupMatches();

        $matches = MatchGame::query()
            ->leftJoin('teams_group as tg1', function ($join) {
                $join->on('matches.team1', '=', 'tg1.team_name')
                    ->on('matches.group_name', '=', 'tg1.group_name');
            })
            ->leftJoin('teams_group as tg2', function ($join) {
                $join->on('matches.team2', '=', 'tg2.team_name')
                    ->on('matches.group_name', '=', 'tg2.group_name');
            })
            ->select([
                'matches.*',
                'tg1.position as position_team1',
                'tg2.position as position_team2',
            ])
            ->orderBy('matches.group_name')
            ->orderBy('tg1.position')
            ->orderBy('tg2.position')
            ->get()
            ->groupBy('group_name');

        $ordered = collect();
        $max = $matches->map->count()->max() ?? 0;

        for ($i = 0; $i < $max; $i++) {
            foreach (self::GROUPS as $group) {
                if (isset($matches[$group][$i])) {
                    $ordered->push($matches[$group][$i]);
                }
            }
        }

        return $ordered;
    }

    public function updateGroupScores(array $scores): int
    {
        $updated = 0;

        foreach ($scores as $matchId => $score) {
            $match = MatchGame::query()->find($matchId);

            if (! $match) {
                continue;
            }

            $match->update([
                'score_team1' => (int) ($score['team1_score'] ?? 0),
                'score_team2' => (int) ($score['team2_score'] ?? 0),
            ]);

            $updated++;
        }

        return $updated;
    }

    public function recalculateStandings(): array
    {
        $result = [];

        foreach (self::GROUPS as $group) {
            $teams = TeamGroup::query()
                ->where('group_name', $group)
                ->orderBy('position')
                ->pluck('team_name');

            if ($teams->isEmpty()) {
                continue;
            }

            $standings = [];
            foreach ($teams as $team) {
                $standings[$team] = [
                    'wins' => 0,
                    'draws' => 0,
                    'loses' => 0,
                    'points' => 0,
                    'goals_for' => 0,
                    'goals_against' => 0,
                    'goal_difference' => 0,
                ];
            }

            $matches = MatchGame::query()->where('group_name', $group)->get();
            foreach ($matches as $match) {
                $score1 = (int) $match->score_team1;
                $score2 = (int) $match->score_team2;

                $standings[$match->team1] ??= $this->blankStanding();
                $standings[$match->team2] ??= $this->blankStanding();

                if ($score1 > $score2) {
                    $standings[$match->team1]['wins']++;
                    $standings[$match->team2]['loses']++;
                } elseif ($score2 > $score1) {
                    $standings[$match->team2]['wins']++;
                    $standings[$match->team1]['loses']++;
                } else {
                    $standings[$match->team1]['draws']++;
                    $standings[$match->team2]['draws']++;
                }

                $standings[$match->team1]['goals_for'] += $score1;
                $standings[$match->team1]['goals_against'] += $score2;
                $standings[$match->team2]['goals_for'] += $score2;
                $standings[$match->team2]['goals_against'] += $score1;
            }

            foreach ($standings as $team => $stats) {
                $standings[$team]['points'] = ($stats['wins'] * 3) + $stats['draws'];
                $standings[$team]['goal_difference'] = $stats['goals_for'] - $stats['goals_against'];
            }

            uasort($standings, function (array $a, array $b) {
                return [$b['points'], $b['goal_difference'], $b['goals_for'], $a['goals_against']]
                    <=> [$a['points'], $a['goal_difference'], $a['goals_for'], $b['goals_against']];
            });

            GroupStanding::query()->where('group_name', $group)->delete();

            foreach ($standings as $team => $stats) {
                GroupStanding::query()->create([
                    'group_name' => $group,
                    'team_name' => $team,
                    'wins' => $stats['wins'],
                    'draws' => $stats['draws'],
                    'loses' => $stats['loses'],
                    'points' => $stats['points'],
                    'goals_for' => $stats['goals_for'],
                    'goals_against' => $stats['goals_against'],
                    'goal_difference' => $stats['goal_difference'],
                ]);
            }

            $result[$group] = $standings;
        }

        return $result;
    }

    public function standingsFromDatabase(): array
    {
        return GroupStanding::query()
            ->orderBy('group_name')
            ->orderByDesc('points')
            ->orderByDesc('goal_difference')
            ->orderByDesc('goals_for')
            ->orderBy('goals_against')
            ->get()
            ->groupBy('group_name')
            ->map(fn (Collection $rows) => $rows->values())
            ->all();
    }

    public function playoffCandidates(): array
    {
        $standings = GroupStanding::query()
            ->orderBy('group_name')
            ->orderByDesc('points')
            ->orderByDesc('goal_difference')
            ->orderByDesc('goals_for')
            ->orderBy('goals_against')
            ->get()
            ->groupBy('group_name');

        $candidates = [];
        foreach ($standings as $group => $rows) {
            $candidates[$group] = $rows->take(2)->pluck('team_name')->values()->all();
        }

        $totalTeams = GroupStanding::query()->count();
        $thirdPlaced = $standings
            ->map(fn (Collection $rows) => $rows->values()->get(2))
            ->filter();

        $extra = collect();
        if ($totalTeams === 8) {
            $extra = $thirdPlaced->whereIn('group_name', ['A', 'B'])->take(2);
        } elseif ($totalTeams === 9) {
            $extra = $thirdPlaced->whereIn('group_name', ['A', 'B', 'C'])
                ->sortByDesc(fn ($row) => [$row->wins, $row->draws, -$row->loses, $row->goals_for, -$row->goals_against, $row->goal_difference])
                ->take(2);
        } elseif ($totalTeams === 10) {
            $fixed = $thirdPlaced->firstWhere('group_name', 'C');
            $best = $thirdPlaced->whereIn('group_name', ['A', 'B'])
                ->sortByDesc(fn ($row) => [$row->wins, $row->draws, -$row->loses, $row->goals_for, -$row->goals_against, $row->goal_difference])
                ->take(1);
            $extra = collect([$fixed])->filter()->merge($best);
        } elseif ($totalTeams === 11) {
            $extra = $thirdPlaced->whereIn('group_name', ['B', 'C']);
        } elseif ($totalTeams >= 12) {
            $extra = $thirdPlaced->whereIn('group_name', ['A', 'B', 'C'])
                ->sortByDesc(fn ($row) => [$row->wins, $row->draws, -$row->loses, $row->goals_for, -$row->goals_against, $row->goal_difference])
                ->take(2);
        }

        foreach ($extra as $row) {
            $candidates[$row->group_name] ??= [];
            if (! in_array($row->team_name, $candidates[$row->group_name], true)) {
                $candidates[$row->group_name][] = $row->team_name;
            }
        }

        foreach (self::GROUPS as $group) {
            $candidates[$group] ??= [];
        }

        return $candidates;
    }

    public function playoffState(): array
    {
        $candidates = $this->playoffCandidates();
        $groupsWithCandidates = collect($candidates)->filter(fn ($teams) => count($teams) > 0)->keys();
        $matchupCount = $groupsWithCandidates->count();

        if ($matchupCount <= 2) {
            $matchupCount = 2;
        } elseif ($matchupCount < 4) {
            $matchupCount = 4;
        }

        $storedMatchups = PlayoffMatchup::query()->orderBy('id')->get();
        $matchups = collect(range(0, max(0, $matchupCount - 1)))->map(function ($index) use ($storedMatchups) {
            return $storedMatchups[$index] ?? new PlayoffMatchup([
                'team1' => '',
                'team2' => '',
            ]);
        });

        $quarterMatches = SingleEliminationMatch::query()
            ->where('round', 'Quarter Final')
            ->orderBy('id')
            ->get();

        $winners = $quarterMatches
            ->map(fn (SingleEliminationMatch $match) => $match->score_team1 > $match->score_team2 ? $match->team1 : $match->team2)
            ->values();

        $semiMatches = SingleEliminationMatch::query()
            ->where('round', 'Semi Final')
            ->orderBy('id')
            ->get();

        $finalists = $semiMatches
            ->map(fn (SingleEliminationMatch $match) => $match->score_team1 > $match->score_team2 ? $match->team1 : $match->team2)
            ->values();

        $thirdPlaceContenders = $semiMatches
            ->map(fn (SingleEliminationMatch $match) => $match->score_team1 > $match->score_team2 ? $match->team2 : $match->team1)
            ->values();

        return [
            'candidates' => $candidates,
            'candidateTeams' => collect($candidates)->flatten()->unique()->values(),
            'matchups' => $matchups,
            'winners' => $winners,
            'finalists' => $finalists,
            'thirdPlaceContenders' => $thirdPlaceContenders,
            'scores' => SingleEliminationMatch::query()->get()->keyBy(fn ($match) => $this->scoreKey($match->round, $match->team1, $match->team2)),
            'totalTeams' => GroupStanding::query()->count(),
        ];
    }

    public function confirmQuarterFinals(array $team1, array $team2): void
    {
        DB::transaction(function () use ($team1, $team2) {
            PlayoffMatchup::query()->delete();

            foreach ($team1 as $index => $firstTeam) {
                $secondTeam = $team2[$index] ?? '';
                if (! $firstTeam || ! $secondTeam) {
                    continue;
                }

                PlayoffMatchup::query()->create([
                    'team1' => $firstTeam,
                    'team2' => $secondTeam,
                ]);
            }
        });
    }

    public function savePlayoffScores(array $rounds, array $team1, array $team2, array $scoreTeam1, array $scoreTeam2): void
    {
        foreach ($rounds as $index => $round) {
            $firstTeam = $team1[$index] ?? '';
            $secondTeam = $team2[$index] ?? '';

            if (! $firstTeam || ! $secondTeam) {
                continue;
            }

            $firstScore = (int) ($scoreTeam1[$index] ?? 0);
            $secondScore = (int) ($scoreTeam2[$index] ?? 0);
            $winner = $firstScore > $secondScore ? $firstTeam : $secondTeam;
            $loser = $firstScore > $secondScore ? $secondTeam : $firstTeam;

            SingleEliminationMatch::query()->updateOrCreate(
                [
                    'round' => $round,
                    'team1' => $firstTeam,
                    'team2' => $secondTeam,
                ],
                [
                    'score_team1' => $firstScore,
                    'score_team2' => $secondScore,
                    'winner' => $winner,
                    'losers' => $loser,
                ]
            );
        }
    }

    public function resetPlayoffs(): void
    {
        SingleEliminationMatch::query()->delete();
        PlayoffMatchup::query()->delete();
    }

    public function archiveResults(string $tournamentName, string $year): array
    {
        $fullName = trim($tournamentName . ' ' . $year);

        if (TournamentResult::query()->where('tournament_year', $fullName)->exists()) {
            return [
                'saved' => false,
                'message' => 'Tournament "' . $fullName . '" already exists. Please choose a different name or year.',
                'result' => null,
            ];
        }

        $participants = GroupStanding::query()->distinct()->pluck('team_name')->all();
        $final = SingleEliminationMatch::query()->where('round', 'Final')->latest('id')->first();
        $thirdPlace = SingleEliminationMatch::query()->where('round', 'Third Place')->latest('id')->first();

        $winner = $final ? ($final->score_team1 > $final->score_team2 ? $final->team1 : $final->team2) : 'N/A';
        $runnerUp = $final ? ($final->score_team1 > $final->score_team2 ? $final->team2 : $final->team1) : 'N/A';
        $third = $thirdPlace ? ($thirdPlace->score_team1 > $thirdPlace->score_team2 ? $thirdPlace->team1 : $thirdPlace->team2) : 'N/A';
        $fourth = '';

        if ($thirdPlace) {
            $fourth = $thirdPlace->score_team1 > $thirdPlace->score_team2 ? $thirdPlace->team2 : $thirdPlace->team1;
        }

        $remaining = array_values(array_diff($participants, [$winner, $runnerUp, $third, $fourth]));

        $result = TournamentResult::query()->create([
            'tournament_year' => $fullName,
            'winner' => $winner,
            'runner_up' => $runnerUp,
            'third_place' => $third,
            'fourth_place' => $fourth,
            'remaining_teams' => serialize($remaining),
        ]);

        return [
            'saved' => true,
            'message' => 'Results for ' . $fullName . ' have been successfully saved.',
            'result' => $result,
        ];
    }

    public function scoreFor(string $round, ?string $team1, ?string $team2)
    {
        if (! $team1 || ! $team2) {
            return null;
        }

        return SingleEliminationMatch::query()
            ->where('round', $round)
            ->where('team1', $team1)
            ->where('team2', $team2)
            ->first();
    }

    private function groupsForTeamCount(int $teamCount): array
    {
        return match ($teamCount) {
            5 => ['A'],
            6, 7, 8 => ['B', 'A'],
            9 => ['A', 'B', 'C'],
            10, 11 => ['C', 'B', 'A'],
            default => $teamCount >= 12 ? ['D', 'C', 'B', 'A'] : ['C', 'B', 'A'],
        };
    }

    private function clearGeneratedData(): void
    {
        MatchGame::query()->delete();
        SingleEliminationMatch::query()->delete();
        GroupStanding::query()->delete();
        PlayoffMatchup::query()->delete();
    }

    private function blankStanding(): array
    {
        return [
            'wins' => 0,
            'draws' => 0,
            'loses' => 0,
            'points' => 0,
            'goals_for' => 0,
            'goals_against' => 0,
            'goal_difference' => 0,
        ];
    }

    private function scoreKey(string $round, string $team1, string $team2): string
    {
        return $round . '|' . $team1 . '|' . $team2;
    }
}
