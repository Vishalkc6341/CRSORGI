<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\ProofOfData;

class ProofSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            "AADHAAR Card issued by the Unique Identification Authority of India",
            "Elector's photo identity card",
            "Driving License",
            "Passport",
            "Birth Certificate issued by the Municipal Authority or any office authorized to issue Birth and Death Certificate by the Registrar of Birth and Death of the Indian Consulate",
            "Matriculation certificate",
            "Marriage certificate issued by Registrar of Marriages",
            "Pension payment order",
            "Domicile certificate issued by the Government",
            "Affidavit sworn before a magistrate stating the date of birth",
            "Matriculation Marksheet of recognised board",
            "Photo identity Card issued by the Central Government or State Government or Public Sector Undertaking",
            "Central Government Health Scheme Card",
            "Ex-Servicemen Contributory Health Scheme photo card",
        ];

        foreach ($items as $name) {
            ProofOfData::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['proof_name' => $name]
            );
        }
    }
}


