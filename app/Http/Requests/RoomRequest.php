<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RoomRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $roomId = $this->route('room')?->id;

        return [
            'block_id' => 'required|exists:blocks,id',
            'room_number' => 'required|string|max:50',
            'capacity' => 'required|integer|min:1|max:6',
            'status' => 'required|in:available,occupied,maintenance,reserved',
            'rent_per_month' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'has_bathroom' => 'boolean',
            'has_kitchen' => 'boolean',
            'has_ac' => 'boolean',
            'has_wifi' => 'boolean',
        ];
    }
}
