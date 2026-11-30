<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ChatbotFaq;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChatbotController extends Controller
{
    // Palabras que activan el aviso de seguridad
    private array $peligrosas = ['konpondu', 'desmuntatu', 'arreglar', 'reparar'];

    public function ask(Request $request)
    {
        $data = $request->validate([
            'message' => 'required|string|max:300',
        ]);

        // Pasamos a minúsculas y quitamos acentos
        $text = Str::of($data['message'])->lower()->ascii()->toString();

        // 1) Límite de seguridad
        foreach ($this->peligrosas as $palabra) {
            if (str_contains($text, $palabra)) {
                return response()->json([
                    'found'  => false,
                    'answer' => 'Ezin dizut makinak konpontzeko jarraibiderik eman, arriskutsua izan daiteke. Jarri harremanetan teknikari batekin.',
                ]);
            }
        }

        // 2) Buscar la mejor respuesta
        $best = null;
        $bestScore = 0;

        foreach (ChatbotFaq::all() as $faq) {
            $score = 0;
            foreach ($faq->keywords as $kw) {
                $kw = Str::of($kw)->lower()->ascii()->toString();
                if (str_contains($text, $kw)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $faq;
            }
        }

        if ($best) {
            return response()->json(['found' => true, 'answer' => $best->answer]);
        }

        // 3) No sabe: deriva a una persona
        return response()->json([
            'found'  => false,
            'answer' => 'Ez dakit galdera horri erantzuten. Jarri harremanetan arduradunarekin.',
        ]);
    }
}
