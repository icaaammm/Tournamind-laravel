<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamGroup extends Model
{
    protected $table = 'teams_group';
    protected $primaryKey = 'team_name';
    public $incrementing = false;
    public $timestamps = false;
    protected $keyType = 'string';

    protected $fillable = [
        'team_name',
        'group_name',
        'position',
    ];
}
