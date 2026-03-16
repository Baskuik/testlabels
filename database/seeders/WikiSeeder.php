<?php

namespace Database\Seeders;

use App\Models\Wiki;
use App\Models\WikiLabel;
use Illuminate\Database\Seeder;

class WikiSeeder extends Seeder
{
    public function run(): void
    {
        // Maak een paar Wiki's aan
        $wiki1 = Wiki::create(['wiki_name' => 'IT Documentatie']);
        $wiki2 = Wiki::create(['wiki_name' => 'HR Handboek']);
        $wiki3 = Wiki::create(['wiki_name' => 'Project Marketing']);

        // Voeg direct wat labels toe aan de eerste Wiki
        WikiLabel::create([
            'wiki_id' => $wiki1->id,
            'label_name' => 'Server Instellingen',
            'label_active' => 'ja',
        ]);

        WikiLabel::create([
            'wiki_id' => $wiki1->id,
            'label_name' => 'Wachtwoord Beleid',
            'label_active' => 'ja',
        ]);

        // Een label voor de tweede Wiki (inactief om te testen)
        WikiLabel::create([
            'wiki_id' => $wiki2->id,
            'label_name' => 'Oude Vakantieregeling',
            'label_active' => 'nee',
        ]);
    }
}