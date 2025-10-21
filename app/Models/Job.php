<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    /** @use HasFactory<\Database\Factories\JobFactory> */
    use HasFactory;

    protected $guarded = ['id'];

    public function applications() {
        return $this->hasMany(Application::class);
    }
    
    public function user() {
        return $this->belongsTo(User::class);
    }
    
}
