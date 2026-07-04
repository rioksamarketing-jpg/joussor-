<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'phone', 'role', 'status', 'last_login_at'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'last_login_at' => 'datetime', 'password' => 'hashed'];
    }

    public function studentProfile() { return $this->hasOne(StudentProfile::class); }
    public function partner() { return $this->hasOne(Partner::class); }
    public function uploadedFiles() { return $this->hasMany(FileAttachment::class, 'uploaded_by'); }
    public function notifications() { return $this->hasMany(Notification::class); }
    public function auditLogs() { return $this->hasMany(AuditLog::class); }
    public function conversations() { return $this->belongsToMany(Conversation::class, 'conversation_participants'); }
}
