<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Opportunity extends Model
{
    use HasFactory;

    protected $fillable = ['training_provider_id', 'title', 'description', 'city', 'training_mode', 'duration_months', 'seats', 'monthly_reward', 'application_deadline', 'start_date', 'status', 'created_by'];

    protected function casts(): array
    {
        return ['application_deadline' => 'date', 'start_date' => 'date', 'monthly_reward' => 'decimal:2'];
    }

    public function provider() { return $this->belongsTo(TrainingProvider::class, 'training_provider_id'); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
    public function majors() { return $this->belongsToMany(Major::class, 'opportunity_major'); }
    public function skills() { return $this->belongsToMany(Skill::class, 'opportunity_skill'); }
    public function applications() { return $this->hasMany(Application::class); }
}
