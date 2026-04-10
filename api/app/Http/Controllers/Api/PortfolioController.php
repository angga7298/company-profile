<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Traits\ApiResponse;

class PortfolioController extends Controller
{
    use ApiResponse;

    public function index()
    {
        return $this->success(Portfolio::with('images')->latest()->get());
    }

    public function show(int $id)
    {
        $portfolio = Portfolio::with('images')->find($id);

        if (!$portfolio) {
            return $this->error('Portfolio not found', 404);
        }

        return $this->success($portfolio);
    }
}