<?php

namespace App\Services\Api;

use App\Fields\Store\TextField;
use App\Http\Resources\ScienceResource;
use App\Models\Science;

class ScienceService extends AbstractService
{
    protected $model = Science::class;
    protected $resource = ScienceResource::class;
    protected $columns = ['clinic_id', 'name', 'duration', 'price'];
    protected $menu = 'Sciences';
    protected $isClinic = true;

    public function storeFields()
    {
        return [
            TextField::make('clinic_id')->setRules('nullable'),
            TextField::make('name')->setRules('required'),
        TextField::make('duration')->setRules('required'),
        TextField::make('price')->setRules('required'),
        ];
    }

    public function updateFields()
    {
        return [
            TextField::make('clinic_id')->setRules('nullable'),
            TextField::make('name')->setRules('required'),
        TextField::make('duration')->setRules('required'),
        TextField::make('price')->setRules('required'),
        ];
    }

}