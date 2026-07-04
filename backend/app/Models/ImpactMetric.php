<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImpactMetric extends Model
{
    protected $fillable = ['partner_id', 'metric_key', 'metric_value', 'period', 'metadata'];

    protected function casts(): array
    {
        return ['metadata' => 'array', 'metric_value' => 'decimal:2'];
    }
}
