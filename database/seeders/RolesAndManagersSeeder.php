<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class RolesAndManagersSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // Pobieramy istniejącego Managera.
            $managers = User::where('role', 'manager')->get();

            if ($managers->count() !== 1) {
                throw new RuntimeException(
                    'Oczekiwano dokładnie jednego Managera. '
                    . 'Liczba znalezionych: ' . $managers->count()
                );
            }

            $manager = $managers->first();

            // Admin nie może zostać przypisany jako Employee.
            User::where('role', 'admin')
                ->update(['manager_id' => null]);

            // Przypisujemy wszystkich Employee do Managera.
            User::where('role', 'employee')
                ->update(['manager_id' => $manager->id]);

            $this->command->info(
                "Przypisano pracowników do Managera: {$manager->name}."
            );
        });
    }
}
