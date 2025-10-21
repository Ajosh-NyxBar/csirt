<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    public function getRouteKeyName(){
        return 'username';
    }

    protected $guarded = ['id'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function posts(){
        return $this->hasMany(Post::class);
    }

    public function adminRole()
    {
        return $this->belongsTo(AdminRole::class);
    }

    public function dinasReports()
    {
        return $this->hasMany(DinasReport::class);
    }

    public function assignedReports()
    {
        return $this->hasMany(DinasReport::class, 'assigned_admin_id');
    }

    public function canAccessReport(DinasReport $report)
    {
        if ($this->is_superadmin) {
            return true;
        }
        
        if ($this->is_admin && $this->admin_role_id) {
            $adminRole = AdminRole::find($this->admin_role_id);
            return $report->field_type === $adminRole->name;
        }
        
        return $report->user_id === $this->id;
    }

    /**
     * K64: Check if user has API access
     * 
     * @return bool
     */
    public function hasApiAccess(): bool
    {
        return $this->is_admin || $this->is_superadmin;
    }


}
