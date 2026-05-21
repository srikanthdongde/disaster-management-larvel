<?php

namespace Database\Seeders;

use App\Models\Disaster;
use Illuminate\Database\Seeder;

/**
 * DisasterSeeder
 * Unit VI — Seeding with realistic India-specific disaster data
 */
class DisasterSeeder extends Seeder
{
    public function run(): void
    {
        $disasters = [
            [
                'name'         => 'Earthquake',
                'icon'         => '🏚️',
                'category'     => 'Natural',
                'severity'     => 'Extreme',
                'description'  => 'An earthquake is the shaking of the surface of the Earth resulting from a sudden release of energy in the Earth\'s lithosphere that creates seismic waves. India has four seismic zones (II–V) with the Himalayan region being most prone.',
                'regions'      => 'Himalayas, Northeast India, Gujarat, Andaman & Nicobar',
                'season'       => 'Year-round',
                'warning_signs'=> json_encode(['Unusual animal behaviour','Low rumbling sound','Light ground tremors']),
                'before_tips'  => json_encode(['Identify safe spots in each room (under sturdy tables)','Anchor heavy furniture to walls','Keep an earthquake kit ready','Know how to turn off gas mains','Practice drop-cover-hold-on drills']),
                'during_tips'  => json_encode(['DROP to your hands and knees','Take COVER under a sturdy desk or table','HOLD ON until shaking stops','Stay away from windows','If outside, move away from buildings']),
                'after_tips'   => json_encode(['Check for injuries and damage','Expect aftershocks','Listen to official radio broadcasts','Inspect utilities before using them','Document damage for insurance']),
                'kit_items'    => json_encode(['Emergency radio','Sturdy shoes','Whistle','Dust mask','Emergency water (3L/person/day)','First aid kit']),
            ],
            [
                'name'         => 'Flood',
                'icon'         => '🌊',
                'category'     => 'Natural',
                'severity'     => 'High',
                'description'  => 'Floods are the most common disaster in India, affecting nearly 40 million hectares annually. They occur due to heavy monsoon rainfall, dam failures, or glacial lake outbursts. River-flooding is common in states along the Ganges, Brahmaputra and other major rivers.',
                'regions'      => 'Bihar, Assam, Uttar Pradesh, West Bengal, Odisha, Kerala',
                'season'       => 'June–October (Monsoon)',
                'warning_signs'=> json_encode(['Rapidly rising water levels','Heavy continuous rainfall','Official flood warnings','Unusual river sounds']),
                'before_tips'  => json_encode(['Know your flood risk zone','Keep valuables and documents in waterproof containers','Prepare a flood kit','Know your evacuation route','Move to higher ground when warned']),
                'during_tips'  => json_encode(['Do not walk in moving water','Avoid electrical equipment if wet','Do not drive in flooded areas','Listen to emergency broadcasts','Help neighbours who need assistance']),
                'after_tips'   => json_encode(['Do not enter buildings until cleared','Disinfect drinking water','Beware of snake bites in floodwaters','Document damage for relief claims','Watch for contamination of food and water']),
                'kit_items'    => json_encode(['Life jacket','Waterproof bag','Water purification tablets','Rope (10m)','Emergency food (3 days)','Torch & batteries']),
            ],
            [
                'name'         => 'Cyclone',
                'icon'         => '🌀',
                'category'     => 'Natural',
                'severity'     => 'Extreme',
                'description'  => 'Cyclones are intense tropical storms with strong winds and heavy rainfall. India\'s eastern coast is most vulnerable, with the Bay of Bengal being one of the world\'s cyclone-prone regions. The west coast (Arabian Sea) also experiences cyclones.',
                'regions'      => 'Odisha, Andhra Pradesh, West Bengal, Tamil Nadu, Gujarat',
                'season'       => 'April–June and October–December',
                'warning_signs'=> json_encode(['Rising sea levels and unusual tides','Strong gusty winds','Dark heavy clouds','Official cyclone alerts (IMD)']),
                'before_tips'  => json_encode(['Evacuate coastal areas when ordered','Board up windows','Store extra food and water','Move to cyclone shelters','Trim overhanging trees']),
                'during_tips'  => json_encode(['Stay indoors away from windows','Do not go outside during the eye of the storm','Keep emergency kit accessible','Unplug electrical appliances','Monitor radio for updates']),
                'after_tips'   => json_encode(['Wait for all-clear before going out','Report downed power lines','Watch for flooding after the storm','Help neighbours and report missing persons','Check structural safety before entering buildings']),
                'kit_items'    => json_encode(['Weather radio','Rope','Waterproof tarpaulin','Emergency lights','Drinking water supply','Medicines']),
            ],
            [
                'name'         => 'Heatwave',
                'icon'         => '🌡️',
                'category'     => 'Natural',
                'severity'     => 'High',
                'description'  => 'Heatwaves occur when temperatures exceed the normal maximum by 4.5°C or more. India experiences heatwaves primarily in summer, with Rajasthan, UP, Bihar and Odisha being most vulnerable. Heatwaves kill thousands of Indians every year.',
                'regions'      => 'Rajasthan, Uttar Pradesh, Bihar, Odisha, Andhra Pradesh, Telangana',
                'season'       => 'March–June',
                'warning_signs'=> json_encode(['Temperature above 40°C for multiple days','Hot dry winds (Loo)','IMD heatwave alerts']),
                'before_tips'  => json_encode(['Stay indoors between 11am–4pm','Keep home cool with curtains and fans','Drink water regularly even without thirst','Identify cooling centres nearby','Check on elderly and vulnerable neighbours']),
                'during_tips'  => json_encode(['Drink water and oral rehydration salts','Wear light-coloured loose clothing','Never leave children or pets in vehicles','Use ORS if feeling heat cramps','Seek shade and cool environments']),
                'after_tips'   => json_encode(['Continue monitoring weather','Ensure vulnerable people recovered','Report heat-related illness to health workers']),
                'kit_items'    => json_encode(['ORS packets','Sunscreen','Cooling towels','Water bottle (insulated)','Light clothing']),
            ],
            [
                'name'         => 'Landslide',
                'icon'         => '⛰️',
                'category'     => 'Natural',
                'severity'     => 'High',
                'description'  => 'Landslides involve the movement of rock, earth or debris down a slope. In India, they are triggered by heavy rainfall, earthquakes and human activities in the Himalayas, Western Ghats and northeastern hills.',
                'regions'      => 'Himalayan states, Western Ghats, Northeast India, Nilgiri Hills',
                'season'       => 'June–September (Monsoon)',
                'warning_signs'=> json_encode(['Cracks in slopes or roads','Unusual soil movement','Sudden increase in stream turbidity','Sounds of cracking trees']),
                'before_tips'  => json_encode(['Do not build near steep slopes','Learn evacuation routes','Observe hill slopes for cracks','Monitor rainfall intensity']),
                'during_tips'  => json_encode(['Move away from the path of the slide','Curl into a tight ball to protect your head','Avoid river valleys and low-lying areas']),
                'after_tips'   => json_encode(['Stay away from slide area','Check for injured and trapped people','Report to district authorities','Watch for additional slides']),
                'kit_items'    => json_encode(['Rope','Whistle','First aid kit','Sturdy footwear','Torch']),
            ],
            [
                'name'         => 'Industrial Chemical Accident',
                'icon'         => '☣️',
                'category'     => 'Man-Made',
                'severity'     => 'Extreme',
                'description'  => 'Industrial chemical accidents involve release of hazardous chemicals due to plant failures, human error or natural disasters affecting industrial facilities. The Bhopal Gas Tragedy of 1984 remains the world\'s worst industrial accident.',
                'regions'      => 'Industrial corridors in Maharashtra, Gujarat, Andhra Pradesh, Tamil Nadu',
                'season'       => 'Year-round',
                'warning_signs'=> json_encode(['Unusual odours','Alarms or sirens from industrial facilities','People in affected area becoming ill','Visible gas clouds']),
                'before_tips'  => json_encode(['Know your nearest industrial facility risks','Identify emergency exits from your area','Keep emergency kit ready','Subscribe to industrial alert systems']),
                'during_tips'  => json_encode(['Shelter-in-place: close doors and windows','Turn off HVAC systems','Cover mouth with wet cloth','Follow evacuation orders immediately','Do not eat or drink until cleared']),
                'after_tips'   => json_encode(['Get medical check-up even without symptoms','Report exposure to health authorities','Document exposure for future health monitoring']),
                'kit_items'    => json_encode(['N95 respirator masks','Sealed plastic bags','Goggles','Emergency radio','Sealed food and water']),
            ],
            [
                'name'         => 'Epidemic / Disease Outbreak',
                'icon'         => '🦠',
                'category'     => 'Biological',
                'severity'     => 'High',
                'description'  => 'Disease outbreaks occur when disease cases exceed what is normally expected. India has experienced major outbreaks of cholera, dengue, malaria, and more recently COVID-19. Post-flood conditions increase outbreak risk significantly.',
                'regions'      => 'All India, especially post-flood areas and dense urban centres',
                'season'       => 'Year-round; dengue/malaria peak in monsoon',
                'warning_signs'=> json_encode(['Sudden increase in similar illness cases','Official health department alerts','Unusual deaths in a community']),
                'before_tips'  => json_encode(['Maintain vaccination schedules','Practice hand hygiene','Ensure clean drinking water','Use mosquito nets and repellent','Keep environment clean and drainage clear']),
                'during_tips'  => json_encode(['Follow government health guidelines','Isolate sick individuals','Use PPE if required','Contact ASHA worker or health centre','Avoid crowded areas if outbreak is spreading']),
                'after_tips'   => json_encode(['Complete prescribed medications','Get vaccinated if recommended','Continue hygiene practices','Support community health surveillance']),
                'kit_items'    => json_encode(['Face masks','Hand sanitiser','ORS packets','Thermometer','Basic medicines','Gloves']),
            ],
            [
                'name'         => 'Forest Fire',
                'icon'         => '🔥',
                'category'     => 'Natural',
                'severity'     => 'High',
                'description'  => 'Forest fires or wildfires spread rapidly through vegetation, threatening wildlife, property and human lives. India\'s forests, especially in Uttarakhand, Himachal Pradesh and the Northeast, face increasing wildfire risk due to climate change.',
                'regions'      => 'Uttarakhand, Himachal Pradesh, Odisha, Northeast India',
                'season'       => 'February–June (dry season)',
                'warning_signs'=> json_encode(['Smoke visible in forest areas','Burning smell','Orange glow on horizon at night','Official fire alerts']),
                'before_tips'  => json_encode(['Create defensible space around your home','Clear dry vegetation near structures','Have garden hoses and water supply ready','Know evacuation routes']),
                'during_tips'  => json_encode(['Evacuate immediately when ordered','Close all windows and vents','Wear protective clothing','Stay low if caught in smoke','Do not drive through heavy smoke']),
                'after_tips'   => json_encode(['Do not return until cleared','Wear masks when cleaning ash','Check roof and gutters for embers','Document damage']),
                'kit_items'    => json_encode(['N95 masks','Goggles','Protective clothing','Emergency water','Battery radio']),
            ],
            [
                'name'         => 'Drought',
                'icon'         => '🏜️',
                'category'     => 'Natural',
                'severity'     => 'High',
                'description'  => 'Drought is a prolonged period of below-average rainfall resulting in water shortages. India\'s semi-arid regions face periodic drought, impacting agriculture, drinking water and livelihoods. The Marathwada and Bundelkhand regions are chronically drought-prone.',
                'regions'      => 'Rajasthan, Marathwada (Maharashtra), Bundelkhand (UP/MP), Vidarbha',
                'season'       => 'Year-round; intensifies in weak monsoon years',
                'warning_signs'=> json_encode(['Below-normal monsoon rainfall','Declining groundwater levels','Crop failure','Government drought declaration']),
                'before_tips'  => json_encode(['Store rainwater through harvesting','Plant drought-resistant crops','Learn about government relief schemes','Conserve water daily']),
                'during_tips'  => json_encode(['Prioritise water for drinking and cooking','Report to Panchayat or district for water tankers','Avoid open burning','Seek government support']),
                'after_tips'   => json_encode(['Restore water bodies','Plant trees to prevent soil erosion','Take stock of crop losses and apply for compensation']),
                'kit_items'    => json_encode(['Water storage containers','Water purification tablets','Long-lasting food stocks']),
            ],
            [
                'name'         => 'Tsunami',
                'icon'         => '🌊',
                'category'     => 'Natural',
                'severity'     => 'Extreme',
                'description'  => 'Tsunamis are large ocean waves triggered by underwater earthquakes, volcanic eruptions or landslides. The 2004 Indian Ocean Tsunami killed over 16,000 people in India. Coastal communities in Andhra Pradesh, Tamil Nadu, Kerala and Andaman are most at risk.',
                'regions'      => 'Andaman & Nicobar, Tamil Nadu, Andhra Pradesh, Kerala, Odisha coasts',
                'season'       => 'Year-round',
                'warning_signs'=> json_encode(['Strong earthquake near coast','Ocean recedes suddenly from shoreline','Loud roaring sound from ocean','Official INCOIS tsunami alert']),
                'before_tips'  => json_encode(['Know tsunami evacuation routes and assembly points','Recognise natural tsunami warning signs','Move to high ground immediately after an earthquake','Do not wait for official warning if you feel the ground shake near coast']),
                'during_tips'  => json_encode(['Move immediately to high ground inland','Stay out of the water until officially cleared','Multiple waves possible — each can be larger','Climb a sturdy building if high ground is not accessible']),
                'after_tips'   => json_encode(['Wait for official all-clear','Stay away from coast for hours after first wave','Help rescue efforts if trained','Report missing persons']),
                'kit_items'    => json_encode(['Emergency radio','Life jacket','Waterproof bag','Whistle','Food and water for 72 hours']),
            ],
        ];

        foreach ($disasters as $data) {
            foreach (['warning_signs', 'before_tips', 'during_tips', 'after_tips', 'kit_items'] as $field) {
                if (isset($data[$field]) && is_string($data[$field])) {
                    $data[$field] = json_decode($data[$field], true) ?? [];
                }
            }

            Disaster::updateOrCreate(['name' => $data['name']], $data);
        }

        $this->command->info('✅ ' . count($disasters) . ' disaster types seeded successfully.');
    }
}
