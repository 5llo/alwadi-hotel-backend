<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReverseMeal extends Model
{
    use HasFactory;
      protected $fillable = [
        'name',
        'user_id',
        'room_number',
        'order_number',
        'number_of_person',
        'amount',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
