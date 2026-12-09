<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function states()
    {
        return $this->hasMany(State::class);
    }

    /**
     * Fetch all countries ordered by name with their states ordered by name.
     */
    public static function listWithStates()
    {
        return static::with(['states' => function ($query) {
            $query->orderBy('name');
        }])->orderBy('name')->get();
    }
}
