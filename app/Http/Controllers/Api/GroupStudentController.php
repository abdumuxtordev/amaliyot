<?php

namespace App\Http\Controllers\Api;

use App\Services\Api\GroupStudentService;

class GroupStudentController extends AbstractController
{
    public function __construct(GroupStudentService $service)
    {
        $this->service = $service;
    }
}