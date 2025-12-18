<?php

namespace App\Http\Controllers\Api;

use App\Services\Api\GroupService;

class GroupController extends AbstractController
{
    public function __construct(GroupService $service)
    {
        $this->service = $service;
    }
}