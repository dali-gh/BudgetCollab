<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $user_id
 * @property string $name
 * @property string|null $icon
 * @property string $type
 * @property bool $is_default
 */
class Category extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'name', 'icon', 'type', 'is_default'];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    /**
     * Get the user who created this category
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all transactions in this category
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
