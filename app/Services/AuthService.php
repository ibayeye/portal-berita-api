<?php

namespace App\Services;

use App\Repositories\Interfaces\AuthRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthService
{
    protected $authRepository;

    public function __construct(AuthRepositoryInterface $authRepository)
    {
        $this->authRepository = $authRepository;
    }

    public function getAllUsers()
    {
        return $this->authRepository->getAll();
    }

    public function searchUserByFullname($fullname)
    {
        return $this->authRepository->findByFullname($fullname);
    }

    public function register(array $data)
    {
        $data['password'] = bcrypt($data['password']);
        return $this->authRepository->create($data);
    }

    public function login(array $credentials)
    {
        $user = $this->authRepository->findByEmail($credentials['email']);

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return null;
        }
        return $user;
    }

    public function getAuthenticatedUser()
    {
        return Auth::user();
    }

    public function updateProfile($id, array $data)
    {
        return $this->authRepository->update($id, $data);
    }

    public function deleteUser($id)
    {
        return $this->authRepository->delete($id);
    }

    public function restoreUser($id)
    {
        return $this->authRepository->restore($id);
    }
}
