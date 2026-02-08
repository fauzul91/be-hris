<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginUserRequest;
use App\Http\Requests\RegisterUserRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    use ApiResponse;
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function register(RegisterUserRequest $request)
    {
        $data = $request->validated();
        [$user, $token] = $this->authService->register($data);

        return $this->successResponse([
            'user' => new UserResource($user),
            'token' => $token
        ], 'User berhasil didaftarkan', 201);
    }

    public function login(LoginUserRequest $request)
    {
        $data = $request->validated();
        [$user, $token] = $this->authService->login($data);

        return $this->successResponse([
            'user' => new UserResource($user),
            'token' => $token
        ], 'Berhasil login');
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        if ($user) {
            $user->currentAccessToken()->delete();
            $cookie = cookie()->forget('auth_token');
            return response()->json([
                'status' => 'success',
                'message' => 'Berhasil logout'
            ])->withCookie($cookie);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Token tidak valid atau session telah berakhir'
        ], 401);
    }
}
