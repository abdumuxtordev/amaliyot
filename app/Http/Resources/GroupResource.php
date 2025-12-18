<?php

namespace App\Http\Resources;

use App\Models\GroupStudent;
use App\Models\Science;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Traits\Status;

class GroupResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $data= parent::toArray($request);
        $data['teacher']=Teacher::find($this->teacher_id);
        $data['science']=Science::find($this->science_id);
        $data['waitStudents']=Student::where('status', Status::$newstudent)->get();
        $data['students']=GroupStudentResource::collection(GroupStudent::where('group_id',$this->id)->get());
        return $data;
    }
}