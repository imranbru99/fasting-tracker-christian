<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmberFast extends Model
{
    protected $table = 'ember_fasts';

    protected $fillable = ['fast_name', 'kept_on', 'rule_name', 'kept', 'broke_with', 'hours', 'intention'];

    protected $casts = ['kept_on' => 'date', 'kept' => 'boolean'];
}
