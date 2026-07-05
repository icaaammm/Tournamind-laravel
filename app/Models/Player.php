<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    protected $table = 'players';
    protected $primaryKey = 'player_id';
    public $timestamps = false;

    protected $fillable = [
        'player_name',
        'player_age',
        'player_ic',
        'player_phone',
        'player_team',
    ];

    public function team()
    {
        return $this->belongsTo(Team::class, 'player_team', 'team_name');
    }
}
