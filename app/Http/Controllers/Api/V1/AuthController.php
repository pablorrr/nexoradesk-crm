<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    // TODO: Przed publikacją wersji Free przeprowadzić research konkurencyjnych CRM.

    /**
     * Rejestracja użytkownika w aplikacji przeglądarkowej.
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = $this->createUser($request->validated());

        Auth::login($user);
        $request->session()->regenerate();

        return response()->json([
            'data' => [
                'user' => $this->userData($user),
            ],
        ], 201);
    }

    /**
     * Logowanie użytkownika w aplikacji przeglądarkowej.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $validated = $request->validated();

        if (!Auth::attempt([
            'email' => $validated['email'],
            'password' => $validated['password'],
        ])) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $request->session()->regenerate();

        return response()->json([
            'data' => [
                'user' => $this->userData(Auth::user()),
            ],
        ]);
    }

    /**
     * Rejestracja użytkownika i wydanie tokenu Bearer.
     */
    public function registerToken(RegisterRequest $request): JsonResponse
    {
        $user = $this->createUser($request->validated());

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'data' => [
                'user' => $this->userData($user),
                'token' => $token,
            ],
        ], 201);
    }

    /**
     * Logowanie i wydanie tokenu Bearer.
     */
    public function loginToken(LoginRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'data' => [
                'user' => $this->userData($user),
                'token' => $token,
            ],
        ]);
    }

    /**
     * Wylogowanie użytkownika.
     */
    public function logout(Request $request): JsonResponse
    {
        $token = $request->user()->currentAccessToken();

        if ($token instanceof PersonalAccessToken) {
            // Wylogowanie klienta korzystającego z tokenu Bearer.
            $token->delete();
        } else {
            // Wylogowanie użytkownika korzystającego z sesji.
            Auth::guard('web')->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return response()->json([
            'message' => 'Logged out successfully',
        ]);
    }

    /**
     * Pobranie danych zalogowanego użytkownika.
     */
    public function user(Request $request): JsonResponse
    {
        return response()->json([
            'data' => [
                'user' => $this->userData($request->user()),
            ],
        ]);
    }

    /**
     * Utworzenie nowego użytkownika.
     */
    private function createUser(array $validated): User
    {
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $user->role = 'employee';
        $user->save();

        return $user;
    }

    /**
     * Dane użytkownika zwracane przez API.
     */
    private function userData(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'manager_id' => $user->manager_id,
        ];
    }
}
