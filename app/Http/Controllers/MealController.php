<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MealController extends Controller
{


   public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'room_number'      => 'required|string',
        'order_number'     => 'required|string',
        'number_of_person' => 'required|integer',
        'amount'           => 'required|numeric',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'message' => 'Validation errors',
            'errors'  => $validator->errors()
        ], 422);
    }

    $user = auth()->user();

    // التحقق من كفاية الرصيد
    if ($request->amount > $user->balance) {
        return response()->json([
            'message' => 'الرصيد غير كافٍ، العملية مرفوضة.',
            'status'  => 'fail'
        ], 400); 
    }

    // خصم الرصيد
    $user->balance -= $request->amount;
    $user->save();

    // إنشاء طلب الوجبة
    $user->reverseMeals()->create([
        'name'             => $user->name,
        'room_number'      => $request->room_number,
        'order_number'     => $request->order_number,
        'number_of_person' => $request->number_of_person,
        'amount'           => $request->amount,
    ]);

    return response()->json([
        'message' => 'تم إنشاء طلب الوجبة بنجاح، وخصم المبلغ من رصيدك.',
        'status'  => 'success',
        'balance'  => $user->balance,
        ], 201);
}

}
