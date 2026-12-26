<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

/**
 * Default settings. Contact details are the client's real ones (architecture doc, "Client details for settings");
 * the rest comes from the mockups. The admin edits them under /admin/settings.
 */
class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'site_name' => 'GMA Consulting',
            'tagline' => ['fr' => 'Créons l’étincelle', 'en' => 'Let’s create the spark'],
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

        // Real client contact details: always written, so they replace the mockup placeholders.
        $contact = [
            'phones' => ['+227 96 61 74 08', '+227 98 96 70 42'],
            'emails' => ['infogmaconsulting@gmail.com'],
            'address' => ['fr' => 'Quartier RYAD, Niamey, Niger', 'en' => 'Quartier RYAD, Niamey, Niger'],
            'whatsapp_number' => '22796617408',
        ];

        foreach ($contact as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        foreach ($defaults as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
