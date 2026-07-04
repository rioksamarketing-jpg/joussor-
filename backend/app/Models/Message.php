<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = ['conversation_id', 'sender_id', 'body', 'attachment_id', 'read_at'];

    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }

    public function sender() { return $this->belongsTo(User::class, 'sender_id'); }
    public function attachment() { return $this->belongsTo(FileAttachment::class, 'attachment_id'); }
}
