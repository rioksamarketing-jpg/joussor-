<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicationStatusHistory extends Model
{
    public $timestamps = false;

    protected $fillable = ['application_id', 'from_status', 'to_status', 'changed_by', 'note', 'created_at'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    public function application() { return $this->belongsTo(Application::class); }
    public function changer() { return $this->belongsTo(User::class, 'changed_by'); }
}
