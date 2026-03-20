<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudentRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $studentId = $this->route('student')?->id;
        $userId = $this->route('student')?->user_id;

        return [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $userId,
            'password' => 'nullable|string|min:8',
            'phone' => 'nullable|string|max:20',
            'student_id' => 'required|string|unique:students,student_id,' . $studentId,
            'course' => 'required|string|max:255',
            'year' => 'required|string|max:50',
            'date_of_birth' => 'required|date',
            'address' => 'required|string',
            'emergency_contact_name' => 'required|string|max:255',
            'emergency_contact_phone' => 'required|string|max:20',
            'id_card_number' => 'required|string|unique:students,id_card_number,' . $studentId,
            'status' => 'required|in:active,inactive,graduated',
        ];
    }
}
