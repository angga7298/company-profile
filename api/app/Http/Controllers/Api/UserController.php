<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    use ApiResponse;

    // GET /api/admin/users — list semua admin
    public function index()
    {
        $users = User::select('id', 'name', 'email', 'avatar', 'created_at')
            ->latest()
            ->get();

        return $this->success($users);
    }

    // GET /api/admin/users/me — profile sendiri
    public function me(Request $request)
    {
        return $this->success($request->user());
    }

    // GET /api/admin/users/{id} — detail user by id
    public function show(string $id)
    {
        $user = User::select('id', 'name', 'email', 'avatar', 'created_at')->find($id);

        if (!$user) return $this->error('User not found', 404);

        return $this->success($user);
    }

    // POST /api/admin/users — tambah admin baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return $this->success(
            $user->only('id', 'name', 'email', 'created_at'),
            'Admin berhasil ditambahkan',
            201
        );
    }

    // PUT /api/admin/users/{id} — update user by id
    public function update(UpdateUserRequest $request, string $id)
    {
        $user = User::find($id);

        if (!$user) return $this->error('User not found', 404);

        $data = $request->validated();

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        if ($request->hasFile('avatar')) {
            if ($user->avatar) Storage::disk('public')->delete($user->avatar);
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        unset($data['password_confirmation']);
        $user->update($data);

        return $this->success($user->fresh(), 'Admin berhasil diupdate');
    }

    // DELETE /api/admin/users/{id} — hapus admin
    public function destroy(Request $request, string $id)
    {
        $user = User::find($id);

        if (!$user) return $this->error('User not found', 404);

        // Cegah hapus diri sendiri
        if ($user->id === $request->user()->id) {
            return $this->error('Tidak bisa menghapus akun sendiri', 403);
        }

        if ($user->avatar) Storage::disk('public')->delete($user->avatar);

        $user->delete();

        return $this->success(null, 'Admin berhasil dihapus');
    }
}