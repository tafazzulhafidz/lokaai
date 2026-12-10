<?php

namespace App\Services\Ai;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class GroqChatProvider implements ChatProvider
{
    public function complete(array $messages): string
    {
        $apiKey = config('services.groq.api_key');
        $model = config('services.groq.model');

        if (!$apiKey || !$model) {
            throw new ChatProviderException('Layanan AI belum dikonfigurasi. Silakan gunakan koleksi budaya untuk sementara.', 'Groq credentials are missing.');
        }

        try {
            $response = Http::acceptJson()
                ->withToken($apiKey)
                ->connectTimeout(5)
                ->timeout(20)
                ->post('https://api.groq.com/openai/v1/chat/completions', [
                    'model' => $model,
                    'messages' => $messages,
                    'temperature' => 0.2,
                    'max_tokens' => 500,
                ]);
        } catch (ConnectionException $exception) {
            throw new ChatProviderException('Layanan AI belum merespons. Silakan coba lagi beberapa saat.', 'Groq connection timeout or network failure.');
        }

        if ($response->successful()) {
            $content = $response->json('choices.0.message.content');
            $answer = is_string($content) ? trim($content) : '';
            if ($answer !== '') {
                return mb_substr($answer, 0, 2500);
            }

            throw new ChatProviderException('LokaAI belum menerima jawaban yang bisa ditampilkan. Silakan coba lagi.', 'Groq returned an empty completion.');
        }

        $message = match ($response->status()) {
            401, 403 => 'Konfigurasi akses AI belum dapat digunakan. Silakan periksa pengaturan layanan.',
            429 => 'Kuota atau batas permintaan AI sedang tercapai. Silakan coba lagi nanti.',
            400, 404 => 'Model AI yang dipilih tidak tersedia untuk konfigurasi ini. Periksa GROQ_MODEL dengan perintah pemeriksaan.',
            408, 504 => 'Layanan AI terlalu lama merespons. Silakan coba lagi.',
            default => $response->serverError()
                ? 'Layanan AI sedang mengalami gangguan. Silakan coba lagi nanti.'
                : 'Layanan AI belum dapat menjawab saat ini. Silakan coba lagi.',
        };

        throw new ChatProviderException($message, 'Groq returned HTTP '.$response->status().'.');
    }
}
