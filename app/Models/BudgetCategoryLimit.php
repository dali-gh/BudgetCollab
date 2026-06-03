<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BudgetCategoryLimit extends Model
{
    use HasFactory;

    protected $fillable = ['budget_id', 'category_id', 'plafond'];

    protected $casts = [
        'plafond' => 'decimal:2',
    ];

    /**
     * Get the budget
     */
    public function budget(): BelongsTo
    {
        return $this->belongsTo(Budget::class);
    }

    /**
     * Get the category
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Calculate spent amount for this category in the budget
     */
    public function getSpent(): float
    {
        return $this->budget
            ->transactions()
            ->where('category_id', $this->category_id)
            ->where('type', 'depense')
            ->sum('montant');
    }

    /**
     * Calculate remaining amount for this category
     */
    public function getRemaining(): float
    {
        return $this->plafond - $this->getSpent();
    }

    /**
     * Get percentage used
     */
    public function getPercentageUsed(): float
    {
        if ($this->plafond == 0) {
            return 0;
        }

        return ($this->getSpent() / $this->plafond) * 100;
    }
}
