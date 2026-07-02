<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CsmResponse extends Model
{
    protected $guarded = [];

    protected $casts = [
        'transaction_date' => 'date',
    ];

    public function office(): BelongsTo
    {
        return $this->belongsTo(Office::class);
    }
        //validation
    public function getAverageScoreAttribute()
    {
        $validScores = [];
        
        for ($i = 0; $i <= 8; $i++) {
            $value = $this->{"sqd{$i}"};
      
            if ($value >= 1 && $value <= 5) {
                $validScores[] = $value;
            }
        }

        if (count($validScores) === 0) return 0;
        
        return array_sum($validScores) / count($validScores);

    }
}
