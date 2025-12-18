<?php

namespace App\Http\Controllers\Api;

use App\Services\Api\StudentService;

class StudentController extends AbstractController
{
    public function __construct(StudentService $service)
    {
        $this->service = $service;
    }
}