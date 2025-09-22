<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RejectReasonSeeder extends Seeder
{
    public function run(): void
    {
        $reasons = [
            'Finger quality too low',
            'Invalid Aadhaar Number',
            'Biometric not Match',
            'No Reply to Message',
            'Already this Mobile No is Linked with Aadhaar',
            'Documents not Proper',
            'Aadhaar Suspended',
            'Aadhaar Locked',
            'Aadhaar Biometric not Up to date',
            'Insufficient or Incorrect documents',
            'Mismatch with Supporting documents',
            'Incorrect Mobile No and Aadhaar details',
            'Proof of Identity not clear or invalid',
            'Proof of Address not Clear or invalid',
            'Proof of Birth not clear or invalid',
            'Child Photo not Clear',
            'Birth Certificate not Clear',
            'Parents finger did not match',
            'Parents finger quality too low',
            'Age below 5 yrs',
            'Biometric not uptodate',
            'OTP FAILED or OTP TIME OVER',
            'CHILD PHOTO FAT RAHA HAI',
            'CHILD PHOTO PAR LIGHT KAM HAI',
            'CHILD PHOTO YELLOW LOW QUALTIY',
            'LIGHT ON HEAD OF CHILD',
            'CHILD PHOTO SIDE SE KAT RHA HAI',
            'PLEASE UPLOAD CLEAR AND HIGH QUALTIY CHILD PHOTO IN GOOD LIGHT',
            'CHILD PHOTO LOW SIZE VERY LOW QUALITY',
            'CHILD PHOTO BLUR',
            'CHILD PHOTO ABOVE 5 YRS NOT ALLOWED',
            'CHILD AGE ABOVE 5 YRS NOT ALLOWED',
            'Other',
        ];

        foreach ($reasons as $text) {
            DB::table('reject_reasons')->updateOrInsert(
                ['slug' => Str::slug($text)],
                ['reason' => $text]
            );
        }
    }
}


