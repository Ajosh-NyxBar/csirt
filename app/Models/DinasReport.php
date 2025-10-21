<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DinasReport extends Model
{
    protected $fillable = [
        'report_number',
        'title',
        'description',
        'field_type',
        'priority',
        'status',
        'user_id',
        'assigned_admin_id',
        'dinas_name',
        'contact_person',
        'contact_phone',
        'contact_email',
        'attachments',
        'admin_notes',
        'resolved_at',
        'opened_at',
        'in_progress_at',
        'investigating_at',
        'coordinating_at',
        'implementing_at',
        'testing_at',
        'closed_at',
        // Containment fields
        'cause_analysis',
        'impact_analysis',
        // Eradication fields  
        'corrective_action',
        'control_date',
        // Recovery fields
        'root_cause',
        'corrective_measures',
        'corrective_completion_date',
        'pic_name',
        'lesson_learned',
        // Additional tracking fields
        'incident_category',
        'incident_date',
        'receiver_name'
    ];

    protected $casts = [
        'attachments' => 'array',
        'resolved_at' => 'datetime',
        'opened_at' => 'datetime',
        'in_progress_at' => 'datetime',
        'investigating_at' => 'datetime',
        'coordinating_at' => 'datetime',
        'implementing_at' => 'datetime',
        'testing_at' => 'datetime',
        'closed_at' => 'datetime',
        'control_date' => 'datetime',
        'corrective_completion_date' => 'datetime',
        'incident_date' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($report) {
            $report->report_number = self::generateReportNumber();
        });
    }

    public static function generateReportNumber()
    {
        $year = date('Y');
        $lastReport = self::whereYear('created_at', $year)->latest()->first();
        $number = $lastReport ? (int)substr($lastReport->report_number, -4) + 1 : 1;
        return 'DR-' . $year . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignedAdmin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_admin_id');
    }

    public function getFieldTypeDisplayAttribute()
    {
        $types = [
            'jaringan' => 'Jaringan',
            'cyber' => 'Keamanan Siber',
            'aplikasi' => 'Aplikasi'
        ];
        return $types[$this->field_type] ?? $this->field_type;
    }

    public function getPriorityColorAttribute()
    {
        $colors = [
            'low' => 'success',
            'medium' => 'warning', 
            'high' => 'danger',
            'critical' => 'dark'
        ];
        return $colors[$this->priority] ?? 'secondary';
    }

    public function getStatusColorAttribute()
    {
        $colors = [
            'open' => 'primary',
            'in_progress' => 'info',
            'investigating' => 'primary',
            'coordinating' => 'info',
            'implementing' => 'warning',
            'testing' => 'secondary',
            'resolved' => 'success',
            'closed' => 'secondary'
        ];
        return $colors[$this->status] ?? 'secondary';
    }
}