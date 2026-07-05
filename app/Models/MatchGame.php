<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MatchGame extends Model
{
    protected $table = 'matches';
    protected $primaryKey = 'match_id';
    public $timestamps = false;

    protected $fillable = [
        'group_name',
        'team1',
        'team2',
        'score_team1',
        'score_team2',
    ];
}
