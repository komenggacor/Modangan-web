<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class SiteSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $settings = [
            // Homepage
            'homepage.hero_image_url' => 'https://images.unsplash.com/photo-1505228395891-9a51e7e86bf6?q=80&w=1933&auto=format&fit=crop',
            'homepage.badge_text' => 'Hidden Gem Malang Selatan',
            'homepage.main_title_html' => 'Jelajahi Keindahan <br> Pantai Modangan',
            'homepage.intro_text' => 'Perpaduan harmonis antara deburan ombak laut selatan, hutan pinus yang asri, dan bukit paralayang yang menantang adrenalin.',

            // Karcis & Video
            'ticket.entry_price' => '10000',
            'ticket.parking_motor_price' => '5000',
            'ticket.parking_car_price' => '10000',
            'promo.youtube_embed_url' => 'https://www.youtube.com/embed/ScMzIvxBSi4',

            // Contact
            'contact.address' => 'Dusun Kalitekuk, Desa Sumberoto, Kec. Donomulyo, Kab. Malang, Jawa Timur',
            'contact.phone' => '+62 812-3456-7890',
            'contact.email' => 'info@pantaimodangan.com',

            // Social
            'social.instagram_url' => '#',
            'social.facebook_url' => '#',
            'social.youtube_url' => '#',

            // Maps
            'maps.embed_src' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15786.123456789!2d112.123456!3d-8.456789!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zOMKwMjcnMjQuNCJTIDExMsKwMjQnNTYuNyJF!5e0!3m2!1sen!2sid!4v1600000000000!5m2!1sen!2sid',
        ];

        $rows = [];
        foreach ($settings as $key => $value) {
            $rows[] = [
                'key' => $key,
                'value' => $value,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('site_settings')->upsert(
            $rows,
            ['key'],
            ['value', 'updated_at']
        );
    }
}
