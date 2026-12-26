<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

/** Default settings, taken from the mockups. The admin edits them under /admin/settings. */
class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'site_name' => 'GMA Consulting',
            'tagline' => ['fr' => 'Créons l’étincelle', 'en' => 'Let’s create the spark'],
            'phones' => ['+227 20 00 00 00'],
            'emails' => ['contact@gmaconsulting.com'],
            'address' => ['fr' => 'Niamey, Niger', 'en' => 'Niamey, Niger'],
            'whatsapp_number' => '22720000000',
            'map_embed' => null,
            'social_links' => [
                'facebook' => null,
                'linkedin' => null,
                'youtube' => null,
                'instagram' => null,
            ],
            'footer_text' => [
                'fr' => 'Cabinet de conseil basé au Niger, accompagnant les organisations en expertise, gestion de projets, communication et solutions promotionnelles.',
                'en' => 'A consulting firm based in Niger, supporting organizations with expertise, project management, communication and promotional solutions.',
            ],
            'seo_title' => ['fr' => 'GMA Consulting', 'en' => 'GMA Consulting'],
            'seo_description' => [
                'fr' => 'Cabinet de conseil au Niger : expertise, gestion de projets, communication et produits promotionnels.',
                'en' => 'Consulting firm in Niger: expertise, project management, communication and promotional products.',
            ],
            'ga4_id' => null,
            'notification_email' => env('GMA_NOTIFICATION_EMAIL'),
        ];

        foreach ($defaults as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
