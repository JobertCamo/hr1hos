<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    /** @use HasFactory<\Database\Factories\ApplicationFactory> */
    use HasFactory;

    protected $guarded = ['id'];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function job() {
        return $this->belongsTo(Job::class);
    }

    public function screening() {
        return $this->hasOne(Screening::class);
    }

    public function offers() {
        return $this->hasMany(Offer::class);
    }
    
    protected $casts = [
        'interview' => 'datetime',
    ];

}
