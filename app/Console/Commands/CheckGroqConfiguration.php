<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class CheckGroqConfiguration extends Command
{
    protected $signature = 'groq:check';
    protected $description = 'Periksa apakah GROQ_MODEL tersedia dengan konfigurasi akun saat ini';

    public function handle(): int
    {
        $key = config('services.groq.api_key');
        $model = config('services.groq.model');
        if (!$key || !$model) {
            $this->error('Isi GROQ_API_KEY dan GROQ_MODEL di environment server terlebih dahulu.');
            return self::FAILURE;
        }

        try {
            $response = Http::acceptJson()->withToken($key)->connectTimeout(4)->timeout(10)
                ->get('https://api.groq.com/openai/v1/models');
        } catch (ConnectionException) {
            $this->error('Tidak dapat tersambung ke Groq. Periksa jaringan server lalu coba lagi.');
            return self::FAILURE;
        }

        if (!$response->successful()) {
            $message = match ($response->status()) {
                401, 403 => 'Groq menolak akses. Periksa GROQ_API_KEY dan izin akun.',
                429 => 'Daftar model sedang terkena batas permintaan Groq. Coba lagi nanti.',
                default => 'Groq tidak dapat memeriksa daftar model saat ini (HTTP '.$response->status().').',
            };
            $this->error($message);
            return self::FAILURE;
        }

        $available = collect($response->json('data', []))->contains(fn ($item) => ($item['id'] ?? null) === $model);
        if (!$available) {
            $this->error('GROQ_MODEL tidak muncul pada daftar model yang tersedia untuk kunci ini.');
            return self::FAILURE;
        }

        $this->info('Konfigurasi berhasil: GROQ_MODEL tersedia untuk akun Groq ini.');
        return self::SUCCESS;
    }
}
