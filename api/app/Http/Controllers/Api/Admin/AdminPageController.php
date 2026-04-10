<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PageRequest;
use App\Models\Page;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminPageController extends Controller
{
    use ApiResponse;

    public function index()
    {
        return $this->success(Page::latest()->get());
    }

    public function store(PageRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['title']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('pages', 'public');
        }

        $page = Page::create($data);
        return $this->success($page, 'Halaman berhasil dibuat', 201);
    }

    public function update(PageRequest $request, int $id)
    {
        $page = Page::find($id);
        if (!$page) return $this->error('Page not found', 404);

        $data = $request->validated();
        $data['slug'] = Str::slug($data['title']);

        if ($request->hasFile('image')) {
            if ($page->image) Storage::disk('public')->delete($page->image);
            $data['image'] = $request->file('image')->store('pages', 'public');
        }

        $page->update($data);
        return $this->success($page, 'Halaman berhasil diupdate');
    }

    public function destroy(int $id)
    {
        $page = Page::find($id);
        if (!$page) return $this->error('Page not found', 404);

        if ($page->image) Storage::disk('public')->delete($page->image);

        $page->delete();
        return $this->success(null, 'Halaman berhasil dihapus');
    }
}