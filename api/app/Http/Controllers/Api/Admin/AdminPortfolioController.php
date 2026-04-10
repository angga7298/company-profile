<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PortfolioRequest;
use App\Models\Portfolio;
use App\Models\PortfolioImage;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Storage;

class AdminPortfolioController extends Controller
{
    use ApiResponse;

    public function index()
    {
        return $this->success(Portfolio::with('images')->latest()->get());
    }

    public function store(PortfolioRequest $request)
    {
        $data = $request->validated();
        $portfolio = Portfolio::create($data);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('portfolios', 'public');
                PortfolioImage::create([
                    'portfolio_id' => $portfolio->id,
                    'image'        => $path,
                ]);
            }
        }

        return $this->success($portfolio->load('images'), 'Portfolio berhasil dibuat', 201);
    }

    public function update(PortfolioRequest $request, int $id)
    {
        $portfolio = Portfolio::find($id);
        if (!$portfolio) return $this->error('Portfolio not found', 404);

        $portfolio->update($request->validated());

        if ($request->hasFile('images')) {
            // Hapus gambar lama
            foreach ($portfolio->images as $img) {
                Storage::disk('public')->delete($img->image);
                $img->delete();
            }
            // Upload gambar baru
            foreach ($request->file('images') as $file) {
                $path = $file->store('portfolios', 'public');
                PortfolioImage::create([
                    'portfolio_id' => $portfolio->id,
                    'image'        => $path,
                ]);
            }
        }

        return $this->success($portfolio->load('images'), 'Portfolio berhasil diupdate');
    }

    public function destroy(int $id)
    {
        $portfolio = Portfolio::with('images')->find($id);
        if (!$portfolio) return $this->error('Portfolio not found', 404);

        foreach ($portfolio->images as $img) {
            Storage::disk('public')->delete($img->image);
        }

        $portfolio->delete();
        return $this->success(null, 'Portfolio berhasil dihapus');
    }
}