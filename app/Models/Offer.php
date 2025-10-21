<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    /** @use HasFactory<\Database\Factories\OfferFactory> */
    use HasFactory;

    protected $guarded = ['id'];

    public function application() {
        return $this->belongsTo(Application::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}
