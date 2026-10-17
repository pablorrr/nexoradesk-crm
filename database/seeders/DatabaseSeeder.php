<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Company;
use App\Models\Contact;
use App\Models\Deal;
use App\Models\DealStage;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::transaction(function () {
            /*
             * 1. Usuwamy poprzednie dane testowe.
             *
             * UWAGA:
             * Ten seeder jest przeznaczony do kontrolowanego
             * środowiska testowego. Usuwa istniejące dane CRM
             * i użytkowników.
             */

            Activity::query()->delete();

            Task::withTrashed()->forceDelete();
            Deal::withTrashed()->forceDelete();
            Contact::withTrashed()->forceDelete();
            Company::withTrashed()->forceDelete();

            User::query()->delete();

            /*
             * 2. Przygotowujemy etapy sprzedaży.
             */

            $this->call([
                DealStageSeeder::class,
            ]);

            $stages = DealStage::query()->get();

            if ($stages->isEmpty()) {
                throw new RuntimeException(
                    'Brak etapów sprzedaży. Sprawdź DealStageSeeder.'
                );
            }

            $defaultStage = $stages->firstWhere('name', 'Lead')
                ?? $stages->first();

            /*
             * 3. Tworzymy dokładnie trzech użytkowników.
             */

            $admin = User::factory()->create([
                'name' => 'Admin CRM',
                'email' => 'admin@crm.test',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'manager_id' => null,
            ]);

            $manager = User::factory()->create([
                'name' => 'Manager CRM',
                'email' => 'manager@crm.test',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'manager_id' => null,
            ]);

            $employee = User::factory()->create([
                'name' => 'Employee CRM',
                'email' => 'employee@crm.test',
                'password' => Hash::make('password'),
                'role' => 'employee',
                'manager_id' => $manager->id,
            ]);

            /*
             * 4. Tworzymy dane CRM.
             *
             * Każdy użytkownik otrzymuje:
             * - jedną firmę,
             * - jeden kontakt,
             * - jeden deal,
             * - jedno zadanie.
             */

            foreach ([$admin, $manager, $employee] as $user) {
                // Firma użytkownika.
                $company = Company::factory()->create([
                    'user_id' => $user->id,
                ]);

                // Kontakt przypisany do firmy i użytkownika.
                $contact = Contact::factory()->create([
                    'user_id' => $user->id,
                    'company_id' => $company->id,
                ]);

                // Deal przypisany do firmy, kontaktu i użytkownika.
                $deal = Deal::factory()->create([
                    'user_id' => $user->id,
                    'company_id' => $company->id,
                    'contact_id' => $contact->id,
                    'deal_stage_id' => $defaultStage->id,
                    'is_won' => false,
                    'is_lost' => false,
                    'actual_close_date' => null,
                ]);

                // Zadanie z kompletem powiązań.
                Task::factory()->create([
                    'user_id' => $user->id,
                    'created_by' => $user->id,
                    'company_id' => $company->id,
                    'contact_id' => $contact->id,
                    'deal_id' => $deal->id,
                ]);
            }

            /*
             * 5. Tworzymy aktywności dla utworzonych rekordów.
             */

            $this->call([
                ActivitySeeder::class,
            ]);

            /*
             * 6. Informacja o utworzonych danych.
             */

            $this->command?->info(
                'Seedowanie zakończone. Utworzono 3 użytkowników, '
                . '3 firmy, 3 kontakty, 3 deale i 3 zadania.'
            );
        });
    }
}
