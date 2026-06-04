<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class ProfileProperty extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'label',
        'value_type',
        'config',
        'is_required',
        'sort_order',
    ];

    protected $casts = [
        'config' => 'array',
        'is_required' => 'boolean',
    ];

    public function values(): HasMany
    {
        return $this->hasMany(ProfilePropertyValue::class);
    }
}
