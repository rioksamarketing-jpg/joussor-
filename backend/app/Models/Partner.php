<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    protected $fillable = ['user_id', 'name', 'sponsorship_type', 'status'];

    public function user() { return $this->belongsTo(User::class); }
    public function impactMetrics() { return $this->hasMany(ImpactMetric::class); }
}
