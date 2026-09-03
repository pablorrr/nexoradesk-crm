<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Contact;
use App\Models\Deal;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{// TODO: Naprawić seedowanie danych CRM – poprawnie tworzyć i przypisywać Companies, Contacts oraz Deals do użytkowników.
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Użytkownicy CRM
        $users = User::factory(5)->create();

        // Etapy sprzedaży
       // $this->call([
           // DealStageSeeder::class,
       // ]);

        // Dane CRM przypisane do konkretnych użytkowników
        foreach ($users as $user) {
            $user->companies()->createMany(
                Company::factory(3)->make()->toArray()
            );

            $user->contacts()->createMany(
                Contact::factory(5)->make()->toArray()
            );

            $user->deals()->createMany(
                Deal::factory(3)->make()->toArray()
            );
        }
    }
}
