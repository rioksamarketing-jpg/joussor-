<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReadinessProgram extends Model
{
    protected $fillable = ['title', 'description', 'status'];

    public function workshops() { return $this->hasMany(Workshop::class); }
}
