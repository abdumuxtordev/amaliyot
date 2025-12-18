<?php

namespace App\Services\Api;

use App\Fields\Store\TextField;
use App\Http\Resources\GuruhResource;
use App\Models\Guruh;

class GuruhService extends AbstractService
{
    protected $model = Guruh::class;
    protected $resource = GuruhResource::class;
    protected $columns = ['clinic_id', 'name', 'room', 'science_id', 'teacher_id', 'time', 'days'];
    protected $menu = 'Guruhs';
    protected $isClinic = true;

    public function storeFields()
    {
        return [
            TextField::make('clinic_id')->setRules('nullable'),
            TextField::make('name')->setRules('required'),
        TextField::make('room')->setRules('required'),
        TextField::make('science_id')->setRules('required'),
        TextField::make('teacher_id')->setRules('required'),
        TextField::make('time')->setRules('required'),
        TextField::make('days')->setRules('required'),
        ];
    }

    public function updateFields()
    {
        return [
            TextField::make('clinic_id')->setRules('nullable'),
            TextField::make('name')->setRules('required'),
        TextField::make('room')->setRules('required'),
        TextField::make('science_id')->setRules('required'),
        TextField::make('teacher_id')->setRules('required'),
        TextField::make('time')->setRules('required'),
        TextField::make('days')->setRules('required'),
        ];
    }

}