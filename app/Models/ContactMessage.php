<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * نموذج رسائل التواصل (ContactMessage)
 * يدعم القراءة، الأرشفة، وبصمة منع التكرار (submission_hash).
 */
class ContactMessage extends Model
{
    protected $fillable = [
        'sender_name',
        'sender_email',
        'subject',
        'message',
        'is_read',
        'read_at',
        'is_archived',
        'archived_at',
        'submission_hash',
        'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'read_at' => 'datetime',
            'is_archived' => 'boolean',
            'archived_at' => 'datetime',
        ];
    }

    public function scopeUnread(Builder $query): Builder
    {
        return $query->where('is_read', false)->where('is_archived', false);
    }

    public function scopeRead(Builder $query): Builder
    {
        return $query->where('is_read', true)->where('is_archived', false);
    }

    public function scopeArchived(Builder $query): Builder
    {
        return $query->where('is_archived', true);
    }
}
