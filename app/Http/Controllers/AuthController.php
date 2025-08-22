<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthRequest\LoginRequest;
use App\Http\Requests\AuthRequest\RegisterRequest;
use App\Http\Requests\AuthRequest\UpdateRequest;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;
use App\Services\AuthService;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    use ApiResponse;

    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }
    public function getAllUser()
    {
        $users = $this->authService->getAllUsers();
        if ($users->isEmpty()) {
            return $this->error("Data tidak ditemukan", 404);
        }
        return $this->success($users, "Data berhasil diambil");
    }

    public function getUser(Request $request)
    {
        $users = $this->authService->searchUserByFullname($request->fullname);

        if ($users->isEmpty()) {
            return $this->error("User tidak ditemukan", 404);
        }

        return $this->success($users, "Data user berhasil ditemukan");
    }

    public function store(RegisterRequest $request)
    {
        $user = $this->authService->register($request->validated());
        return $this->success($user, "User berhasil ditambahkan", 201);
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();

        $user = $this->authService->login($credentials);

        if (!$user) {
            return $this->error("Email atau password salah", 404);
        }
        $token = $user->createToken(
            name: 'auth-token',
            abilities: ['*'],
            expiresAt: now()->addMinutes(1440)
        )->plainTextToken;

        return $this->success(['user' => $user, 'token' => $token,], "Login berhasil", 200);
    }

    public function me()
    {
        $user = $this->authService->getAuthenticatedUser();
        if (!$user) {
            return $this->error("User tidak terautentikasi", 401);
        }
        return $this->success($user, "Data user berhasil ditemukan", 200);
    }

    public function update(UpdateRequest $request)
    {
        $user = Auth::user();
        $data = $request->validated();

        $updateduser = $this->authService->updateProfile($user->id, $data);
        return $this->success($updateduser, "Data user berhasil diupdate", 200);
    }

    public function delete()
    {
        $user = Auth::user();
        if (!$user) {
            return $this->error("User tidak ditemukan", 404);
        }
        $deleteduser = $this->authService->deleteUser($user->id);
        if (!$deleteduser) {
            return $this->error("Data user gagal dihapus", 400);
        }
        return $this->success($deleteduser, "Data user berhasil dihapus", 200);
    }

    public function restore($id)
    {
        $user = $this->authService->restoreUser($id);

        if (!$user) {
            return $this->error("User tidak ditemukan", 404);
        }

        return $this->success($user, "User berhasil direstore", 200);
    }
}
