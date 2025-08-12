<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{

    public function homeData(Request $request)
    {
        $user = $request->user();

        $advs = Advertisement::latest()->get()->map(function ($adv) {
            return [
                'id'       => $adv->id,
                'title'       => $adv->title,
                'description' => $adv->description,
                'posted_at'   => $adv->created_at->toDateTimeString(),
            ];
        });

        return response()->json([
            'status'  => 'success',
            'balance' => $user->balance,
            'advs'    => $advs,
        ]);
    }




public function updateName(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 'error',
            'errors' => $validator->errors()
        ], 422);
    }

    $user = Auth::user();
    $user->name = $request->name;
    $user->save();

    return response()->json([
        'status' => 'success',
        'message' => 'تم تحديث الاسم بنجاح.',
        'name' => $user->name
    ]);}
}
