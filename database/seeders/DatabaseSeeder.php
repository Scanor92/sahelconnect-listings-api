<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('🌱 Début du seeding de la base de données...');
        $this->command->info('');

        $this->call([
            UserSeeder::class,
            ListingSeeder::class,
        ]);

        $this->command->info('');
        $this->command->info('🎉 Base de données remplie avec succès!');
        $this->command->info('');
        $this->command->info('🚀 Vous pouvez maintenant démarrer le serveur:');
        $this->command->info('   php artisan serve');
        $this->command->info('');
        $this->command->info('📚 Documentation API:');
        $this->command->info('   http://localhost:8000/api/docs');
    }
}