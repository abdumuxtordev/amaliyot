<?php

namespace App\Services\Api;

use App\Fields\Store\TextField;
use App\Http\Resources\GroupStudentResource;
use App\Models\Group;
use App\Models\GroupStudent;
use App\Models\Student;
use App\Traits\Status;
use Exception;

class GroupStudentService extends AbstractService
{
    protected $model = GroupStudent::class;
    protected $resource = GroupStudentResource::class;
    protected $columns = ['clinic_id', 'group_id', 'student_id'];
    protected $menu = 'GroupStudents';
    protected $isClinic = true;

    public function storeFields()
    {
        return [
            TextField::make('clinic_id')->setRules('nullable'),
            TextField::make('group_id')->setRules('required'),
        TextField::make('student_id')->setRules('required|array'),
        ];
    }

    public function updateFields()
    {
        return [
            TextField::make('clinic_id')->setRules('nullable'),
            TextField::make('group_id')->setRules('required'),
        TextField::make('student_id')->setRules('required'),
        ];
    }






      public function store(array $data)
    {
        try {
            if (!$this->hasPermission('create')){
                return [
                    'status' => false,
                    'code' => 403,
                    'message' => 'Root access is not allowed ',
                    'data' => null
                ];
            }
            $validator = $this->dataValidator($data, $this->storeFields());

            if ($validator['status']) {
                return [
                    'status' => false,
                    'code' => 422,
                    'message' => 'Validator error',
                    'errors' => $validator['validator']
                ];
            }

            $data = $validator['data'];
            $data['clinic_id'] = auth()->user()->clinic_id;
            $object = Group::find($data['group_id']);
            $object->students()->attach($data['students']); 
            
           
            

            $object->save();


            foreach($data['students']as $id){
                $student=Student::find($id);
                $student->status=Status::$oqimoqda;
                $student->save();
            }

            return [
                'status' => true,
                'code' => 200,
                'message' => 'Success',
                'data' => new $this->resource($object)
            ];


        }catch (Exception $e){
            return [
                'status' => false,
                'code' => $e->getCode(),
                'message' => $e->getMessage(),
                'data' => null
            ];
        }

    }
}