<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        return [
            'id'      => $this->id,
            'message' => $this->message,
            'status'  => $this->status,
            'image'   => $this->image ? asset('storage/'.$this->image->path) : null,
            'user' => [
                'id'   => $this->user->id,
                'name' => $this->user->name,
            ],
            'post_id' => $this->post_id,
        ];
    }
}
