<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\StoreManagerRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $currentUser = $request->user();

        if ($currentUser->isAdmin()) {
            $users = User::where('created_by_id', $currentUser->id)
                ->where('role', 'manager')
                ->latest()
                ->get();
        } elseif ($currentUser->isManager()) {
            $users = User::where('created_by_id', $currentUser->id)
                ->where('role', 'employee')
                ->latest()
                ->get();
        } else {
            return response()->json([
                'users' => [],
            ]);
        }

        return response()->json([
            'users' => $users->map(fn (User $user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'created_at' => $user->created_at,
            ]),
        ]);
    }

    public function storeManager(StoreManagerRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $user = new User();
        $user->name = trim($validated['first_name'] . ' ' . $validated['last_name']);
        $user->email = $validated['email'];
        $user->password = $validated['password'];
        $user->role = 'manager';
        $user->manager_id = null;
        $user->created_by_id = $request->user()->id;
        $user->save();

        return response()->json([
            'message' => 'Manager account created successfully.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'manager_id' => $user->manager_id,
            ],
        ], 201);
    }

    public function storeEmployee(StoreEmployeeRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $user = new User();
        $user->name = trim($validated['first_name'] . ' ' . $validated['last_name']);
        $user->email = $validated['email'];
        $user->password = $validated['password'];
        $user->role = 'employee';
        $user->manager_id = $request->user()->id;
        $user->created_by_id = $request->user()->id;
        $user->save();

        return response()->json([
            'message' => 'Employee account created successfully.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'manager_id' => $user->manager_id,
            ],
        ], 201);
    }
}
