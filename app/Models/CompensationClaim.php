<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompensationClaim extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'claim_date' => 'date',
            'amount' => 'decimal:2',
        ];
    }

    public function deathReport(): BelongsTo
    {
        return $this->belongsTo(DeathReport::class);
    }
}
