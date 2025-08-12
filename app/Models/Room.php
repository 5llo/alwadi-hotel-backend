<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;
      protected $fillable = [
        'room_number',
        'type',
        'price',
        'location',
        'status',


    ];

protected $casts = ['status' => 'boolean'];


    public function images()
{
    return $this->hasMany(Image::class);
}



public function roomReverse()
{
    return $this->hasOne(\App\Models\RoomReverse::class);
}



}
