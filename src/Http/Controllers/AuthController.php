<?php

namespace Sharey1332\ApiToolkit\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Sharey1332\ApiToolkit\Facades\ApiResponse;
use Sharey1332\ApiToolkit\Http\Requests\LoginRequest;
use Sharey1332\ApiToolkit\Http\Requests\RegisterRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api')->except(['login', 'register']);
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        $userModel = config('api-toolkit.auth.user_model', \App\Models\User::class);

        $user = $userModel::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = Auth::guard('api')->login($user);

        return $this->respondWithToken($token, 'User registered successfully', 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->only('email', 'password');

        if (!$token = Auth::guard('api')->attempt($credentials)) {
            return ApiResponse::unauthorized('Invalid credentials');
        }

        return $this->respondWithToken($token, 'Login successful');
    }

    public function logout(): JsonResponse
    {
        Auth::guard('api')->logout();

        return ApiResponse::success(null, 'Successfully logged out');
    }

    public function refresh(): JsonResponse
    {
        $token = Auth::guard('api')->refresh();

        return $this->respondWithToken($token, 'Token refreshed');
    }

    public function me(): JsonResponse
    {
        return ApiResponse::success(Auth::guard('api')->user());
    }

    protected function respondWithToken(string $token, string $message = 'Success', int $code = 200): JsonResponse
    {
        return ApiResponse::success([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => Auth::guard('api')->factory()->getTTL() * 60,
        ], $message, $code);
    }
}
