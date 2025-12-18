<?php

namespace App\Http\Resources;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GroupStudentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
       $data=parent::toArray($request);
       $data['student']=Student::find($this->student_id);
       return $data;
    }
}