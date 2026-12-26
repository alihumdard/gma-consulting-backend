<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Testimonial extends Model
{
    use HasTranslations;

    public array $translatable = ['quote', 'author_role'];

    protected $fillable = ['quote', 'author_name', 'author_role', 'photo', 'sort_order'];
}
