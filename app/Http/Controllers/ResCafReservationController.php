<?php

namespace App\Http\Controllers;

use App\Models\ResCafReservation;
use Illuminate\Http\Request;

class ResCafReservationController extends Controller
{
    public function showByType(Request $request)
{
    $user = $request->user();

    $validated = $request->validate([
        'rev_type' => 'required|in:مطعم,كافيتريا,مسبح',
    ]);

    $type = $validated['rev_type'];

    $reservations = \App\Models\ResCafReservation::where('user_id', $user->id)
        ->where('rev_type', $type)
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function ($res) {
            return [
                'name'             => $res->name,
                'rev_type'         => $res->rev_type,
                'number_of_person' => $res->number_of_person,
                'tax'              => $res->tax,
                'date_start'       => $res->date_start,
                'date_end'         => $res->date_end,
                'reserved_at'      => $res->created_at->timezone('Asia/Damascus')->toDateTimeString(),
            ];
        });

    return response()->json([
        'status'       => 'success',
        'reservations' => $reservations,
    ]);
}

}
