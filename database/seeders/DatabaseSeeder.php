<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Provider;
use App\Models\ProviderLocation;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create an admin user
        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'user_type' => 'admin',
        ]);

        // Create services with predefined types
        $serviceData = [
            ['name' => 'Plumbing', 'description' => 'Plumbing services for pipes, fixtures, and water systems', 'icon' => 'wrench'],
            ['name' => 'Electrical', 'description' => 'Electrical services for wiring, installations, and repairs', 'icon' => 'bolt'],
            ['name' => 'Mechanics', 'description' => 'Mechanical services for repairs and maintenance', 'icon' => 'hammer'],
            ['name' => 'Carpentry', 'description' => 'Carpentry services for woodwork and installations', 'icon' => 'saw'],
            ['name' => 'HVAC', 'description' => 'Heating, ventilation, and air conditioning services', 'icon' => 'wind'],
        ];

        $services = [];
        foreach ($serviceData as $data) {
            $services[] = Service::factory()->create($data);
        }

        // Create providers, assigning them to the predefined services
        $providers = [];
        for ($i = 0; $i < 10; $i++) {
            $providers[] = Provider::factory()->create([
                'service_id' => $services[$i % count($services)]->id,
            ]);
        }

        // Create provider locations
        foreach ($providers as $provider) {
            ProviderLocation::factory(2)->create([
                'provider_id' => $provider->id,
            ]);
        }

        // Create customers
        $customers = Customer::factory(15)->create();

        // Create bookings using existing customers and providers
        for ($i = 0; $i < 30; $i++) {
            Booking::factory()->create([
                'customer_id' => $customers->random()->id,
                'provider_id' => collect($providers)->random()->id,
                'service_id' => collect($services)->random()->id,
            ]);
        }
    }
}
