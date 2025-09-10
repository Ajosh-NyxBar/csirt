<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_number',
        'title',
        'description',
        'reporter_name',
        'reporter_email',
        'reporter_phone',
        'reporter_organization',
        'reporter_ip',
        'category_id',
        'priority',
        'status',
        'incident_date',
        'affected_systems',
        'evidence_files',
        'assigned_to',
        'assigned_at',
        'first_response_at',
        'resolved_at',
        'closed_at',
        'internal_notes',
        'resolution_summary',
        'satisfaction_rating',
        'feedback',
        'sla_hours',
        'sla_breached',
        'is_public'
    ];

    protected $casts = [
        'incident_date' => 'datetime',
        'assigned_at' => 'datetime',
        'first_response_at' => 'datetime',
        'resolved_at' => 'datetime',
        'closed_at' => 'datetime',
        'evidence_files' => 'array',
        'sla_breached' => 'boolean',
        'is_public' => 'boolean',
        'sla_hours' => 'integer'
    ];

    // Boot method to auto-generate ticket number
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($ticket) {
            if (empty($ticket->ticket_number)) {
                $ticket->ticket_number = self::generateTicketNumber();
            }
        });
    }

    // Relationships
    public function category()
    {
        return $this->belongsTo(TicketCategory::class, 'category_id');
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function responses()
    {
        return $this->hasMany(TicketResponse::class);
    }

    public function publicResponses()
    {
        return $this->hasMany(TicketResponse::class)->where('is_visible_to_reporter', true);
    }

    // Scopes
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByPriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    public function scopeAssignedTo($query, $userId)
    {
        return $query->where('assigned_to', $userId);
    }

    public function scopeOverdue($query)
    {
        return $query->where('sla_breached', true);
    }

    // Helper methods
    public static function generateTicketNumber()
    {
        $year = date('Y');
        $month = date('m');
        $lastTicket = self::whereYear('created_at', $year)
                          ->whereMonth('created_at', $month)
                          ->orderBy('id', 'desc')
                          ->first();
        
        $sequence = $lastTicket ? (int)substr($lastTicket->ticket_number, -5) + 1 : 1;
        
        return sprintf('CSIRT-%s-%s-%05d', $year, $month, $sequence);
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'new' => 'badge bg-primary',
            'assigned' => 'badge bg-info',
            'in_progress' => 'badge bg-warning',
            'resolved' => 'badge bg-success',
            'closed' => 'badge bg-secondary'
        ];

        return $badges[$this->status] ?? 'badge bg-light';
    }

    public function getPriorityBadgeAttribute()
    {
        $badges = [
            'low' => 'badge bg-success',
            'medium' => 'badge bg-warning',
            'high' => 'badge bg-danger',
            'critical' => 'badge bg-dark'
        ];

        return $badges[$this->priority] ?? 'badge bg-light';
    }

    public function getIsOverdueAttribute()
    {
        if (in_array($this->status, ['resolved', 'closed'])) {
            return false;
        }

        $deadline = $this->created_at->addHours($this->sla_hours);
        return Carbon::now()->gt($deadline);
    }

    public function getTimeToDeadlineAttribute()
    {
        if (in_array($this->status, ['resolved', 'closed'])) {
            return null;
        }

        $deadline = $this->created_at->addHours($this->sla_hours);
        return Carbon::now()->diffForHumans($deadline, true);
    }

    public function getRouteKeyName()
    {
        return 'ticket_number';
    }
}
