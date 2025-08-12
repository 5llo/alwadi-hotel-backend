<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdvController extends Controller
{

public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'title'       => 'required|string|max:255',
        'description' => 'required|string',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 'error',
            'errors' => $validator->errors()
        ], 422);
    }

    Advertisement::create([
        'title'       => $request->title,
        'description' => $request->description,
    ]);


    $users = User::where('role', '!=', 'admin')->get();

    foreach ($users as $user) {
        Notification::create([
            'user_id' => $user->id,
            'title'   => 'إعلان جديد',
            'desc'    => $request->description,
        ]);
    }

    return response()->json([
        'status'  => 'success',
        'message' => 'تم إضافة الإعلان بنجاح'
    ], 201);
}
}
