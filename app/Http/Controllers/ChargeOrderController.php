<?php

namespace App\Http\Controllers;

use App\Models\ChargeOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ChargeOrderController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'process_number' => 'required|string',
            'process_type'   => 'required|in:الفؤاد,بنك بيمو',
            'amount'         => 'required|numeric|min:0.01',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation errors',
                'errors'  => $validator->errors()
            ], 422);
        }

        $user = auth()->user();

        // 2. إنشاء طلب الشحن
        $order = ChargeOrder::create([
            'user_id'        => $user->id,
            'process_number' => $request->process_number,
            'process_type'   => $request->process_type,
            'amount'         => $request->amount,
            'status'         => 'unconfirm',
        ]);

        return response()->json([
            'message' => 'تم إنشاء طلب شحن الرصيد بنجاح.',
            'status'  => 'success'
        ], 201);
    }
}
