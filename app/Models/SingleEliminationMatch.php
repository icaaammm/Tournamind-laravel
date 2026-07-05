<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SingleEliminationMatch extends Model
{
    protected $table = 'single_elimination_matches';
    public $timestamps = false;

    protected $fillable = [
        'round',
        'team1',
        'team2',
        'score_team1',
        'score_team2',
        'winner',
        'losers',
    ];
}
