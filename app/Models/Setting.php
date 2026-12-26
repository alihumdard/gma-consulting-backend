<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    protected function casts(): array
    {
        return ['value' => 'array'];
    }

    /** All settings as a key => value array. */
    public static function allAsArray(): array
    {
        return static::query()->pluck('value', 'key')->all();
    }
}
