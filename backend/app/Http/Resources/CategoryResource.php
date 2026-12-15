<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            // chỉ xuất hiện ở bản ghi đã xóa mềm
            'deleted_at' => $this->when($this->deleted_at !== null, $this->deleted_at),
            'name' => $this->name,
            'slug' => $this->slug,
            'image' => $this->image,
            'description' => $this->description,
            'children' => CategoryResource::collection(
                $this->whenLoaded('children')
            ),
        ];
    }
}
