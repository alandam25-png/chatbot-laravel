<?php

namespace Database\Seeders;

use App\Models\ChatbotFaq;
use Illuminate\Database\Seeder;

class ChatbotFaqSeeder extends Seeder
{
    public function run(): void
    {
        ChatbotFaq::create([
            'category' => 'matxurak',
            'keywords' => ['matxura', 'hautsi', 'erregistratu', 'intzidentzia'],
            'answer'   => 'Matxura bat erregistratzeko, joan "Matxurak" atalera, sakatu "Matxura berria", aukeratu makina eta azaldu arazoa.',
        ]);

        ChatbotFaq::create([
            'category' => 'mantentze-lanak',
            'keywords' => ['mantentze', 'plan', 'hilabete', 'astero'],
            'answer'   => 'Mantentze-planak "Mantentze-lanak" atalean daude. Bertan maiztasuna (astero, hilabetero...) ikusi eta kudeatu dezakezu.',
        ]);

        ChatbotFaq::create([
            'category' => 'makinak',
            'keywords' => ['makina', 'inbentarioa', 'zerrenda', 'kategoria'],
            'answer'   => 'Makinen inbentarioa "Makinak" atalean dago. Bertan makina bakoitzaren izena eta kategoria ikus ditzakezu.',
        ]);

        ChatbotFaq::create([
            'category' => 'aplikazioa',
            'keywords' => ['gela', 'gelak'],
            'answer'   => 'Gelak "Gelak" atalean kudeatzen dira. Makina bakoitza gela bati lotuta dago.',
        ]);
    }
}
