<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketResponse extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'user_id',
        'message',
        'type',
        'sender_type',
        'attachments',
        'is_visible_to_reporter',
        'read_at'
    ];

    protected $casts = [
        'attachments' => 'array',
        'is_visible_to_reporter' => 'boolean',
        'read_at' => 'datetime'
    ];

    // Relationships
    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopePublic($query)
    {
        return $query->where('type', 'public');
    }

    public function scopeInternal($query)
    {
        return $query->where('type', 'internal');
    }

    public function scopeVisibleToReporter($query)
    {
        return $query->where('is_visible_to_reporter', true);
    }

    public function scopeFromStaff($query)
    {
        return $query->where('sender_type', 'staff');
    }

    public function scopeFromReporter($query)
    {
        return $query->where('sender_type', 'reporter');
    }
}
