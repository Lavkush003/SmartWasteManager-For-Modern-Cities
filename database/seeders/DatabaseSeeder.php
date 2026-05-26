<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WasteCategory;
use App\Models\CollectionRoute;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * DatabaseSeeder
 * 
 * Seeds the database with default admin, sample collectors,
 * waste categories, and sample routes for development/demo.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin User ──
        User::create([
            'name' => 'System Admin',
            'email' => 'admin@smartwaste.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '9876543210',
            'address' => 'Smart City HQ, Main Road',
        ]);

        // ── Sample Collectors ──
        User::create([
            'name' => 'Rajesh Kumar',
            'email' => 'collector1@smartwaste.com',
            'password' => Hash::make('password'),
            'role' => 'collector',
            'phone' => '9876543211',
            'address' => 'Zone A, Sector 12',
        ]);

        User::create([
            'name' => 'Priya Sharma',
            'email' => 'collector2@smartwaste.com',
            'password' => Hash::make('password'),
            'role' => 'collector',
            'phone' => '9876543212',
            'address' => 'Zone B, Sector 8',
        ]);

        User::create([
            'name' => 'Amit Patel',
            'email' => 'collector3@smartwaste.com',
            'password' => Hash::make('password'),
            'role' => 'collector',
            'phone' => '9876543213',
            'address' => 'Zone C, Sector 5',
        ]);

        // ── Sample Citizen ──
        User::create([
            'name' => 'Demo User',
            'email' => 'user@smartwaste.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'phone' => '9876543214',
            'address' => '123 Green Avenue, Sector 10',
        ]);

        // ── Waste Categories ──
        WasteCategory::create([
            'name' => 'Dry Waste',
            'description' => 'Paper, cardboard, plastics, glass, metals, and other dry recyclable materials.',
            'icon' => '📦',
            'color' => '#3B82F6',
            'guidelines' => "• Rinse plastic containers before disposal\n• Flatten cardboard boxes\n• Separate paper from plastic\n• Remove caps from bottles\n• Keep materials dry and clean",
            'is_active' => true,
        ]);

        WasteCategory::create([
            'name' => 'Wet Waste',
            'description' => 'Food scraps, garden waste, organic matter, and biodegradable materials.',
            'icon' => '🥬',
            'color' => '#10B981',
            'guidelines' => "• Separate from dry waste completely\n• Drain excess liquids\n• Use compostable bags if possible\n• Include fruit/vegetable peels\n• No plastic or non-organic items",
            'is_active' => true,
        ]);

        WasteCategory::create([
            'name' => 'Hazardous Waste',
            'description' => 'Batteries, chemicals, medical waste, paint, pesticides, and toxic materials.',
            'icon' => '☢️',
            'color' => '#EF4444',
            'guidelines' => "• Never mix with regular waste\n• Store in sealed containers\n• Label all hazardous items clearly\n• Keep away from children\n• Report any spills immediately",
            'is_active' => true,
        ]);

        WasteCategory::create([
            'name' => 'E-Waste',
            'description' => 'Electronic devices, computer parts, cables, phones, and electrical equipment.',
            'icon' => '💻',
            'color' => '#8B5CF6',
            'guidelines' => "• Remove batteries before disposal\n• Wipe personal data from devices\n• Keep cables bundled together\n• Don't break screens or monitors\n• Include chargers and accessories",
            'is_active' => true,
        ]);

        WasteCategory::create([
            'name' => 'Mixed Waste',
            'description' => 'A combination of different waste types that cannot be easily separated at source.',
            'icon' => '🗃️',
            'color' => '#F59E0B',
            'guidelines' => "• Use only when separation is not possible\n• Keep volume minimal — sort whenever you can\n• Do not include hazardous or medical waste\n• Seal bags tightly to prevent spillage\n• Inform collector of any special contents",
            'is_active' => true,
        ]);

        WasteCategory::create([
            'name' => 'Others',
            'description' => 'Miscellaneous waste items that do not fall under standard categories.',
            'icon' => '🗑️',
            'color' => '#6B7280',
            'guidelines' => "• Clearly describe the waste in the request notes\n• Do not include regulated hazardous materials\n• Bag or wrap items securely before pickup\n• Provide estimated weight if possible\n• Collector may reclassify upon inspection",
            'is_active' => true,
        ]);

        // ── Sample Routes ──
        CollectionRoute::create([
            'name' => 'Zone A Morning Route',
            'description' => 'Covers residential areas in Sector 10-15',
            'area' => 'Zone A - Sector 10-15',
            'date' => now()->format('Y-m-d'),
            'status' => 'active',
            'assigned_collector_id' => 2,
            'start_time' => '08:00',
            'end_time' => '12:00',
        ]);

        CollectionRoute::create([
            'name' => 'Zone B Afternoon Route',
            'description' => 'Covers commercial areas in Sector 5-9',
            'area' => 'Zone B - Sector 5-9',
            'date' => now()->format('Y-m-d'),
            'status' => 'planned',
            'assigned_collector_id' => 3,
            'start_time' => '13:00',
            'end_time' => '17:00',
        ]);

        CollectionRoute::create([
            'name' => 'Zone C Evening Route',
            'description' => 'Covers industrial area in Sector 1-4',
            'area' => 'Zone C - Sector 1-4',
            'date' => now()->format('Y-m-d'),
            'status' => 'planned',
            'assigned_collector_id' => 4,
            'start_time' => '16:00',
            'end_time' => '20:00',
        ]);
    }
}
