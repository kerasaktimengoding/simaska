<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompensationDisbursement extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'disbursement_date' => 'date',
            'amount' => 'decimal:2',
        ];
    }

    public function compensationClaim(): BelongsTo
    {
        return $this->belongsTo(CompensationClaim::class);
    }
}
