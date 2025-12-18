<?php

namespace App\Services\Api;

use App\Fields\Store\TextField;
use App\Http\Resources\StudentResource;
use App\Models\Student;

class StudentService extends AbstractService
{
    protected $model = Student::class;
    protected $resource = StudentResource::class;
    protected $columns = ['clinic_id', 'first_name', 'last_name', 'phone', 'birthday', 'address', 'group_id', 'status'];
    protected $menu = 'Students';
    protected $isClinic = true;

    public function storeFields()
    {
        return [
            TextField::make('clinic_id')->setRules('nullable'),
            TextField::make('first_name')->setRules('required'),
        TextField::make('last_name')->setRules('required'),
        TextField::make('phone')->setRules('required'),
        TextField::make('birthday')->setRules('required'),
        TextField::make('address')->setRules('required'),
        TextField::make('group_id')->setRules('required'),
        TextField::make('status')->setRules('required'),
        ];
    }

    public function updateFields()
    {
        return [
            TextField::make('clinic_id')->setRules('nullable'),
            TextField::make('first_name')->setRules('required'),
        TextField::make('last_name')->setRules('required'),
        TextField::make('phone')->setRules('required'),
        TextField::make('birthday')->setRules('required'),
        TextField::make('address')->setRules('required'),
        TextField::make('group_id')->setRules('required'),
        TextField::make('status')->setRules('required'),
        ];
    }

}