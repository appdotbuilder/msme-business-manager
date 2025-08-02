<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\FinanceEntry
 *
 * @property int $id
 * @property string $type
 * @property string $category
 * @property string $description
 * @property string $amount
 * @property string $entry_date
 * @property string|null $reference
 * @property int|null $transaction_id
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Transaction|null $transaction
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|FinanceEntry newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FinanceEntry newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FinanceEntry query()
 * @method static \Illuminate\Database\Eloquent\Builder|FinanceEntry whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FinanceEntry whereCategory($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FinanceEntry whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FinanceEntry whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FinanceEntry whereEntryDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FinanceEntry whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FinanceEntry whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FinanceEntry whereReference($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FinanceEntry whereTransactionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FinanceEntry whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FinanceEntry whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FinanceEntry income()
 * @method static \Illuminate\Database\Eloquent\Builder|FinanceEntry expenses()
 * @method static \Database\Factories\FinanceEntryFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class FinanceEntry extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'type',
        'category',
        'description',
        'amount',
        'entry_date',
        'reference',
        'transaction_id',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'amount' => 'decimal:2',
        'entry_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the transaction that owns the finance entry.
     */
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * Scope a query to only include income entries.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeIncome($query)
    {
        return $query->where('type', 'income');
    }

    /**
     * Scope a query to only include expense entries.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeExpenses($query)
    {
        return $query->where('type', 'expense');
    }
}