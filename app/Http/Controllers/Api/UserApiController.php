<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserApiController extends Controller
{
    private array $kolom = ['id', 'name', 'email', 'phone', 'address', 'role'];

    // GET /api/users
    public function index()
    {
        return response()->json([
            'success' => true,
            'message' => 'Data user berhasil diambil.',
            'data'    => User::orderBy('id')->get($this->kolom),
        ]);
    }

    // GET /api/users/{id}
    public function show($id)
    {
        $user = User::find($id, $this->kolom);

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User tidak ditemukan.'], 404);
        }

        return response()->json(['success' => true, 'data' => $user]);
    }

    // POST /api/users
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'phone'    => 'nullable|string|max:30',
            'address'  => 'nullable|string',
            'role'     => 'required|in:admin,user',
        ]);

        $user = new User();
        $user->name     = $data['name'];
        $user->email    = $data['email'];
        $user->password = Hash::make($data['password']);
        $user->phone    = $data['phone'] ?? null;
        $user->address  = $data['address'] ?? null;
        $user->role     = $data['role'];
        $user->save();

        return response()->json(['success' => true, 'message' => 'User berhasil ditambahkan.'], 201);
    }

    // PUT /api/users/{id}
    public function update(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User tidak ditemukan.'], 404);
        }

        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6',
            'phone'    => 'nullable|string|max:30',
            'address'  => 'nullable|string',
            'role'     => 'required|in:admin,user',
        ]);

        $user->name    = $data['name'];
        $user->email   = $data['email'];
        $user->phone   = $data['phone'] ?? null;
        $user->address = $data['address'] ?? null;
        $user->role    = $data['role'];

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return response()->json(['success' => true, 'message' => 'User berhasil diubah.']);
    }

    // DELETE /api/users/{id}
    public function destroy(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User tidak ditemukan.'], 404);
        }

        if ($user->id === $request->user()->id) {
            return response()->json(['success' => false, 'message' => 'Tidak bisa menghapus akun sendiri.'], 403);
        }

        $user->tokens()->delete();
        $user->delete();

        return response()->json(['success' => true, 'message' => 'User berhasil dihapus.']);
    }
}