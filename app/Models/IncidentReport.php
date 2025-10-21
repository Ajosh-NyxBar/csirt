<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IncidentReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_number',
        'status',
        'reporter_name',
        'reporter_position',
        'organization',
        'phone_number',
        'email',
        'incident_date',
        'discovery_date',
        'incident_title',
        'incident_type',
        'severity_level',
        'affected_system',
        'system_owner',
        'ip_address',
        'operating_system',
        'incident_description',
        'initial_actions',
        'impact_assessment',
        'current_status',
        'evidence_files',
        'evidence_description',
        'assistance_needed',
        'urgency_level',
        'preferred_contact',
        'additional_notes',
        'agreement',
        'assigned_admin_id',
        'admin_notes',
        'resolved_at'
    ];

    protected $casts = [
        'incident_date' => 'datetime',
        'discovery_date' => 'datetime',
        'resolved_at' => 'datetime',
        'evidence_files' => 'array',
        'assistance_needed' => 'array',
        'agreement' => 'boolean'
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
        return 'IR-' . $year . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    // Relationships
    public function assignedAdmin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_admin_id');
    }

    // Accessor untuk status warna
    public function getSeverityColorAttribute()
    {
        return match($this->severity_level) {
            'low' => 'success',
            'medium' => 'warning',
            'high' => 'danger',
            'critical' => 'dark',
            default => 'secondary'
        };
    }

    public function getUrgencyColorAttribute()
    {
        return match($this->urgency_level) {
            'low' => 'success',
            'normal' => 'info',
            'urgent' => 'warning',
            'immediate' => 'danger',
            default => 'secondary'
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'open' => 'warning',
            'in_progress' => 'info',
            'resolved' => 'success',
            'closed' => 'secondary',
            default => 'secondary'
        };
    }

    public function getIncidentTypeDisplayAttribute()
    {
        return match($this->incident_type) {
            'malware' => 'Malware',
            'phishing' => 'Phishing',
            'dos_ddos' => 'DoS/DDoS',
            'unauthorized_access' => 'Akses Tidak Sah',
            'data_breach' => 'Pembobolan Data',
            'defacement' => 'Defacement Website',
            'spam' => 'Spam',
            'social_engineering' => 'Social Engineering',
            'system_compromise' => 'Kompromi Sistem',
            'network_intrusion' => 'Intrusi Jaringan',
            'other' => 'Lainnya',
            default => ucfirst($this->incident_type)
        };
    }

    public function getSeverityLevelDisplayAttribute()
    {
        return match($this->severity_level) {
            'low' => 'Rendah',
            'medium' => 'Sedang',
            'high' => 'Tinggi',
            'critical' => 'Kritis',
            default => ucfirst($this->severity_level)
        };
    }

    public function getUrgencyLevelDisplayAttribute()
    {
        return match($this->urgency_level) {
            'immediate' => 'Segera (0-4 jam)',
            'urgent' => 'Mendesak (1 hari)',
            'normal' => 'Normal (2-3 hari)',
            'low' => 'Rendah (1 minggu)',
            default => ucfirst($this->urgency_level)
        };
    }
}
