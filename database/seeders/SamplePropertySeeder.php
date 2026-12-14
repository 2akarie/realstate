<?php

namespace Database\Seeders;

use App\Enums\ContractStatus;
use App\Enums\ListingType;
use App\Enums\PaymentMethod;
use App\Enums\PropertyStatus;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Location;
use App\Models\Payment;
use App\Models\Property;
use App\Models\PropertyCategory;
use App\Models\PropertyFeature;
use App\Models\PropertyOwner;
use App\Models\RentalContract;
use App\Models\SaleContract;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SamplePropertySeeder extends Seeder
{
    public function run(): void
    {
        $hodan    = Location::where('slug', 'hodan')->first() ?? Location::first();
        $waberi   = Location::where('slug', 'waberi')->first() ?? $hodan;
        $medina   = Location::where('slug', 'medina')->first() ?? $hodan;
        $daynile  = Location::where('slug', 'daynile')->first() ?? $hodan;

        $villaCat = PropertyCategory::where('slug', 'villa')->first() ?? PropertyCategory::first();
        $aptCat   = PropertyCategory::where('slug', 'apartment')->first() ?? PropertyCategory::first();
        $commCat  = PropertyCategory::where('slug', 'office')->first() ?? PropertyCategory::first();
        $landCat  = PropertyCategory::where('slug', 'land')->first() ?? PropertyCategory::first();

        // 1. Create Sample Landlords / Owners
        $owner1 = PropertyOwner::firstOrCreate(
            ['phone' => '+252615112233'],
            [
                'full_name'   => 'Dr. Hassan Mohamed Nur',
                'email'       => 'hassan.nur@example.com',
                'national_id' => 'SO-100293',
                'address'     => 'KM4, Hodan, Mogadishu',
                'location_id' => $hodan->id,
            ]
        );

        $owner2 = PropertyOwner::firstOrCreate(
            ['phone' => '+252615445566'],
            [
                'full_name'   => 'Amina Abdullahi Farah',
                'email'       => 'amina.farah@example.com',
                'national_id' => 'SO-209182',
                'address'     => 'Waberi, Mogadishu',
                'location_id' => $waberi->id,
            ]
        );

        // 2. Create Sample Employee / Agent
        $superAdmin = User::where('email', 'admin@realestate.so')->first();
        $agentUser = User::firstOrCreate(
            ['email' => 'agent@realestate.so'],
            [
                'name'              => 'Jama Yusuf Duale',
                'phone'             => '+252615778899',
                'password'          => bcrypt('Agent@123456'),
                'status'            => 'active',
                'email_verified_at' => now(),
            ]
        );
        $agentUser->assignRole('agent');

        $agent = Employee::firstOrCreate(
            ['user_id' => $agentUser->id],
            [
                'employee_code' => 'EMP-001',
                'position'      => 'Senior Property Agent',
                'phone'         => '+252615778899',
                'hire_date'     => '2024-01-15',
                'salary'        => 900.00,
                'currency'      => 'USD',
            ]
        );

        // 3. Create Sample Properties
        $features = PropertyFeature::take(6)->get();

        // Property 1: Villa for Rent
        $p1 = Property::create([
            'reference_code' => 'RE-1001',
            'title'          => 'Luxury 5-Bedroom Villa with Private Garden & Security',
            'slug'           => 'luxury-5-bedroom-villa-with-private-garden-hodan',
            'description'    => "Stunning luxury executive villa located in prime Hodan district. Features modern architecture, spacious master suites with en-suite bathrooms, full solar power backup, 24/7 private security post, and high perimeter wall. Perfect for diplomatic families, NGOs, or executive company housing.",
            'category_id'    => $villaCat->id,
            'listing_type'   => ListingType::ForRent,
            'status'         => PropertyStatus::Available,
            'area_sqm'       => 450.00,
            'bedrooms'       => 5,
            'bathrooms'      => 4,
            'floors'         => 2,
            'year_built'     => 2023,
            'price'          => 2500.00,
            'currency'       => 'USD',
            'price_period'   => 'monthly',
            'location_id'    => $hodan->id,
            'address'        => 'Near Digfeer Hospital, Hodan, Mogadishu',
            'latitude'       => 2.0386,
            'longitude'      => 45.3166,
            'owner_id'       => $owner1->id,
            'agent_id'       => $agent->id,
            'is_featured'    => true,
            'is_verified'    => true,
            'published_at'   => now(),
        ]);
        $p1->features()->sync($features->pluck('id'));

        // Property 2: Apartment For Sale
        $p2 = Property::create([
            'reference_code' => 'RE-1002',
            'title'          => 'Modern 3-Bedroom Ocean View Penthouse Apartment',
            'slug'           => 'modern-3-bedroom-ocean-view-apartment-waberi',
            'description'    => "Spectacular 4th floor penthouse apartment overlooking the Indian Ocean in peaceful Waberi. High-end porcelain tiling, modern fitted kitchen with granite countertops, elevator access, backup generator, and dedicated underground parking spot. Fully legal title deed ready for ownership transfer.",
            'category_id'    => $aptCat->id,
            'listing_type'   => ListingType::ForSale,
            'status'         => PropertyStatus::Available,
            'area_sqm'       => 180.00,
            'bedrooms'       => 3,
            'bathrooms'      => 3,
            'floors'         => 1,
            'year_built'     => 2024,
            'price'          => 145000.00,
            'currency'       => 'USD',
            'price_period'   => 'one_time',
            'location_id'    => $waberi->id,
            'address'        => 'Airport Road, Waberi, Mogadishu',
            'latitude'       => 2.0420,
            'longitude'      => 45.3400,
            'owner_id'       => $owner2->id,
            'agent_id'       => $agent->id,
            'is_featured'    => true,
            'is_verified'    => true,
            'published_at'   => now(),
        ]);
        $p2->features()->sync($features->pluck('id'));

        // Property 3: Commercial Office For Rent
        $p3 = Property::create([
            'reference_code' => 'RE-1003',
            'title'          => 'Prime 4-Story Commercial Headquarters Building',
            'slug'           => 'prime-commercial-headquarters-building-maka-al-mukarama',
            'description'    => "Strategically located on the main Maka Al Mukarama corridor. Ideal for commercial banks, telecommunications, corporate headquarters, or multi-agency operations. Includes 250kVA standby generator, high speed fiber optic, basement parking for 15 vehicles, and central AC.",
            'category_id'    => $commCat->id,
            'listing_type'   => ListingType::ForRent,
            'status'         => PropertyStatus::Available,
            'area_sqm'       => 850.00,
            'floors'         => 4,
            'year_built'     => 2022,
            'price'          => 6500.00,
            'currency'       => 'USD',
            'price_period'   => 'monthly',
            'location_id'    => $hodan->id,
            'address'        => 'KM4 Junction, Maka Al Mukarama, Mogadishu',
            'latitude'       => 2.0400,
            'longitude'      => 45.3200,
            'owner_id'       => $owner1->id,
            'agent_id'       => $agent->id,
            'is_featured'    => true,
            'is_verified'    => true,
            'published_at'   => now(),
        ]);

        // Property 4: Land Plot For Sale
        $p4 = Property::create([
            'reference_code' => 'RE-1004',
            'title'          => 'Prime Residential Land Plot (20m x 30m) - Clean Deed',
            'slug'           => 'prime-residential-land-plot-daynile',
            'description'    => "Excellent opportunity to purchase a flat rectangular plot (600 m²) in a rapidly growing, secure neighborhood of Daynile. Electricity and water access immediately on the road. Fully authenticated ownership papers certified by municipality.",
            'category_id'    => $landCat->id,
            'listing_type'   => ListingType::ForSale,
            'status'         => PropertyStatus::Available,
            'area_sqm'       => 600.00,
            'price'          => 42000.00,
            'currency'       => 'USD',
            'price_period'   => 'one_time',
            'location_id'    => $daynile->id,
            'address'        => 'Daynile Main Road, Daynile, Mogadishu',
            'latitude'       => 2.0650,
            'longitude'      => 45.2500,
            'agent_id'       => $agent->id,
            'is_featured'    => false,
            'is_verified'    => true,
            'published_at'   => now(),
        ]);

        // 4. Create Sample Customers
        $client1 = Customer::firstOrCreate(
            ['phone' => '+252617889900'],
            [
                'full_name'     => 'Abdirahman Sheikh Osman',
                'email'         => 'abdirahman@example.com',
                'national_id'   => 'SO-554433',
                'customer_type' => 'tenant',
                'address'       => 'Waberi, Mogadishu',
                'location_id'   => $waberi->id,
            ]
        );

        $client2 = Customer::firstOrCreate(
            ['phone' => '+252618991122'],
            [
                'full_name'     => 'Fadumo Ahmed Geedi',
                'email'         => 'fadumo.geedi@example.com',
                'national_id'   => 'SO-778899',
                'customer_type' => 'buyer',
                'address'       => 'Hodan, Mogadishu',
                'location_id'   => $hodan->id,
            ]
        );

        // 5. Create Sample Active Rental Agreement & Payment
        $lease = RentalContract::create([
            'contract_number' => 'RC-2026-0001',
            'property_id'     => $p1->id,
            'customer_id'     => $client1->id,
            'agent_id'        => $agent->id,
            'start_date'      => now()->startOfMonth(),
            'end_date'        => now()->addYear()->endOfMonth(),
            'monthly_rent'    => 2500.00,
            'currency'        => 'USD',
            'deposit_amount'  => 2500.00,
            'deposit_paid'    => true,
            'payment_due_day' => 1,
            'status'          => ContractStatus::Active,
            'notes'           => 'Standard 12-month diplomatic lease. Water and security included.',
            'signed_at'       => now()->startOfMonth(),
        ]);

        // Record initial deposit + first month rent
        Payment::create([
            'receipt_number' => 'REC-202610-001',
            'payable_type'   => RentalContract::class,
            'payable_id'     => $lease->id,
            'amount'         => 2500.00,
            'currency'       => 'USD',
            'payment_method' => PaymentMethod::BankTransfer,
            'payment_date'   => now()->startOfMonth(),
            'is_deposit'     => true,
            'notes'          => 'Security deposit via Premier Bank wire transfer.',
            'recorded_by'    => $superAdmin->id,
        ]);

        Payment::create([
            'receipt_number' => 'REC-202610-002',
            'payable_type'   => RentalContract::class,
            'payable_id'     => $lease->id,
            'amount'         => 2500.00,
            'currency'       => 'USD',
            'payment_method' => PaymentMethod::BankTransfer,
            'payment_date'   => now()->startOfMonth(),
            'period_from'    => now()->startOfMonth(),
            'period_to'      => now()->endOfMonth(),
            'is_deposit'     => false,
            'notes'          => 'October 2026 rent payment.',
            'recorded_by'    => $superAdmin->id,
        ]);

        $this->command->info('✅ Sample realistic properties, owners, customers, leases, and receipts seeded successfully!');
    }
}
