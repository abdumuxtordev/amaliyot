<?php

namespace App\Http\Controllers\Api;

use App\Services\Api\GuruhService;

class GuruhController extends AbstractController
{
    public function __construct(GuruhService $service)
    {
        $this->service = $service;
    }
}