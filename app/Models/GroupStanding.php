<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupStanding extends Model
{
    protected $table = 'group_standings';
    protected $primaryKey = 'standing_id';
    public $timestamps = false;

    protected $fillable = [
        'group_name',
        'team_name',
        'wins',
        'draws',
        'loses',
        'points',
        'goals_for',
        'goals_against',
        'goal_difference',
    ];
}
