<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Traits\ApiResponse;

class ServiceController extends Controller
{
    use ApiResponse;

    public function index()
    {
        return $this->success(Service::all());
    }

    public function show(int $id)
    {
        $service = Service::find($id);

        if (!$service) {
            return $this->error('Service not found', 404);
        }

        return $this->success($service);
    }
}