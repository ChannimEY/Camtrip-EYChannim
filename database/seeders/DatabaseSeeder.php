<?php

namespace Database\Seeders;

use App\Models\Place;
use App\Models\PlaceImage;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles if they don't exist
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $userRole = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);

        // Create admin user with Spatie role
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin123@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);
        $admin->assignRole('admin');

        // Create regular user with Spatie role
        $user = User::create([
            'name' => 'John Doe',
            'email' => 'user123@gmail.com',
            'password' => Hash::make('user123'),
            'role' => 'user',
        ]);
        $user->assignRole('user');

        // Create sample places
        $places = [
            [
                'name' => 'Angkor Wat',
                'description' => 'Angkor Wat is a temple complex in Cambodia and is the largest religious monument in the world, on a site measuring 162.6 hectares. Originally constructed as a Hindu temple dedicated to the god Vishnu for the Khmer Empire, it was gradually transformed into a Buddhist temple towards the end of the 12th century.',
                'location' => 'Siem Reap',
                'province' => 'Siem Reap Province',
                'category' => 'Temple',
                'latitude' => 13.4125,
                'longitude' => 103.8670,
                'images' => [
                    'https://cdn.getyourguide.com/img/tour/83cd87c67c896dc94712b6b63d185a1064efb5d7bc9c17e4f95c572b142d518a.jpeg/145.jpg',
                   
                ],
            ],
            [
                'name' => 'Bayon Temple',
                'description' => 'Bayon is a well-known and richly decorated Khmer temple at Angkor in Cambodia. Built in the late 12th or early 13th century as the official state temple of the Mahayana Buddhist King Jayavarman VII, the Bayon stands at the centre of Jayavarman\'s capital, Angkor Thom.',
                'location' => 'Siem Reap',
                'province' => 'Siem Reap Province',
                'category' => 'Temple',
                'latitude' => 13.4418,
                'longitude' => 103.8588,
                'images' => [
                    'https://smarthistory.org/wp-content/uploads/2021/05/Prasat_Bayon_2014-scaled.jpg',
                  
                ],
            ],
            [
                'name' => 'Ta Prohm',
                'description' => 'Ta Prohm is the modern name of the temple at Angkor, Siem Reap Province, Cambodia, built in the Bayon style largely in the late 12th and early 13th centuries and originally called Rajavihara. It was founded by the Khmer King Jayavarman VII as a Mahayana Buddhist monastery and university.',
                'location' => 'Siem Reap',
                'province' => 'Siem Reap Province',
                'category' => 'Temple',
                'latitude' => 13.4350,
                'longitude' => 103.8891,
                'images' => [
                    'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTrD7CKDLAbSOIfmpFJQ0jIzF1ptAORu0G1pQ&s',
                    
                ],
            ],
            [
                'name' => 'Royal Palace',
                'description' => 'The Royal Palace in Phnom Penh, Cambodia is a complex of buildings which serves as the royal residence of the King of Cambodia. Its full name in Khmer is the Preah Barom Reachea Vaeng Chaktomuk.',
                'location' => 'Phnom Penh',
                'province' => 'Phnom Penh',
                'category' => 'Historical',
                'latitude' => 11.5625,
                'longitude' => 104.9300,
                'images' => [
                    'https://dynamic-media-cdn.tripadvisor.com/media/photo-o/10/e4/ce/b1/20171006-093816-01-largejpg.jpg?w=900&h=-1&s=1',
               
                ],
            ],
            [
                'name' => 'Sihanoukville Beach',
                'description' => 'Sihanoukville, also known as Kampong Som is a coastal city in Cambodia and the capital of Sihanoukville Province, at the tip of an elevated peninsula in the country\'s south-west on the Gulf of Thailand.',
                'location' => 'Sihanoukville',
                'province' => 'Sihanoukville Province',
                'category' => 'Beach',
                'latitude' => 10.6276,
                'longitude' => 103.5222,
                'images' => [
                  
                    'https://visitlocaltravel.com/blog/wp-content/uploads/2024/01/Sokha-Beach-Sihanoukville-3.png',
                ],
            ],
            [
                'name' => 'Bokor Mountain',
                'description' => 'Bokor Hill Station is a French colonial-era town in Preah Monivong National Park, southern Cambodia. It was built in the 1920s by French colonists as a resort for French officials and elite Cambodians.',
                'location' => 'Kampot',
                'province' => 'Kampot Province',
                'category' => 'Mountain',
                'latitude' => 10.6167,
                'longitude' => 104.0333,
                'images' => [
                    'https://lirp.cdn-website.com/6877c107/dms3rep/multi/opt/13-640w.jpg',
                    
                ],
            ],
            [
                'name' => 'Tonle Sap Lake',
                'description' => 'Tonle Sap is a seasonally inundated freshwater lake, the largest in Southeast Asia, and one of the most productive inland fisheries in the world, helping to support the roughly 1.2 million people who live around its shores.',
                'location' => 'Siem Reap',
                'province' => 'Siem Reap Province',
                'category' => 'Nature',
                'latitude' => 12.8333,
                'longitude' => 104.0833,
                'images' => [
                    'https://topmekongcruises.com/uploads/tonle_sap_4.jpg',
                   
                ],
            ],
            [
                'name' => 'Koh Rong Island',
                'description' => 'Koh Rong is the second largest island of Cambodia. The island is located in the Gulf of Thailand, about 25 km off the coast of Sihanoukville. The island has an area of approximately 78 km² and 43 km of beaches.',
                'location' => 'Sihanoukville',
                'province' => 'Sihanoukville Province',
                'category' => 'Beach',
                'latitude' => 10.7167,
                'longitude' => 103.2833,
                'images' => [
                    'https://thebettercambodia.com/wp-content/uploads/2025/05/Koh-Rong-Island-Sihanoukville-860x484.jpg',
                    
                ],
            ],
        ];

        foreach ($places as $placeData) {
            $images = $placeData['images'] ?? ['https://img.freepik.com/free-vector/grey-location-pin_78370-8222.jpg?semt=ais_hybrid&w=740&q=80'];
            unset($placeData['images']);

            $place = Place::create($placeData);

            // Add sample images
            foreach ($images as $imageUrl) {
                PlaceImage::create([
                    'place_id' => $place->id,
                    'image_url' => $imageUrl,
                ]);
            }
        }
    }
}
