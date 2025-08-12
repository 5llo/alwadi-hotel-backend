<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{

public function index()
{
    $user = Auth::user();

    $notifications = Notification::where('user_id', $user->id)
        ->latest()
        ->get(['id', 'title', 'desc', 'created_at']);

    return response()->json([
        'status' => 'success',
        'notifications' => $notifications,
    ]);}
}
