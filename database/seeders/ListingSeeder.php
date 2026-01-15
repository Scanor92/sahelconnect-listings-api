<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Support\Str;

class ListingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();

        if ($users->isEmpty()) {
            $this->command->error('❌ Aucun utilisateur trouvé. Exécutez d\'abord UserSeeder.');
            return;
        }

        // Régions du Niger
        $regions = [
            ['name' => 'Niamey', 'lat' => 13.5127, 'lon' => 2.1128],
            ['name' => 'Maradi', 'lat' => 13.4981, 'lon' => 7.1016],
            ['name' => 'Zinder', 'lat' => 13.8069, 'lon' => 8.9883],
            ['name' => 'Tahoua', 'lat' => 14.8896, 'lon' => 5.2672],
            ['name' => 'Agadez', 'lat' => 16.9736, 'lon' => 7.9911],
        ];

        $quartiers_niamey = [
            'Plateau', 'Yantala', 'Koira Kano', 'Lazaret', 'Goudel',
            'Talladjé', 'Dar Es Salam', 'Terminus', 'Poudrière', 'Gamkalley'
        ];

        $listings = [
            [
                'title' => 'Toyota Land Cruiser V8 2021 - 4x4 Tout-terrain',
                'description' => 'Magnifique Toyota Land Cruiser V8 en excellent état. Véhicule très robuste idéal pour les terrains difficiles du Sahel. Entretien régulier effectué. Climatisation performante, GPS intégré.',
                'price' => 48000000,
                'specs' => [
                    'brand' => 'Toyota',
                    'model' => 'Land Cruiser V8',
                    'year' => 2021,
                    'color' => 'Blanc',
                    'transmission' => 'Automatique',
                    'fuel' => 'Diesel',
                    'doors' => 5,
                    'seats' => 7,
                    'fourWheelDrive' => true,
                    'features' => ['GPS', 'Caméra de recul', 'Climatisation', 'Toit ouvrant', 'Sièges cuir'],
                ],
                'km' => 35000,
                'vin' => 'JTMHV05J704123456',
                'images' => [
                    'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b',
                    'https://images.unsplash.com/photo-1581540222194-0def2dda95b8',
                ],
                'status' => 'published',
                'nipa_score' => 95,
            ],
            [
                'title' => 'Toyota Hilux 2020 - Pickup Double Cabine',
                'description' => 'Toyota Hilux pickup en très bon état. Idéal pour transport et travaux. Moteur Diesel économique et puissant. Charge utile 1 tonne.',
                'price' => 28000000,
                'specs' => [
                    'brand' => 'Toyota',
                    'model' => 'Hilux',
                    'year' => 2020,
                    'color' => 'Gris',
                    'transmission' => 'Manuelle',
                    'fuel' => 'Diesel',
                    'doors' => 4,
                    'seats' => 5,
                    'fourWheelDrive' => true,
                ],
                'km' => 58000,
                'vin' => '5TFUX4EN0LX123456',
                'images' => [
                    'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf',
                ],
                'status' => 'published',
                'nipa_score' => 88,
            ],
            [
                'title' => 'Nissan Patrol 2019 - 4x4 Familial',
                'description' => 'Nissan Patrol spacieux et confortable. Parfait pour famille nombreuse. Climatisation efficace même en forte chaleur. Véhicule très fiable.',
                'price' => 32000000,
                'specs' => [
                    'brand' => 'Nissan',
                    'model' => 'Patrol',
                    'year' => 2019,
                    'color' => 'Noir',
                    'transmission' => 'Automatique',
                    'fuel' => 'Diesel',
                    'doors' => 5,
                    'seats' => 8,
                    'fourWheelDrive' => true,
                ],
                'km' => 72000,
                'vin' => 'JN1TANT31U0456789',
                'images' => [
                    'https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6',
                ],
                'status' => 'published',
                'nipa_score' => 85,
            ],
            [
                'title' => 'Toyota Corolla 2021 - Berline Économique',
                'description' => 'Toyota Corolla récente, parfaite pour la ville. Faible consommation, climatisation, très propre.',
                'price' => 18000000,
                'specs' => [
                    'brand' => 'Toyota',
                    'model' => 'Corolla',
                    'year' => 2021,
                    'color' => 'Argent',
                    'transmission' => 'Automatique',
                    'fuel' => 'Essence',
                    'doors' => 4,
                    'seats' => 5,
                ],
                'km' => 28000,
                'vin' => '2T1BURHE0MC123456',
                'images' => [
                    'https://images.unsplash.com/photo-1621007947382-bb3c3994e3fb',
                ],
                'status' => 'published',
                'nipa_score' => 92,
            ],
            [
                'title' => 'Honda CR-V 2020 - SUV Compact',
                'description' => 'Honda CR-V en excellent état. SUV compact et élégant. Idéal pour ville et voyages.',
                'price' => 22000000,
                'specs' => [
                    'brand' => 'Honda',
                    'model' => 'CR-V',
                    'year' => 2020,
                    'color' => 'Bleu',
                    'transmission' => 'Automatique',
                    'fuel' => 'Essence',
                    'doors' => 5,
                    'seats' => 5,
                ],
                'km' => 42000,
                'vin' => '7FARW2H83LE123456',
                'images' => [
                    'https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6',
                ],
                'status' => 'published',
                'nipa_score' => 89,
            ],
            [
                'title' => 'Peugeot 208 2019 - Citadine Pratique',
                'description' => 'Peugeot 208 économique et pratique pour la ville de Niamey.',
                'price' => 9500000,
                'specs' => [
                    'brand' => 'Peugeot',
                    'model' => '208',
                    'year' => 2019,
                    'color' => 'Rouge',
                    'transmission' => 'Manuelle',
                    'fuel' => 'Essence',
                    'doors' => 5,
                    'seats' => 5,
                ],
                'km' => 65000,
                'vin' => 'VF3CKHMZ8GS789012',
                'images' => [
                    'https://images.unsplash.com/photo-1552519507-da3b142c6e3d',
                ],
                'status' => 'published',
                'nipa_score' => 78,
            ],
            [
                'title' => 'Mercedes-Benz E-Class 2022 - Berline de Luxe',
                'description' => 'Mercedes-Benz E-Class dernière génération. Luxe et confort exceptionnel. Comme neuve.',
                'price' => 55000000,
                'specs' => [
                    'brand' => 'Mercedes-Benz',
                    'model' => 'E-Class',
                    'year' => 2022,
                    'color' => 'Noir',
                    'transmission' => 'Automatique',
                    'fuel' => 'Diesel',
                    'doors' => 4,
                    'seats' => 5,
                    'features' => ['GPS', 'Sièges chauffants', 'Toit ouvrant', 'Son Burmester'],
                ],
                'km' => 12000,
                'vin' => 'WDD2130421A567890',
                'images' => [
                    'https://images.unsplash.com/photo-1617531653332-bd46c24f2068',
                ],
                'status' => 'published',
                'nipa_score' => 98,
            ],
            [
                'title' => 'Mitsubishi L200 2018 - Pickup Robuste',
                'description' => 'Mitsubishi L200 pickup fiable. Bon pour transport marchandises.',
                'price' => 19000000,
                'specs' => [
                    'brand' => 'Mitsubishi',
                    'model' => 'L200',
                    'year' => 2018,
                    'color' => 'Blanc',
                    'transmission' => 'Manuelle',
                    'fuel' => 'Diesel',
                    'doors' => 4,
                    'seats' => 5,
                    'fourWheelDrive' => true,
                ],
                'km' => 95000,
                'vin' => 'MMBFNKA4PHH345678',
                'images' => [
                    'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf',
                ],
                'status' => 'sold',
                'nipa_score' => 76,
            ],
            [
                'title' => 'Volkswagen Golf 2020 - Compacte Polyvalente',
                'description' => 'Volkswagen Golf en bon état. Véhicule fiable et économique.',
                'price' => 14500000,
                'specs' => [
                    'brand' => 'Volkswagen',
                    'model' => 'Golf',
                    'year' => 2020,
                    'color' => 'Gris',
                    'transmission' => 'Automatique',
                    'fuel' => 'Essence',
                    'doors' => 5,
                    'seats' => 5,
                ],
                'km' => 48000,
                'vin' => 'WVWZZZAUZGW901234',
                'images' => [
                    'https://images.unsplash.com/photo-1552519507-da3b142c6e3d',
                ],
                'status' => 'draft',
                'nipa_score' => 82,
            ],
            [
                'title' => 'Kia Sportage 2021 - SUV Moderne',
                'description' => 'Kia Sportage SUV moderne et confortable. Excellent rapport qualité-prix.',
                'price' => 24000000,
                'specs' => [
                    'brand' => 'Kia',
                    'model' => 'Sportage',
                    'year' => 2021,
                    'color' => 'Blanc',
                    'transmission' => 'Automatique',
                    'fuel' => 'Diesel',
                    'doors' => 5,
                    'seats' => 5,
                ],
                'km' => 32000,
                'vin' => 'KNDJN2A22K7567890',
                'images' => [
                    'https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6',
                ],
                'status' => 'published',
                'nipa_score' => 90,
            ],
        ];

        // Créer les annonces
        $userIndex = 0;
        foreach ($listings as $listingData) {
            $user = $users[$userIndex % $users->count()];
            $region = $regions[$userIndex % count($regions)];
            
            $location = [
                'lat' => $region['lat'],
                'lon' => $region['lon'],
                'region' => $region['name'],
            ];

            // Ajouter un quartier pour Niamey
            if ($region['name'] === 'Niamey') {
                $location['address'] = 'Quartier ' . $quartiers_niamey[$userIndex % count($quartiers_niamey)];
            }

            Listing::create([
                'id' => Str::uuid(),
                'sellerId' => $user->id,
                'currency' => 'XOF',
                'location' => $location,
                ...$listingData,
            ]);

            $userIndex++;
        }

        $this->command->info('✅ ' . count($listings) . ' annonces créées avec succès!');
        $this->command->info('📊 Répartition:');
        $this->command->info('   - Publiées: ' . collect($listings)->where('status', 'published')->count());
        $this->command->info('   - Brouillons: ' . collect($listings)->where('status', 'draft')->count());
        $this->command->info('   - Vendues: ' . collect($listings)->where('status', 'sold')->count());
    }
}