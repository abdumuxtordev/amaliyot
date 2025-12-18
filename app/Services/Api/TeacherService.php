<?php

namespace App\Services\Api;

use App\Fields\Store\TextField;
use App\Http\Resources\TeacherResource;
use App\Models\Teacher;

class TeacherService extends AbstractService
{
    protected $model = Teacher::class;
    protected $resource = TeacherResource::class;
    protected $columns = ['clinic_id', 'first_name', 'last_name', 'phone', 'age'];
    protected $menu = 'Teachers';
    protected $isClinic = true;

    public function storeFields()
    {
        return [
            TextField::make('clinic_id')->setRules('nullable'),
            TextField::make('first_name')->setRules('required'),
        TextField::make('last_name')->setRules('required'),
        TextField::make('phone')->setRules('required'),
        TextField::make('age')->setRules('required'),
        ];
    }

    public function updateFields()
    {
        return [
            TextField::make('clinic_id')->setRules('nullable'),
            TextField::make('first_name')->setRules('required'),
        TextField::make('last_name')->setRules('required'),
        TextField::make('phone')->setRules('required'),
        TextField::make('age')->setRules('required|integer'),
        ];
    }

}