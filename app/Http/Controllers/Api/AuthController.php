<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Issue a Sanctum API token.
     */
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        if (!$user->is_active) {
            return response()->json([
                'message' => 'Your account has been deactivated. Please contact admin.',
            ], 403);
        }

        // Revoke old tokens for this device
        $user->tokens()->where('name', 'api')->delete();

        $token = $user->createToken('api', $this->abilitiesFor($user->role));

        return response()->json([
            'token'      => $token->plainTextToken,
            'token_type' => 'Bearer',
            'user'       => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'role'  => $user->role,
                'phone' => $user->phone,
                'city'  => $user->city,
            ],
        ]);
    }

    /**
     * Revoke the current token.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully.',
        ]);
    }

    /**
     * Return authenticated user profile.
     */
    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'id'         => $request->user()->id,
            'name'       => $request->user()->name,
            'email'      => $request->user()->email,
            'role'       => $request->user()->role,
            'phone'      => $request->user()->phone,
            'city'       => $request->user()->city,
            'address'    => $request->user()->address,
            'is_active'  => $request->user()->is_active,
            'created_at' => $request->user()->created_at,
        ]);
    }

    /**
     * Map roles to Sanctum token abilities.
     */
    protected function abilitiesFor(string $role): array
    {
        return match ($role) {
            'admin' => ['*'],
            'agent' => [
                'shipments:read',
                'shipments:update-status',
            ],
            default => [
                'shipments:read',
                'tracking:read',
            ],
        };
    }
}