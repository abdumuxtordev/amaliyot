<?php

namespace App\Http\Controllers\Api;

use App\Services\Api\TeacherService;

class TeacherController extends AbstractController
{
    public function __construct(TeacherService $service)
    {
        $this->service = $service;
    }
}