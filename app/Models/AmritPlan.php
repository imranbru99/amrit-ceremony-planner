<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AmritPlan extends Model
{
    protected $table = 'amrit_plans';

    protected $fillable = ['candidate_name', 'ceremony_on', 'gurdwara_name', 'nitnem_ready', 'guide_name', 'family_told', 'prep'];

    protected $casts = ['ceremony_on' => 'date', 'nitnem_ready' => 'boolean', 'family_told' => 'boolean'];
}
