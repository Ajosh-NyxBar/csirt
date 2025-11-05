<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImageProperty extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    
    protected $fillable = [
        'property',
        'name',
        'slug',
        'image',
        'position',
        'description'
    ];

    public function getRouteKeyName(){
        return 'slug';
    }

}
