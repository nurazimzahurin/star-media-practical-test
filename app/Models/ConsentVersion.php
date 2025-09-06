<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConsentVersion extends Model
{
    use HasFactory;

    protected $table = 'consent_versions';

    protected $fillable = [
        'version',
        'scope',
        'title',
        'content',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function booted()
    {
        static::addGlobalScope('active', function (Builder $builder) {
            $builder->where('is_active', true);
        });
    }

    public function scopeForPage($query, $page)
    {
        return $query->where(function($q) use ($page) {
            $q->where('scope', $page)->orWhere('scope', 'both');
        });
    }
}
