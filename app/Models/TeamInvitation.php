<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamInvitation extends Model
{
    protected $fillable = ['email', 'team_id', 'role', 'token', 'status'];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}
