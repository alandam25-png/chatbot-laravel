<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ChatbotFaq;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotController extends Controller
{
    public function ask(Request $request)
    {
        $data = $request->validate([
            'messages' => 'required|array|min:1|max:20',
            'messages.*.role' => 'required|in:user,model',
            'messages.*.text' => 'required|string|max:3000',
        ]);

        // Información de la aplicación (tabla chatbot_faqs) como contexto
        $faqs = ChatbotFaq::all()
            ->map(fn ($f) => "- {$f->answer}")
            ->implode("\n");

        $system = "Eres un asistente virtual de una aplicación de mantenimiento industrial. "
            . "Responde a CUALQUIER pregunta del usuario (generales, técnicas o sobre la aplicación), "
            . "siempre en el idioma en que te escriba, de forma sencilla y clara. "
            . "En cuestiones de maquinaria da información general y segura, sin instrucciones peligrosas de reparación, "
            . "y recomienda contactar con un técnico cualificado cuando sea necesario. "
            . "Responde de forma breve (máximo unas 150 palabras), con párrafos cortos o listas simples y sin tablas. "
            . "Sobre el funcionamiento de la aplicación, usa solo la información proporcionada abajo; "
            . "si no la tienes, dilo y no inventes pantallas ni funciones. "
            . "Información de la aplicación que puedes usar cuando venga al caso:\n{$faqs}";

        $messages = [['role' => 'system', 'content' => $system]];

        foreach ($data['messages'] as $message) {
            $messages[] = [
                'role' => $message['role'] === 'model' ? 'assistant' : 'user',
                'content' => $message['text'],
            ];
        }

        try {
            $response = Http::withToken(config('services.groq.key'))
                ->timeout(60)
                ->post('https://api.groq.com/openai/v1/chat/completions', [
                    'model' => config('services.groq.model'),
                    'messages' => $messages,
                    'temperature' => 0.7,
                    // gpt-oss "piensa" antes de responder y eso gasta tokens:
                    // con pocos tokens puede devolver la respuesta vacía.
                    'max_completion_tokens' => 2000,
                    'reasoning_effort' => 'low',
                ]);

            if (!$response->successful()) {
                Log::error('Error en Groq: ' . $response->status() . ' - ' . $response->body());

                return response()->json([
                    'answer' => 'No he podido generar una respuesta.',
                ], 502);
            }

            $answer = trim((string) $response->json('choices.0.message.content'));

            if ($answer === '') {
                Log::warning('Groq devolvió respuesta vacía: ' . $response->body());
                $answer = 'No he podido generar una respuesta, inténtalo de nuevo.';
            }

            return response()->json(['found' => true, 'answer' => $answer]);

        } catch (\Exception $e) {
            Log::error('Error de conexión con Groq: ' . $e->getMessage());

            return response()->json([
                'answer' => 'No se ha podido conectar con la inteligencia artificial.',
            ], 502);
        }
    }
}
