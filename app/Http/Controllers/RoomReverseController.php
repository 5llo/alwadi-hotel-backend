<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomReverse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class RoomReverseController extends Controller
{


    public function index(Request $request)
    {
        $user = auth()->user();

        $reserves = RoomReverse::with('room')
                    ->where('user_id', $user->id)
                    ->get()
                    ->map(function($reserve) {
                        return [
                            'reserve_id'   => $reserve->id,
                            'room_id'      => $reserve->room->id,
                            'room_number'  => $reserve->room->room_number,
                            'type'         => $reserve->type, // حجز أو مؤكدة
                            'price'        => $reserve->room->price,
                            'reserved_at'  => $reserve->created_at->toDateTimeString(),
                        ];
                    });

        return response()->json([
            'status' => 'success',
            'reserves' => $reserves
        ], 200);
    }



















    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'room_id'   => 'required|exists:rooms,id',
            'reserve_type' => 'required|in:حجز,مؤكدة',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation errors',
                'errors'  => $validator->errors()
            ], 422);
        }

        $user = auth()->user();

        $room = Room::findOrFail($request->room_id);

        if ($request->reserve_type === 'حجز') {
            $charge = $room->price / 2;
            $reverseType = 'حجز';
        } else { // full
            $charge = $room->price;
            $reverseType = 'مؤكدة';
        }

        if ($user->balance < $charge) {
            return response()->json([
                'message' => 'الرصيد غير كافٍ.',
                'status'  => 'fail'
            ], 422);
        }

        $user->balance -= $charge;
        $user->save();

        $room->status = true;
        $room->save();

        $reserve = RoomReverse::create([
            'room_id' => $room->id,
            'user_id' => $user->id,
            'type'    => $reverseType,
            'created_at' => Carbon::now(),
        ]);

        return response()->json([
            'message'     => "تم حجز الغرفة بنجاح ({$reverseType}).",
            'reserve'     => $reserve,
            'new_balance' => $user->balance,
            'status'      => 'success'
        ], 201);
    }






     public function confirmReserve(Request $request)
    {
        $reserve = RoomReverse::where('room_id', $request->room_id)
                              ->where('user_id', auth()->id())
                              ->where('type', 'حجز')
                              ->first();

        if (!$reserve) {
            return response()->json(['message' => 'حجز غير موجود أو تم تأكيده مسبقًا.'], 404);
        }

        DB::beginTransaction();

        try {
            $reserve->update(['type' => 'مؤكدة']);

            $user = auth()->user();
            $halfPrice = $reserve->room->price / 2;

            if ($user->balance < $halfPrice) {
                return response()->json(['message' => 'رصيدك غير كافٍ لإتمام الحجز.'], 400);
            }

            $user->decrement('balance', $halfPrice);

            DB::commit();

            return response()->json([  'status'   => 'success','message' => 'تم تأكيد الحجز بنجاح.'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'حدث خطأ أثناء تأكيد الحجز.'], 500);
        }
    }







}
