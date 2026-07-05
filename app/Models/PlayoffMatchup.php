<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlayoffMatchup extends Model
{
    protected $table = 'playoff_matchup';
    public $timestamps = false;

    protected $fillable = [
        'team1',
        'team2',
    ];
}
