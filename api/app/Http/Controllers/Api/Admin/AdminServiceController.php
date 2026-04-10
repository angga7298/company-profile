<?php


namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServiceRequest;
use App\Models\Service;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Storage;

class AdminServiceController extends Controller
{
    use ApiResponse;

    public function index()
    {
        return $this->success(Service::latest()->get());
    }

    public function store(ServiceRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('icon')) {
            $data['icon'] = $request->file('icon')->store('services', 'public');
        }

        $service = Service::create($data);
        return $this->success($service, 'Layanan berhasil dibuat', 201);
    }

    public function update(ServiceRequest $request, int $id)
    {
        $service = Service::find($id);
        if (!$service) return $this->error('Service not found', 404);

        $data = $request->validated();

        if ($request->hasFile('icon')) {
            if ($service->icon) Storage::disk('public')->delete($service->icon);
            $data['icon'] = $request->file('icon')->store('services', 'public');
        }

        $service->update($data);
        return $this->success($service, 'Layanan berhasil diupdate');
    }

    public function destroy(int $id)
    {
        $service = Service::find($id);
        if (!$service) return $this->error('Service not found', 404);

        if ($service->icon) Storage::disk('public')->delete($service->icon);

        $service->delete();
        return $this->success(null, 'Layanan berhasil dihapus');
    }
}