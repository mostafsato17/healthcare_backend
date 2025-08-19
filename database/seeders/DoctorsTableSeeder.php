<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DoctorsTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('doctors')->insert([
            [
                "doctor_name"   => "Dr. Sarah Johnson",
                "specialty"     => "Cardiologist",
                "location"      => "100m away",
                "about"         => "Specialist in heart health with over 10 years of experience in treating cardiovascular diseases.",
                "doctor_photo"  => "https://randomuser.me/api/portraits/women/44.jpg",
                "rating"        => 5,
            ],
            [
                "doctor_name"   => "Dr. Ahmed Mansour",
                "specialty"     => "Dermatologist",
                "location"      => "250m away",
                "about"         => "Expert in skin, hair, and nail conditions. Focus on modern dermatological treatments.",
                "doctor_photo"  => "https://randomuser.me/api/portraits/men/32.jpg",
                "rating"        => 4,
            ],
            [
                "doctor_name"   => "Dr. Emily Carter",
                "specialty"     => "Pediatrician",
                "location"      => "566m away",
                "about"         => "Caring pediatrician with a passion for child health and wellness.",
                "doctor_photo"  => "https://randomuser.me/api/portraits/women/68.jpg",
                "rating"        => 5,
            ],
            [
                "doctor_name"   => "Dr. John Williams",
                "specialty"     => "Orthopedic Surgeon",
                "location"      => "780m away",
                "about"         => "Specialist in bone, joint, and muscle treatments with extensive surgical experience.",
                "doctor_photo"  => "https://randomuser.me/api/portraits/men/15.jpg",
                "rating"        => 4,
            ],
            [
                "doctor_name"   => "Dr. Layla Hassan",
                "specialty"     => "Neurologist",
                "location"      => "950m away",
                "about"         => "Focused on diagnosing and treating nervous system disorders.",
                "doctor_photo"  => "https://randomuser.me/api/portraits/women/21.jpg",
                "rating"        => 5,
            ],
        ]);
    }
}
