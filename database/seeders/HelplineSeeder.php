<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Association;
use App\Models\EmergencyInfo;
use App\Models\Hotel;
use App\Models\Restaurant;
use App\Models\Transportation;
use Illuminate\Database\Seeder;

class HelplineSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedTransportations();
        $this->seedAssociations();
        $this->seedHotels();
        $this->seedRestaurants();
        $this->seedEmergencyInfos();
    }

    private function seedTransportations(): void
    {
        $routes = [
            [
                'source' => 'Sylhet Railway Station, South Surma',
                'middle_point' => 'Chauhatta -> Ambarkhana -> Pathantula -> Modina Market',
                'destination' => 'SUST Main Gate, Kumargaon, Sylhet',
                'cost' => '25-35 BDT (CNG / Town Bus)',
            ],
            [
                'source' => 'Kadamtali Central Bus Terminal, Sylhet',
                'middle_point' => 'Bandarbazar -> Zindabazar -> Pathantula -> Modina Market',
                'destination' => 'SUST Main Gate, Kumargaon, Sylhet',
                'cost' => '25-35 BDT (Shared CNG / Auto)',
            ],
            [
                'source' => 'Ambarkhana Point, Sylhet',
                'middle_point' => 'Subidbazar -> Pathantula -> Modina Market',
                'destination' => 'SUST Main Gate, Kumargaon, Sylhet',
                'cost' => '15-20 BDT (Shared CNG / Laguna)',
            ],
            [
                'source' => 'Bandarbazar Point, Sylhet',
                'middle_point' => 'Rikabibazar -> Pathantula -> Modina Market',
                'destination' => 'SUST Main Gate, Kumargaon, Sylhet',
                'cost' => '20 BDT (Shared CNG / Town Bus)',
            ],
            [
                'source' => 'Modina Market Point, Sylhet',
                'middle_point' => 'Akhalia (Sylhet-Sunamganj Highway)',
                'destination' => 'SUST Main Gate, Kumargaon, Sylhet',
                'cost' => '10 BDT (Auto / Rickshaw / CNG)',
            ],
            [
                'source' => 'Osmani International Airport, Sylhet',
                'middle_point' => 'Ambarkhana -> Modina Market',
                'destination' => 'SUST Main Gate, Kumargaon, Sylhet',
                'cost' => '200-350 BDT (Reserved CNG)',
            ],
            [
                'source' => 'SUST Main Gate, Kumargaon, Sylhet',
                'middle_point' => 'University Avenue (Campus)',
                'destination' => 'SUST Academic Buildings & Exam Halls',
                'cost' => '10-20 BDT (Campus Shuttle / Rickshaw)',
            ],
        ];

        foreach ($routes as $route) {
            Transportation::query()->firstOrCreate(
                [
                    'source' => $route['source'],
                    'destination' => $route['destination'],
                ],
                $route
            );
        }
    }

    private function seedAssociations(): void
    {
        $associations = [
            [
                'name' => 'Dhaka Students Association, SUST',
                'district' => 'Dhaka',
                'description' => '<p>Admission help desk at SUST campus gate and seat arrangement support for candidates arriving from Dhaka.</p><ul><li><strong>Help Desk:</strong> Near SUST Golchottor (Admission Days)</li><li><strong>Support:</strong> Exam center directions, temporary accommodation &amp; luggage keeping</li></ul>',
            ],
            [
                'name' => 'Cumilla Students Welfare Association, SUST',
                'district' => 'Cumilla',
                'description' => '<p>Dedicated student volunteers assisting admission candidates from Cumilla with hall/mess stays and exam center guidance.</p>',
            ],
            [
                'name' => 'Chattogram Students Association, SUST',
                'district' => 'Chattogram',
                'description' => '<p>Guidance for candidates traveling from Chattogram via train or highway bus, including campus shuttle directions and stay support.</p>',
            ],
            [
                'name' => 'Dinajpur Students Association, SUST',
                'district' => 'Dinajpur',
                'description' => '<p>Assistance with Sylhet transport routes, affordable lodging near Akhalia/Modina Market, and admission-day coordination.</p>',
            ],
            [
                'name' => 'Jamalpur Students Association, SUST',
                'district' => 'Jamalpur',
                'description' => '<p>Candidate welcome booth on campus and coordination for affordable student stays near SUST Main Gate and Ambarkhana.</p>',
            ],
            [
                'name' => 'Mymensingh Students Association, SUST',
                'district' => 'Mymensingh',
                'description' => '<p>Senior volunteers helping candidates locate exam rooms across Academic Buildings A–E and nearby facilities.</p>',
            ],
            [
                'name' => 'Rajshahi Students Association, SUST',
                'district' => 'Rajshahi',
                'description' => '<p>Support desk for long-distance candidates arriving from Rajshahi division, covering bus/train transfers and hostel guidance.</p>',
            ],
            [
                'name' => 'Sylhet Divisional Students Forum, SUST',
                'district' => 'Sylhet',
                'description' => '<p>Local volunteers coordinating rapid transit info, emergency help, and city navigation for incoming examinees and guardians.</p>',
            ],
        ];

        foreach ($associations as $association) {
            Association::query()->updateOrCreate(
                ['name' => $association['name']],
                $association
            );
        }
    }

    private function seedHotels(): void
    {
        $hotels = [
            [
                'name' => 'Hotel Noorjahan Grand',
                'address' => 'Dargah Gate, Ambarkhana, Sylhet 3100',
                'phone' => '01930-111666',
                'description' => '<p>4-star hotel situated near Hazrat Shahjalal (R.) Mazar Gate with easy CNG access toward Ambarkhana and SUST (~15–20 mins).</p>',
            ],
            [
                'name' => 'Hotel Holy Gate',
                'address' => 'Dargah Gate, Sylhet 3100',
                'phone' => '0821-718928',
                'description' => '<p>Centrally located mid-range accommodation near Dargah Gate with 24-hour front desk and convenient access to Ambarkhana transport hubs.</p>',
            ],
            [
                'name' => 'Hotel Star Pacific',
                'address' => 'East Dargah Gate, Sylhet 3100',
                'phone' => '01711-000000',
                'description' => '<p>Full-service hotel in central Sylhet offering family rooms suitable for admission candidates accompanied by guardians.</p>',
            ],
            [
                'name' => 'All Season Lodge',
                'address' => 'Zindabazar / Dargah Area, Sylhet 3100',
                'phone' => null,
                'description' => '<p>Comfortable accommodation with terrace and dining options in Sylhet city, well-connected to SUST via Pathantula and Modina Market.</p>',
            ],
            [
                'name' => 'Hotel Mira Garden',
                'address' => 'Mira Bazar, Sylhet 3100',
                'phone' => null,
                'description' => '<p>Accessible lodging in Sylhet city with restaurant facilities and transport links to SUST Kumargaon campus.</p>',
            ],
        ];

        foreach ($hotels as $hotel) {
            Hotel::query()->updateOrCreate(
                ['name' => $hotel['name']],
                $hotel
            );
        }
    }

    private function seedRestaurants(): void
    {
        $restaurants = [
            [
                'name' => 'Panshi Restaurant',
                'address' => 'Jallarpar Road, Zindabazar, Sylhet 3100',
                'phone' => '01761-152939',
                'description' => '<p>Popular Sylheti traditional and Bengali dining spot known for affordable rice, vorta, fish, and meat platters. Opens early morning.</p>',
            ],
            [
                'name' => 'Pach Bhai Restaurant',
                'address' => 'Dariapara Road, Sylhet 3100',
                'phone' => '01710-459607',
                'description' => '<p>Well-known budget-friendly Bengali restaurant serving breakfast, lunch, and dinner including traditional Sylheti dishes.</p>',
            ],
            [
                'name' => 'Palki Restaurant',
                'address' => 'Shohir Plaza, East Zindabazar, Sylhet 3100',
                'phone' => '01715-396467',
                'description' => '<p>Family-friendly dining near Zindabazar serving Bengali, biryani, and Chinese cuisine.</p>',
            ],
            [
                'name' => 'Handi Restaurant',
                'address' => 'Hazrat Shahjalal Road, Sylhet 3100',
                'phone' => '01759-962096',
                'description' => '<p>Known for biryani, kebab, and family platters near Dargah Gate and Ambarkhana.</p>',
            ],
            [
                'name' => 'Bhujon Bari',
                'address' => 'Jallarpar Road, Zindabazar, Sylhet 3100',
                'phone' => '01793-670000',
                'description' => '<p>Casual Bengali dining spot in Zindabazar open from morning for breakfast and lunch.</p>',
            ],
            [
                'name' => 'SUST Central Cafeteria & Tong Area',
                'address' => 'SUST Campus, Kumargaon, Sylhet 3114',
                'phone' => null,
                'description' => '<p>On-campus snacks, tea, and budget meals convenient for candidates and guardians waiting between exam shifts.</p>',
            ],
        ];

        foreach ($restaurants as $restaurant) {
            Restaurant::query()->updateOrCreate(
                ['name' => $restaurant['name']],
                $restaurant
            );
        }
    }

    private function seedEmergencyInfos(): void
    {
        $items = [
            [
                'title' => 'National Emergency Service (Police, Fire & Ambulance)',
                'category' => 'Emergency',
                'phone' => '999',
                'description' => '<p>Bangladesh National Emergency Helpline (24/7 toll-free) for immediate police, fire service, or ambulance support anywhere in Sylhet.</p>',
            ],
            [
                'title' => 'Sylhet Metropolitan Police (SMP) Control Room',
                'category' => 'Police',
                'phone' => '01320-069998',
                'description' => '<p>Sylhet Metropolitan Police Control Room: <strong>01320-069998</strong> | SMP Hotline: <strong>01320-069999</strong>. Sylhet District Police (SP Office): <strong>01713-374366</strong>.</p>',
            ],
            [
                'title' => 'National Health Helpline (Doctor Consultation & Medical Info)',
                'category' => 'Medical',
                'phone' => '16263',
                'description' => '<p>24/7 government health helpline for medical advice and emergency ambulance coordination. For on-campus urgent care, contact the SUST Medical Centre or campus proctorial team.</p>',
            ],
            [
                'title' => 'ভর্তি পরীক্ষার দিনে যানজট ও যাতায়াত সতর্কতা',
                'category' => 'Admission Tip',
                'phone' => null,
                'description' => '<p>ভর্তি পরীক্ষার দিন আম্বরখানা, পাঠানটুলা এবং মদিনা মার্কেট থেকে সাস্ট গেট পর্যন্ত তীব্র যানজট থাকে। নির্ধারিত সময়ের অন্তত <strong>৯০ মিনিট আগে</strong> রওনা দিন এবং প্রবেশপত্র, রেজিস্ট্রেশন কার্ড ও প্রয়োজনীয় কলম সঙ্গে রাখুন।</p>',
            ],
            [
                'title' => 'সিলেটের আবহাওয়া ও শীতকালীন প্রস্তুতি',
                'category' => 'Admission Tip',
                'phone' => null,
                'description' => '<p>শীত মৌসুমে সিলেটে দেশের অন্যান্য অঞ্চলের তুলনায় শীত ও কুয়াশা বেশি থাকে। সকালের শিফটে পরীক্ষা থাকলে পর্যাপ্ত গরম কাপড় সঙ্গে নিয়ে আসুন।</p>',
            ],
            [
                'title' => 'অফিশিয়াল সাস্ট ভর্তি পোর্টাল (Official Admission Links)',
                'category' => 'Official Portal',
                'phone' => '333',
                'description' => '<p>যেকোনো আসন বিন্যাস, প্রবেশপত্র বা ফলাফল সংক্রান্ত তথ্যের জন্য শুধুমাত্র অফিশিয়াল পোর্টাল অনুসরণ করুন: <a href="https://admission.sust.edu.bd" target="_blank" rel="noopener noreferrer">admission.sust.edu.bd</a> এবং <a href="https://www.sust.edu" target="_blank" rel="noopener noreferrer">www.sust.edu</a>।</p>',
            ],
        ];

        foreach ($items as $item) {
            EmergencyInfo::query()->updateOrCreate(
                ['title' => $item['title']],
                $item
            );
        }
    }
}
