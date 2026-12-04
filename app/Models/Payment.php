<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'payment_date' => 'date',
            'amount' => 'decimal:2',
        ];
    }

    public function household(): BelongsTo
    {
        return $this->belongsTo(Household::class);
    }

    public function contributionInvoice(): BelongsTo
    {
        return $this->belongsTo(ContributionInvoice::class);
    }

    public function deathReport(): BelongsTo
    {
        return $this->belongsTo(DeathReport::class);
    }
}
