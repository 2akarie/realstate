<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PropertyCategory;
use App\Models\PropertyFeature;

class PropertyCategorySeeder extends Seeder
{
    public function run(): void
    {
        // Main categories
        $residential = PropertyCategory::create([
            'name' => 'Residential', 'name_so' => 'Guryo Deganaanshaha',
            'name_ar' => 'سكني', 'slug' => 'residential', 'icon' => 'home',
        ]);

        $commercial = PropertyCategory::create([
            'name' => 'Commercial', 'name_so' => 'Ganacsiga',
            'name_ar' => 'تجاري', 'slug' => 'commercial', 'icon' => 'building',
        ]);

        $land = PropertyCategory::create([
            'name' => 'Land', 'name_so' => 'Dhul',
            'name_ar' => 'أرض', 'slug' => 'land', 'icon' => 'map',
        ]);

        // Residential sub-categories
        $residentialSubs = [
            ['name' => 'Villa',       'name_so' => 'Fillo',       'slug' => 'villa'],
            ['name' => 'Apartment',   'name_so' => 'Beys',        'slug' => 'apartment'],
            ['name' => 'House',       'name_so' => 'Guri',        'slug' => 'house'],
            ['name' => 'Duplex',      'name_so' => 'Duplex',      'slug' => 'duplex'],
            ['name' => 'Studio',      'name_so' => 'Shaqo-guri',  'slug' => 'studio'],
        ];

        foreach ($residentialSubs as $i => $sub) {
            PropertyCategory::create(array_merge($sub, [
                'parent_id' => $residential->id,
                'sort_order' => $i,
            ]));
        }

        // Commercial sub-categories
        $commercialSubs = [
            ['name' => 'Office',       'name_so' => 'Xafiis',      'slug' => 'office'],
            ['name' => 'Shop',         'name_so' => 'Dukaan',      'slug' => 'shop'],
            ['name' => 'Warehouse',    'name_so' => 'Kaydka',      'slug' => 'warehouse'],
            ['name' => 'Hotel',        'name_so' => 'Hudheel',     'slug' => 'hotel'],
            ['name' => 'Restaurant',   'name_so' => 'Maqaaxi',     'slug' => 'restaurant'],
        ];

        foreach ($commercialSubs as $i => $sub) {
            PropertyCategory::create(array_merge($sub, [
                'parent_id' => $commercial->id,
                'sort_order' => $i,
            ]));
        }

        // Property features / amenities
        $features = [
            ['name' => 'Parking',          'name_so' => 'Baabuur-Fadhiga',  'icon' => 'car',         'field_type' => 'boolean'],
            ['name' => 'Swimming Pool',    'name_so' => 'Berkad Dabaasha',  'icon' => 'water',       'field_type' => 'boolean'],
            ['name' => 'Generator',        'name_so' => 'Jenereytar',       'icon' => 'zap',         'field_type' => 'boolean'],
            ['name' => 'Water Tank',       'name_so' => 'Daanka Biyaha',    'icon' => 'droplets',    'field_type' => 'boolean'],
            ['name' => 'Security',         'name_so' => 'Ilaalada',         'icon' => 'shield',      'field_type' => 'boolean'],
            ['name' => 'CCTV',             'name_so' => 'CCTV',             'icon' => 'camera',      'field_type' => 'boolean'],
            ['name' => 'Garden',           'name_so' => 'Beerta',           'icon' => 'trees',       'field_type' => 'boolean'],
            ['name' => 'Elevator',         'name_so' => 'Jaran-jaran',      'icon' => 'arrow-up',    'field_type' => 'boolean'],
            ['name' => 'Air Conditioning', 'name_so' => 'Qaboojiye',        'icon' => 'wind',        'field_type' => 'boolean'],
            ['name' => 'Internet',         'name_so' => 'Internet',         'icon' => 'wifi',        'field_type' => 'boolean'],
            ['name' => 'Furnished',        'name_so' => 'La gudaysnaa',     'icon' => 'sofa',        'field_type' => 'boolean'],
            ['name' => 'Servants Room',    'name_so' => 'Qol Khadaama',     'icon' => 'user',        'field_type' => 'boolean'],
        ];

        foreach ($features as $feature) {
            PropertyFeature::create($feature);
        }

        $this->command->info('✅ Property categories and features seeded successfully.');
    }
}
