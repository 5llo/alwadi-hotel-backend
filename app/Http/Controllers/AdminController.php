<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use App\Models\ChargeOrder;
use App\Models\ResCafReservation;
use App\Models\ReverseMeal;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    public function getStats()
    {
        $usersCount = User::count();
        $roomsCount = Room::count();
        $orderChargesCount = ChargeOrder::count();

        return response()->json([
            'status' => 'success',
            'data' => [
                'users_count' => $usersCount,
                'rooms_count' => $roomsCount,
                'order_charges_count' => $orderChargesCount,
            ]
        ], 200);
    }








    public function usersWithOrders()
    {
$users = User::where('role', '!=', 'admin')
    ->with(['roomReverses.room', 'reverseMeals', 'resCafReservations'])
    ->get();

        $result = $users->map(function ($user) {
            $orders = [];


            foreach ($user->roomReverses as $reverse) {
                $roomNumber = $reverse->room->room_number ?? 'غير معروف';
                $orders[] = "طلب حجز غرفة رقم {$roomNumber}";
            }

            foreach ($user->reverseMeals as $meal) {
                $orders[] = "طلب وجبة رقم {$meal->order_number} الغرفة {$meal->room_number}";
            }

            foreach ($user->resCafReservations as $res) {
                $type = $res->rev_type; // 'مطعم' أو 'كافيتريا' أو 'مسبح'
                $orders[] = "طلب حجز {$type} ل {$res->number_of_person} أشخاص";
            }

            return [
                'id' => $user->id,
                'name' => $user->name,
                'balance' => $user->balance, // تأكد من اسم الحقل الصحيح للرصيد
                'orders' => $orders,
            ];
        });

        return response()->json([
            'status' => 'success',
            'users' => $result,
        ], 200);
    }



  public function updateBalance(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'balance' => 'required|numeric',
        ]);

        $user = User::find($request->user_id);
        $user->balance = $request->balance;
        $user->save();

        return response()->json([
            'status' => 'success',
            'message' => "تم تحديث الرصيد للمستخدم {$user->name}",
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'balance' => $user->balance,
            ]
        ]);
    }











    public function destroy(Request $request)
{
    $validator = Validator::make($request->all(), [
        'user_id' => 'required|integer|exists:users,id',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 'error',
            'message' => 'Validation errors',
            'errors' => $validator->errors()
        ], 422);
    }

    $user = User::find($request->user_id);

    if ($user->role === 'admin') {
        return response()->json([
            'status' => 'error',
            'message' => 'Cannot delete an admin user.'
        ], 403);
    }

    $user->delete();

    return response()->json([
        'status' => 'success',
        'message' => 'User deleted successfully.'
    ]);
}




public function deleteAdvertisement(Request $request)
{
    $validator = Validator::make($request->all(), [
        'id' => 'required|integer|exists:advertisements,id',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 'error',
            'message' => 'Validation error',
            'errors' => $validator->errors()
        ], 422);
    }

    $adv = Advertisement::find($request->id);
    $adv->delete();

    return response()->json([
        'status' => 'success',
        'message' => 'Advertisement deleted successfully.'
    ]);
}





 public function getchargeorder()
    {
        $orders = ChargeOrder::with('user:id,name') // إحضار اسم المستخدم فقط
            ->orderBy('created_at', 'desc')->where('status','unconfirm')
            ->get()
            ->map(function ($order) {
                return [
                    'id'             => $order->id,
                    'user_name'      => $order->user->name,
                    'amount'         => $order->amount,
                    'process_number' => $order->process_number,
                    'process_type'   => $order->process_type,
                    'status'         => $order->status,
                    'created_at'     => $order->created_at->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'status' => 'success',
            'orders' => $orders
        ]);
    }



public function updateStatus(Request $request)
{
    $validator = Validator::make($request->all(), [
        'id'     => 'required|exists:charge_orders,id',
        'status' => 'required|string|in:مؤكد,مرفوض,unconfirm',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 'error',
            'errors' => $validator->errors(),
        ], 422);
    }

    $order = ChargeOrder::find($request->id);
    $order->status = $request->status;

if( $request->status =="مؤكد"){
      $user=  User::find($order->user_id);
       $user->balance += $order->amount;
  $user->save();
}

    $order->delete();

    return response()->json([
        'status'  => 'success',
        'message' => 'تم تحديث حالة طلب الشحن بنجاح',
    ]);
}



public function showReservation(Request $request)
{
 $validator = Validator::make($request->all(), [
      'rev_type' => 'required|in:مطعم,كافيتريا,مسبح',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 'error',
            'errors' => $validator->errors(),
        ], 422);
    }
    $reservations = ResCafReservation::where('rev_type',$request->rev_type)
        ->with('user:id,name')
        ->latest()
        ->get();

    return response()->json([
        'status' => 'success',
        'rev_type' => $request->rev_type,
        'reservations' => $reservations->map(function ($res) {
            return [
                'id' => $res->id,
                'orginalName' => $res->user->name ?? 'غير معروف',
                'nameofmakeorder' => $res->name,
                'date_start' => $res->date_start,
                'date_end' => $res->date_end,
                'number_of_person' => $res->number_of_person,
                'tax' => $res->tax,
                'created_at' => $res->created_at->format('Y-m-d H:i:s'),
            ];
        }),
    ]);
}





public function reversemeal()
{
    $meals = ReverseMeal::with('user:id,name')->latest()->get();

    return response()->json([
        'status' => 'success',
        'meals' => $meals->map(function ($meal) {
            return [
                'id' => $meal->id,
                'user_name' => $meal->user->name ?? 'غير معروف',
                'name' => $meal->name,
                'room_number' => $meal->room_number,
                'order_number' => $meal->order_number,
                'number_of_person' => $meal->number_of_person,
                'amount' => $meal->amount,
                'created_at' => $meal->created_at->format('Y-m-d H:i:s'),
            ];})
        ]);

}




}
