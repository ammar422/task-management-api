<?php

namespace Modules\Users\Services;

use App\Http\Helpers\ApiResponse;
use Illuminate\Support\Facades\Auth;
use Modules\Users\Transformers\UserResource;

class AuthService
{
    public function login(array $credentials)
    {
        if (!$token = auth('api')->attempt($credentials)) {
            return ApiResponse::unauthorized('Invalid email or password');
        }
        return ApiResponse::success('Login successful', [
            'access_token' => $token,
            'token_type' => 'bearer',
            'data' => new UserResource(auth('api')->user())
        ]);
    }

    public function me()
    {
        return ApiResponse::success('User data', Auth::user());
    }

    public function logout()
    {
        Auth::logout();
        return ApiResponse::success('Successfully logged out');
    }

    public function refresh()
    {
        return ApiResponse::success('Token refreshed', [
            'access_token' => Auth::refresh(),
            'token_type' => 'bearer',
        ]);
    }
}
