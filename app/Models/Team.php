<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $table = 'teams';
    protected $primaryKey = 'team_name';
    public $incrementing = false;
    public $timestamps = false;
    protected $keyType = 'string';

    protected $fillable = [
        'team_name',
        'manager_name',
        'manager_phone',
        'address',
        'password',
        'positions',
    ];

    public function players()
    {
        return $this->hasMany(Player::class, 'player_team', 'team_name');
    }

    public function group()
    {
        return $this->hasOne(TeamGroup::class, 'team_name', 'team_name');
    }
}
