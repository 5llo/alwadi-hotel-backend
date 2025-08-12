<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResCafReservation extends Model
{
    use HasFactory;

      protected $fillable = [
        'user_id',
        'name',
        'tax',
        'date_start',
        'date_end',
        'rev_type',
        'number_of_person',
    ];

  
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
