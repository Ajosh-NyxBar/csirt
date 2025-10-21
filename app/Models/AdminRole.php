<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AdminRole extends Model
{
    protected $fillable = [
        'name',
        'display_name', 
        'description',
        'color',
        'icon'
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function dinasReports(): HasMany
    {
        return $this->hasMany(DinasReport::class, 'field_type', 'name');
    }
}