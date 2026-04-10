<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Traits\ApiResponse;

class PageController extends Controller
{
    use ApiResponse;

    public function index()
    {
        return $this->success(Page::all());
    }

    public function show(string $slug)
    {
        $page = Page::where('slug', $slug)->first();

        if (!$page) {
            return $this->error('Page not found', 404);
        }

        return $this->success($page);
    }
}