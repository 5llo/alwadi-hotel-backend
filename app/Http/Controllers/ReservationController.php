<?php

namespace App\Http\Controllers;

use App\Models\ResCafReservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReservationController extends Controller
{

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'             => 'required|string|max:255',
            'tax'              => 'required|numeric|min:0',
            'date_start'       => 'required|date_format:Y-m-d H:i',
            'date_end'         => 'required|date_format:Y-m-d H:i|after_or_equal:date_start',
            'rev_type'         => 'required|in:مطعم,كافيتريا,مسبح',
         //   'number_of_person' => 'integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation errors',
                'errors'  => $validator->errors()
            ], 422);
        }

        $user = auth()->user();

        if ($request->tax > $user->balance) {
            return response()->json([
                'message' => 'الرصيد غير كافٍ',
                'status'  => 'fail'
            ], 422);
        }

        $user->balance -= $request->tax;
        $user->save();

        $reservation = ResCafReservation::create([
            'user_id'          => $user->id,
            'name'             => $request->name,
            'tax'              => $request->tax,
            'date_start'       => $request->date_start,
            'date_end'         => $request->date_end,
            'rev_type'         => $request->rev_type,
            'number_of_person' => $request->number_of_person ?? 1,
        ]);

        return response()->json([
            'message'     => "تم إنشاء الحجز وخصم الضريبة من الرصيد.",
            'balance'     => $user->balance,
            'status'      => 'success'
        ], 201);
    }

}
