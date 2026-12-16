<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\Uninstaller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Throwable;

class UninstallController extends Controller
{
    public function destroy(
        Request $request,
        Uninstaller $uninstaller
    ): JsonResponse {
        $user = $request->user();

        // Użytkownik musi być administratorem.
        if (!$user || !$user->isAdmin()) {
            return response()->json([
                'message' => 'Brak uprawnień do odinstalowania CRM.',
            ], 403);
        }

        $validated = $request->validate([
            'password' => ['required', 'string'],
            'confirmation' => [
                'required',
                'string',
                'in:ODINSTALUJ CRM',
            ],
        ]);

        try {
            // W systemie musi istnieć dokładnie jedno konto administratora.
            $adminsCount = DB::table('users')
                ->where('role', 'admin')
                ->count();

            if ($adminsCount !== 1) {
                return response()->json([
                    'message' => 'Nieprawidłowy stan kont administratorów. Deinstalacja została zablokowana.',
                ], 403);
            }

            // Pobranie aktualnych danych administratora z bazy.
            $admin = DB::table('users')
                ->where('id', $user->id)
                ->where('role', 'admin')
                ->first();

            if (!$admin) {
                return response()->json([
                    'message' => 'Nie znaleziono konta głównego administratora.',
                ], 403);
            }

            // Ponowne potwierdzenie hasła administratora.
            if (!Hash::check($validated['password'], $admin->password)) {
                return response()->json([
                    'message' => 'Podane hasło jest nieprawidłowe.',
                ], 422);
            }

            $uninstaller->uninstall();

            return response()->json([
                'message' => 'CRM został odinstalowany.',
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => 'Nie udało się odinstalować CRM.',
            ], 500);
        }
    }
}
