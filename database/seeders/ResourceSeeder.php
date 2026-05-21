<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ResourceSeeder extends Seeder
{
    public function run(): void
    {
        $resources = [
            ['title' => 'Earthquake Preparedness Guide', 'description' => 'A comprehensive guide on how to prepare for earthquakes.', 'file_url' => 'https://www.ndma.gov.in/sites/default/files/PDF/Guidelines/earthquakeguidelines.pdf', 'file_type' => 'pdf', 'language' => 'English', 'is_published' => true],
            ['title' => 'Flood Safety Manual', 'description' => 'Step-by-step instructions for flood preparedness and recovery.', 'file_url' => 'https://www.ndma.gov.in/sites/default/files/PDF/Guidelines/floodguidelines.pdf', 'file_type' => 'pdf', 'language' => 'English', 'is_published' => true],
            ['title' => 'Cyclone Warning & Response', 'description' => 'Guidelines for communities in cyclone-prone coastal areas.', 'file_url' => 'https://www.ndma.gov.in/sites/default/files/PDF/Guidelines/cycloneguidelines.pdf', 'file_type' => 'pdf', 'language' => 'English', 'is_published' => true],
            ['title' => 'Emergency First Aid Handbook', 'description' => 'Basic first aid procedures for common disaster-related injuries.', 'file_url' => 'https://www.redcross.org/firstaid.pdf', 'file_type' => 'pdf', 'language' => 'English', 'is_published' => true],
            ['title' => 'Community Disaster Response Plan Template', 'description' => 'A template for local communities to build their own disaster response plan.', 'file_url' => 'https://www.ndma.gov.in/sites/default/files/PDF/Guidelines/communityguidelines.pdf', 'file_type' => 'pdf', 'language' => 'English', 'is_published' => true],
        ];

        $now = now();
        $resources = array_map(fn ($row) => array_merge($row, [
            'created_at' => $now,
            'updated_at' => $now,
        ]), $resources);

        foreach ($resources as $row) {
            DB::table('resources')->updateOrInsert(
                ['title' => $row['title']],
                $row
            );
        }
        $this->command->info('✅ Resources seeded successfully.');
    }
}