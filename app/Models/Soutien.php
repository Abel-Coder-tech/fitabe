<?php

namespace App\Models;

use App\Support\OptimiseurImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Soutien extends Model
{
    protected $fillable = [
        'nom',
        'photo',
        'titre',
        'role_parrain',
    ];

    public function getPhotoUrlAttribute(): string
    {
        return $this->photo ? OptimiseurImage::urlStockage($this->photo, 'soutien') : '';
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('id');
    }
}
