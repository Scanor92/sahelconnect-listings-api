<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            // Utilisateurs normaux
            [
                'id' => Str::uuid(),
                'name' => 'Amadou Diallo',
                'email' => 'amadou.diallo@example.com',
                'phone' => '+227 90 12 34 56',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'email_verified_at' => now(),
            ],
            [
                'id' => Str::uuid(),
                'name' => 'Fatima Moussa',
                'email' => 'fatima.moussa@example.com',
                'phone' => '+227 91 23 45 67',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'email_verified_at' => now(),
            ],
            [
                'id' => Str::uuid(),
                'name' => 'Ibrahim Hassan',
                'email' => 'ibrahim.hassan@example.com',
                'phone' => '+227 92 34 56 78',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'email_verified_at' => now(),
            ],

            // Dealers
            [
                'id' => Str::uuid(),
                'name' => 'Auto Niger SARL',
                'email' => 'contact@autoniger.ne',
                'phone' => '+227 20 73 45 67',
                'password' => Hash::make('dealer123'),
                'role' => 'dealer',
                'email_verified_at' => now(),
            ],
            [
                'id' => Str::uuid(),
                'name' => 'Sahel Motors',
                'email' => 'info@sahelmotors.com',
                'phone' => '+227 20 73 89 01',
                'password' => Hash::make('dealer123'),
                'role' => 'dealer',
                'email_verified_at' => now(),
            ],

            // Administrateur
            [
                'id' => Str::uuid(),
                'name' => 'Admin SahelConnect',
                'email' => 'admin@sahelconnect.com',
                'phone' => '+227 20 12 34 56',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ],
        ];

        foreach ($users as $userData) {
            User::create($userData);
        }

        $this->command->info('✅ ' . count($users) . ' utilisateurs créés avec succès!');
        $this->command->info('');
        $this->command->info('📧 Comptes de test :');
        $this->command->info('   Utilisateur: amadou.diallo@example.com / password123');
        $this->command->info('   Dealer: contact@autoniger.ne / dealer123');
        $this->command->info('   Admin: admin@sahelconnect.com / admin123');
    }
}