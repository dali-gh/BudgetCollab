<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property string $name
 * @property string $type
 * @property string $periode
 * @property Carbon|null $date_debut
 * @property Carbon|null $date_fin
 * @property float $plafond_global
 * @property string|null $icon
 */
class Budget extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'name', 'type', 'periode', 'date_debut', 'date_fin', 'plafond_global', 'icon'];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
    ];

    /**
     * Get the user who owns this budget
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all members of this budget
     */
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'budget_members')->withPivot('role');
    }

    /**
     * Get all transactions for this budget
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Get all category limits for this budget
     */
    public function categoryLimits(): HasMany
    {
        return $this->hasMany(BudgetCategoryLimit::class);
    }

    /**
     * Calculate total spent in this budget
     */
    public function getTotalSpent(): float
    {
        return $this->transactions()
            ->where('type', 'depense')
            ->sum('montant');
    }

    /**
     * Calculate remaining budget
     */
    public function getRemainingBudget(): float
    {
        return $this->plafond_global - $this->getTotalSpent();
    }

    /**
     * Get budget percentage used
     */
    public function getPercentageUsed(): float
    {
        if ($this->plafond_global == 0) {
            return 0;
        }

        return ($this->getTotalSpent() / $this->plafond_global) * 100;
    }

    /**
     * Get budget status
     */
    public function getStatus(): string
    {
        $percentage = $this->getPercentageUsed();

        if ($percentage >= 100) {
            return 'depasse';
        } elseif ($percentage >= 80) {
            return 'proche_limite';
        }

        return 'maitrise';
    }
}
