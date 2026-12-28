<?php

namespace Tchoblond59\CompteurCycle\Models;

use Illuminate\Database\Eloquent\Model;

final class CompteurCycleConfig extends Model
{
    protected $table = 'compteur_cycle_configs';

    public function compteurCycleState()
    {
        return $this->belongsTo(CompteurCycleState::class, 'compteur_cycle_state_id');
    }
}
