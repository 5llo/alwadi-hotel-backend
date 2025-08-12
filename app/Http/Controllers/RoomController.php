<?php

namespace App\Http\Controllers;

use App\Http\Resources\RoomCollection;
use App\Models\Image;
use App\Models\Room;
use App\Models\RoomReverse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class RoomController extends Controller
{

public function index(Request $request)
{
    $rooms = Room::with('images')
                ->where('status', false)
                ->get();

 return response()->json([
    'status' => 'success',
    'rooms_by_type' => new RoomCollection($rooms),
], 200);
}




    /////this for admin:

         public function store(Request $request)
    {


        $validator = Validator::make($request->all(), [
            'room_number' => 'required|string|unique:rooms,room_number',
            'type'        => 'required|integer|in:1,2,3,4',
            'price'       => 'required|numeric|min:0',
            'location'    => 'required|string',
            'images.*'    => 'required|image|mimes:jpeg,png,jpg,gif|max:10000',
            'status'      => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation errors',
                'errors'  => $validator->errors()
            ], 422);
        }

        $room = Room::create([
            'room_number' => $request->room_number,
            'type'        => $request->type,
            'price'       => $request->price,
            'location'    => $request->location,
            'status'      => $request->status,
        ]);

        // حفظ الصور في storage وتحويل الرابط
        if ($request->hasFile('images')) {

            foreach ($request->file('images') as $file) {

                $path = $file->store('rooms', 'public');
                $room->images()->create([
                    'img_url' => '/storage/' . $path,
                ]);
            }
        }

        return response()->json([
            'message' => 'تم إنشاء الغرفة بنجاح.',
            'status'  => 'success'
        ], 201);
    }









public function indexforadmin()
{
    $rooms = Room::with(['images', 'roomReverse.user'])->latest()->get();

    return response()->json([
        'status' => 'success',
        'rooms' => $rooms->map(function ($room) {
            $reverse = $room->roomReverse()->latest()->first(); // الحصول على آخر حجز

            return [
                'id' => $room->id,
                'room_number' => $room->room_number,
                'type' => $room->type,
                'price' => $room->price,
                'location' => $room->location,
                'status' => $room->status ? 'محجوزة' : 'متاحة',
                'created_at' => $room->created_at->format('Y-m-d H:i:s'),
                'images' => $room->images->pluck('img_url'),
                'reverse_info' => $reverse ? [
                    'user_name' => $reverse->user->name, // الحصول على اسم المستخدم
                    'status-of-rev' => $reverse->type,
                    'reserved_at' => $reverse->updated_at->format('Y-m-d H:i:s'),
                ] : null,
            ];
        }),
    ]);
}



public function update(Request $request)
{
    $validator = Validator::make($request->all(), [
        'room_id'     => 'required|exists:rooms,id',
        'room_number' => 'required|string|unique:rooms,room_number,' . $request->room_id,
        'type'        => 'required|integer|in:1,2,3,4',
        'price'       => 'required|numeric|min:0',
        'location'    => 'required|string',
        'status'      => 'required|boolean',
        'images.*'    => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10000',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'message' => 'Validation errors',
            'errors'  => $validator->errors()
        ], 422);
    }

    $room = Room::find($request->room_id);

    $room->update([
        'room_number' => $request->room_number,
        'type'        => $request->type,
        'price'       => $request->price,
        'location'    => $request->location,
        'status'      => $request->status,
    ]);
   $status =  RoomReverse::where('room_id',$request->room_id)->first();
   if($status->type =='حجز'){
    $status->type = 'none';
    $status->save();
   }

    if ($request->hasFile('images')) {
        foreach ($room->images as $img) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $img->img_url));
            $img->delete();
        }

        foreach ($request->file('images') as $file) {
            $path = $file->store('rooms', 'public');
            $room->images()->create([
                'img_url' => '/storage/' . $path,
            ]);
        }
    }

    return response()->json([
        'message' => 'تم تعديل الغرفة بنجاح.',
        'status'  => 'success'
    ]);
}




public function destroy(Request $request)
{
    $validator = Validator::make($request->all(), [
        'room_id' => 'required|exists:rooms,id',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'message' => 'Validation error',
            'errors' => $validator->errors(),
        ], 422);
    }

    $room = Room::find($request->room_id);

    // حذف الصور من التخزين
    foreach ($room->images as $image) {
        Storage::disk('public')->delete(str_replace('/storage/', '', $image->img_url));
        $image->delete();
    }

    $room->delete();

    return response()->json([
        'message' => 'تم حذف الغرفة بنجاح',
        'status' => 'success',
    ]);
}








}
