<?php

namespace Database\Seeders;

use App\Models\Institution;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        $institutions = Institution::all();
        $roles = ['expert', 'validator', 'reader'];

        foreach ($institutions as $institution) {
            foreach ($roles as $index => $role) {
                $slug = Str::slug($institution->code);
                $email = "{$role}.{$slug}@sirgre-ac.ceeac.org";

                $user = User::updateOrCreate(
                    ['email' => $email],
                    [
                        'institution_id' => $institution->id,
                        'name' => ucfirst($role) . " {$institution->short_name}",
                        'password' => Hash::make('password123'),
                        'position' => ucfirst($role),
                        'account_type' => 'human',
                        'locale' => 'fr',
                        'is_active' => true,
                        'email_verified_at' => now(),
                    ]
                );

                if (! $user->hasRole($role)) {
                    $user->assignRole($role);
                }
            }
        }

        $this->command->info('Utilisateurs additionnels créés et rôles assignés.');
    }
}
