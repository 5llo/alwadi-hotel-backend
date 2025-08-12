<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChargeOrder extends Model
{
     use HasFactory;

    protected $fillable = [
        'user_id',
        'process_number',
        'process_type',
        'amount',
        'status',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
