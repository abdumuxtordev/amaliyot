<?php

namespace App\Http\Controllers\Api;

use App\Services\Api\ScienceService;

class ScienceController extends AbstractController
{
    public function __construct(ScienceService $service)
    {
        $this->service = $service;
    }
}