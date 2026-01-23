<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\HasApiTokens;

/**
 * Authentication Controller
 * 
 * Handles user authentication including login and logout operations.
 * 
 * @group Authentication
 */
class AuthController extends Controller
{
    use ApiResponse;

    /**
     * User login
     * 
     * Authenticates a user with email and password, returning a token for API access.
     * 
     * @urlParam email string required The user's email address. Example: user@example.com
     * @urlParam password string required The user's password. Example: password123
     * 
     * @response 200 {
     *   "success": true,
     *   "message": "Login successful",
     *   "data": {
     *     "user": {
     *       "id": 1,
     *       "name": "Test User",
     *       "email": "user@example.com"
     *     },
     *     "token": "1|abc123...",
     *     "token_type": "Bearer"
     *   }
     * }
     * 
     * @response 401 {
     *   "success": false,
     *   "message": "Invalid credentials",
     *   "data": null
     * }
     * 
     * @response 422 {
     *   "success": false,
     *   "message": "The given data was invalid.",
     *   "data": {
     *     "errors": {
     *       "email": ["The email field is required."],
     *       "password": ["The password field is required."]
     *     }
     *   }
     * }
     */
    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $token = $user->createToken('auth-token')->plainTextToken;

            return $this->successResponse(
                'Login successful',
                [
                    'user' => new UserResource($user),
                    'token' => $token,
                    'token_type' => 'Bearer'
                ]
            );
        }

        return $this->errorResponse('Invalid credentials', null, 401);
    }

    /**
     * User logout
     * 
     * Logs out the authenticated user by revoking their current token.
     * 
     * @authenticated
     * 
     * @response 200 {
     *   "success": true,
     *   "message": "Logout successful",
     *   "data": null
     * }
     * 
     * @response 401 {
     *   "success": false,
     *   "message": "Unauthorized access",
     *   "data": null
     * }
     */
    public function logout(Request $request)
    {
        $user = Auth::guard('sanctum')->user();

        if (!$user) {
            return $this->errorResponse('not authorized', null, 401);
        }

        $token = $user->currentAccessToken();

        // If authenticated via Sanctum token, revoke current token.
        // If no current token is present (e.g. different guard), revoke all tokens.
        if ($token) {
            $token->delete();
        } elseif (method_exists($user, 'tokens')) {
            $user->tokens()->delete();
        }

        return $this->successResponse('Logout successful');
    }
}
