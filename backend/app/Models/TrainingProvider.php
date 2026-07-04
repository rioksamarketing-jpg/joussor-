<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingProvider extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'sector', 'city', 'description', 'website', 'status', 'contact_name', 'contact_email', 'contact_phone'];

    public function opportunities() { return $this->hasMany(Opportunity::class); }
    public function internships() { return $this->hasMany(Internship::class); }
}
