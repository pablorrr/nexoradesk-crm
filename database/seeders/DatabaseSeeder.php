<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Contact;
use App\Models\Deal;
use App\Models\DealStage;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Użytkownicy CRM
        $users = User::factory(5)->create();

        // Etapy sprzedaży
        $this->call([
            DealStageSeeder::class,
        ]);

        $stages = DealStage::all();

        // Dane CRM przypisane do konkretnych użytkowników
        foreach ($users as $user) {

            // Firmy użytkownika
            $companies = Company::factory(3)->create([
                'user_id' => $user->id,
            ]);

            // Kontakty przypisane do firm użytkownika
            foreach ($companies as $company) {
                Contact::factory(2)->create([
                    'user_id' => $user->id,
                    'company_id' => $company->id,
                ]);
            }

            // Kontakty użytkownika
            $contacts = Contact::where('user_id', $user->id)->get();

            // Deale przypisane do firm, kontaktów i etapów
            foreach ($companies as $company) {
                $companyContacts = $contacts
                    ->where('company_id', $company->id)
                    ->values();

                Deal::factory(3)->create([
                    'user_id' => $user->id,
                    'company_id' => $company->id,
                    'contact_id' => $companyContacts->isNotEmpty()
                        ? $companyContacts->random()->id
                        : null,
                    'deal_stage_id' => $stages->random()->id,
                ]);
            }

            // Taski użytkownika
            Task::factory(5)->create([
                'user_id' => $user->id,
                'created_by' => $user->id,
            ]);
        }
        $this->call([
            ActivitySeeder::class,
        ]);
    }
}
