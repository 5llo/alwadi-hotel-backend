<?php

namespace App\Http\Controllers;

use App\Models\ReverseMeal;
use Illuminate\Http\Request;

class MealReverseController extends Controller
{
     public function index(Request $request)
    {
        $user = auth()->user();

        $reverses = ReverseMeal::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->get();

        $data = $reverses->map(function ($r) {
            return [
                'id'               => $r->id,
                'name'             => $r->name,
                'room_number'      => $r->room_number,
                'order_number'     => $r->order_number,
                'number_of_person' => $r->number_of_person,
                'amount'           => $r->amount,
                'reserved_at'      => $r->created_at->format('Y-m-d H:i:s'),
            ];
        });

        return response()->json([
            'status' => 'success',
            'meal_reverses' => $data
        ], 200);
    }
}
