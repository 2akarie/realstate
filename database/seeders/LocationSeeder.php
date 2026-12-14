<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        // Somalia as country
        $somalia = Location::create([
            'parent_id' => null,
            'type'      => 'country',
            'name'      => 'Somalia',
            'name_so'   => 'Soomaaliya',
            'name_ar'   => 'الصومال',
            'slug'      => 'somalia',
            'latitude'  => 5.1521,
            'longitude' => 46.1996,
            'is_active' => true,
        ]);

        // Regions
        $regions = [
            ['name' => 'Banadir',      'name_so' => 'Banaadir',     'name_ar' => 'بنادر',      'slug' => 'banadir',      'lat' => 2.0469,  'lng' => 45.3182],
            ['name' => 'Puntland',     'name_so' => 'Puntland',     'name_ar' => 'بونتلاند',    'slug' => 'puntland',     'lat' => 8.3676,  'lng' => 49.0869],
            ['name' => 'Jubaland',     'name_so' => 'Jubaland',     'name_ar' => 'جوبالاند',    'slug' => 'jubaland',     'lat' => 0.4162,  'lng' => 42.0579],
            ['name' => 'South West',   'name_so' => 'Koonfur Galbeed', 'name_ar' => 'جنوب غرب', 'slug' => 'south-west',  'lat' => 2.8268,  'lng' => 43.6480],
            ['name' => 'Galmudug',     'name_so' => 'Galmudug',     'name_ar' => 'غلمدغ',      'slug' => 'galmudug',     'lat' => 5.7366,  'lng' => 47.0300],
            ['name' => 'Hirshabelle',  'name_so' => 'Hirshabeelle', 'name_ar' => 'هيرشبيلي',   'slug' => 'hirshabelle',  'lat' => 3.0450,  'lng' => 45.9500],
            ['name' => 'Somaliland',   'name_so' => 'Somaliland',   'name_ar' => 'أرض الصومال', 'slug' => 'somaliland',  'lat' => 9.5590,  'lng' => 44.0650],
        ];

        foreach ($regions as $region) {
            $r = Location::create([
                'parent_id' => $somalia->id,
                'type'      => 'region',
                'name'      => $region['name'],
                'name_so'   => $region['name_so'],
                'name_ar'   => $region['name_ar'],
                'slug'      => $region['slug'],
                'latitude'  => $region['lat'],
                'longitude' => $region['lng'],
                'is_active' => true,
            ]);

            // Add cities for Banadir (Mogadishu districts)
            if ($region['slug'] === 'banadir') {
                $mogadishu = Location::create([
                    'parent_id' => $r->id,
                    'type'      => 'city',
                    'name'      => 'Mogadishu',
                    'name_so'   => 'Muqdisho',
                    'name_ar'   => 'مقديشو',
                    'slug'      => 'mogadishu',
                    'latitude'  => 2.0469,
                    'longitude' => 45.3182,
                    'is_active' => true,
                ]);

                $districts = [
                    ['name' => 'Hodan',      'slug' => 'hodan',      'lat' => 2.0386, 'lng' => 45.3166],
                    ['name' => 'Hawl Wadaag','slug' => 'hawl-wadaag','lat' => 2.0500, 'lng' => 45.3350],
                    ['name' => 'Medina',     'slug' => 'medina',     'lat' => 2.0600, 'lng' => 45.3100],
                    ['name' => 'Bondhere',   'slug' => 'bondhere',   'lat' => 2.0700, 'lng' => 45.3300],
                    ['name' => 'Wardhiigley','slug' => 'wardhiigley','lat' => 2.0450, 'lng' => 45.3280],
                    ['name' => 'Shangani',   'slug' => 'shangani',   'lat' => 2.0370, 'lng' => 45.3220],
                    ['name' => 'Waberi',     'slug' => 'waberi',     'lat' => 2.0420, 'lng' => 45.3400],
                    ['name' => 'Karaan',     'slug' => 'karaan',     'lat' => 2.0800, 'lng' => 45.3050],
                    ['name' => 'Yaqshid',    'slug' => 'yaqshid',    'lat' => 2.0950, 'lng' => 45.3200],
                    ['name' => 'Kaxda',      'slug' => 'kaxda',      'lat' => 2.0200, 'lng' => 45.2800],
                    ['name' => 'Daynile',    'slug' => 'daynile',    'lat' => 2.0650, 'lng' => 45.2500],
                    ['name' => 'Deynile',    'slug' => 'deynile',    'lat' => 2.1000, 'lng' => 45.2700],
                    ['name' => 'Dharkenley', 'slug' => 'dharkenley', 'lat' => 2.0550, 'lng' => 45.2900],
                    ['name' => 'Shibis',     'slug' => 'shibis',     'lat' => 2.0480, 'lng' => 45.3050],
                    ['name' => 'Heliwa',     'slug' => 'heliwa',     'lat' => 2.0750, 'lng' => 45.3500],
                    ['name' => 'Abdiaziz',   'slug' => 'abdiaziz',   'lat' => 2.0900, 'lng' => 45.3400],
                ];

                foreach ($districts as $d) {
                    Location::create([
                        'parent_id' => $mogadishu->id,
                        'type'      => 'district',
                        'name'      => $d['name'],
                        'name_so'   => $d['name'],
                        'slug'      => $d['slug'],
                        'latitude'  => $d['lat'],
                        'longitude' => $d['lng'],
                        'is_active' => true,
                    ]);
                }
            }
        }

        $this->command->info('✅ Somalia locations seeded successfully.');
    }
}
