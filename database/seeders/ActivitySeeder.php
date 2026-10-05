<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Company;
use App\Models\Contact;
use App\Models\Deal;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $users = User::all();

        foreach ($users as $user) {

            // Activities for user's companies
            $companies = Company::where('user_id', $user->id)->get();

            foreach ($companies as $company) {
                Activity::create([
                    'user_id' => $user->id,
                    'subject_type' => $company->getMorphClass(),
                    'subject_id' => $company->id,
                    'action' => 'created',
                    'description' => "Company {$company->name} was created.",
                    'old_value' => null,
                    'new_value' => null,
                ]);
            }

            // Activities for user's contacts
            $contacts = Contact::where('user_id', $user->id)->get();

            foreach ($contacts as $contact) {
                Activity::create([
                    'user_id' => $user->id,
                    'subject_type' => $contact->getMorphClass(),
                    'subject_id' => $contact->id,
                    'action' => 'created',
                    'description' => 'Contact was created.',
                    'old_value' => null,
                    'new_value' => null,
                ]);
            }

            // Activities for user's deals
            $deals = Deal::where('user_id', $user->id)->get();

            foreach ($deals as $deal) {
                Activity::create([
                    'user_id' => $user->id,
                    'subject_type' => $deal->getMorphClass(),
                    'subject_id' => $deal->id,
                    'action' => 'created',
                    'description' => "Deal {$deal->name} was created.",
                    'old_value' => null,
                    'new_value' => null,
                ]);

                // Example stage change activity
                Activity::create([
                    'user_id' => $user->id,
                    'subject_type' => $deal->getMorphClass(),
                    'subject_id' => $deal->id,
                    'action' => 'stage_changed',
                    'description' => "Deal {$deal->name} stage was changed.",
                    'old_value' => 'New',
                    'new_value' => 'Qualified',
                ]);
            }

            // Activities for user's tasks
            $tasks = Task::where('user_id', $user->id)->get();

            foreach ($tasks as $task) {
                Activity::create([
                    'user_id' => $user->id,
                    'subject_type' => $task->getMorphClass(),
                    'subject_id' => $task->id,
                    'action' => 'created',
                    'description' => "Task {$task->title} was created.",
                    'old_value' => null,
                    'new_value' => null,
                ]);
            }
        }
    }
}
