<?php

namespace Database\Seeders;

use App\Models\Alert;
use Illuminate\Database\Seeder;

/** AlertSeeder — Unit VI: Seeding */
class AlertSeeder extends Seeder
{
    public function run(): void
    {
        $alerts = [
            [
                'title'       => 'Orange Alert: Heavy Rainfall in Assam',
                'description' => 'IMD has issued an Orange Alert for heavy to very heavy rainfall in Assam districts. Flooding possible in low-lying areas of Kamrup, Morigaon and Nagaon.',
                'region'      => 'Assam (Kamrup, Morigaon, Nagaon)',
                'severity'    => 'High',
                'instructions'=> 'Residents near rivers should move to higher ground. Avoid unnecessary travel. Keep emergency kit ready.',
                'issued_by'   => 'IMD / Assam SDMA',
                'is_active'   => true,
            ],
            [
                'title'       => 'Cyclone Biparjoy: Coastal Warning',
                'description' => 'A deep depression in the Arabian Sea has intensified. Fishermen should not venture into sea. Coastal communities in Gujarat to remain on alert.',
                'region'      => 'Gujarat Coast, Saurashtra & Kutch',
                'severity'    => 'Extreme',
                'instructions'=> 'Evacuate immediately if in coastal zones 1–3. Move to designated cyclone shelters. Stock up on essentials.',
                'issued_by'   => 'IMD Cyclone Division',
                'is_active'   => true,
            ],
            [
                'title'       => 'Heatwave Alert – Rajasthan & MP',
                'description' => 'Maximum temperatures are expected to touch 46–48°C in parts of Rajasthan and Madhya Pradesh over the next 3 days.',
                'region'      => 'Rajasthan, Madhya Pradesh',
                'severity'    => 'High',
                'instructions'=> 'Avoid going outside between 11 AM–4 PM. Drink water regularly. Check on elderly neighbours. ORS available at PHCs.',
                'issued_by'   => 'NDMA Heat Action Plan Team',
                'is_active'   => true,
            ],
            [
                'title'       => 'Flood: Godavari River Warning',
                'description' => 'Godavari river levels are above warning level at Bhadrachalam. Alert issued for downstream districts.',
                'region'      => 'Andhra Pradesh (West Godavari, East Godavari)',
                'severity'    => 'Medium',
                'instructions'=> 'People living near river banks should be prepared to evacuate. Avoid crossing flooded roads.',
                'issued_by'   => 'AP State Disaster Management Authority',
                'is_active'   => false,
            ],
        ];

        foreach ($alerts as $alert) {
            Alert::create($alert);
        }
        $this->command->info('✅ Alerts seeded.');
    }
}
