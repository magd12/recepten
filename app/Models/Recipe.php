<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    protected $fillable = [
        'title',
        'intro',
        'prep_time',
        'servings',
        'cost_per_person',
        'source',
        'cuisine_id',
    ];

    public function cuisine()
    {
        return $this->belongsTo(Cuisine::class);
    }

    public function steps()
    {
        return $this->hasMany(Step::class)->orderBy('step_number');
    }
}
