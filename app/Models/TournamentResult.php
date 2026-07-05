<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TournamentResult extends Model
{
    protected $table = 'tournament_results';
    protected $primaryKey = 'result_id';
    public $timestamps = false;

    protected $fillable = [
        'tournament_year',
        'tournament_date',
        'winner',
        'runner_up',
        'third_place',
        'fourth_place',
        'remaining_teams',
    ];

    public function remainingTeams(): array
    {
        if (! $this->remaining_teams) {
            return [];
        }

        $teams = @unserialize($this->remaining_teams);

        return is_array($teams) ? array_values($teams) : [];
    }
}
