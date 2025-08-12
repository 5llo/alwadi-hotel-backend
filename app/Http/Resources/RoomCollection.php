<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class RoomCollection extends ResourceCollection
{
    public $collects = RoomResource::class;

    public function toArray($request): array
    {
        $grouped = $this->collection->groupBy('type');
        $result = [];

        foreach ([1, 2, 3, 4] as $type) {
            $result["type_{$type}"] = RoomResource::collection($grouped->get($type, collect()));
        }

        return $result;
    }
}

