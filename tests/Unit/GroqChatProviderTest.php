<?php

namespace Tests\Unit;

use App\Services\Ai\ChatProviderException;
use App\Services\Ai\GroqChatProvider;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GroqChatProviderTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['services.groq.api_key' => 'secret-test-token', 'services.groq.model' => 'available-test-model']);
    }

    public function test_it_calls_groq_server_side_with_the_selected_model_and_a_bounded_output(): void
    {
        Http::swap(new Factory());
        Http::fake(['*' => Http::response(['choices' => [['message' => ['content' => 'Jawaban budaya.']]]])]);

        $answer = app(GroqChatProvider::class)->complete([['role' => 'user', 'content' => 'Tanya']]);

        $this->assertSame('Jawaban budaya.', $answer);
        Http::assertSent(fn ($request) => $request->url() === 'https://api.groq.com/openai/v1/chat/completions'
            && $request->hasHeader('Authorization', 'Bearer secret-test-token')
            && $request['model'] === 'available-test-model'
            && $request['max_tokens'] === 500);
    }

    public function test_it_handles_invalid_credentials_rate_limits_and_provider_failures(): void
    {
        foreach ([
            401 => 'Konfigurasi akses AI belum dapat digunakan',
            403 => 'Konfigurasi akses AI belum dapat digunakan',
            429 => 'Kuota atau batas permintaan AI sedang tercapai',
            404 => 'Model AI yang dipilih tidak tersedia',
            503 => 'Layanan AI sedang mengalami gangguan',
        ] as $status => $expectedMessage) {
            Http::swap(new Factory());
            Http::fake(['*' => Http::response([], $status)]);

            try {
                app(GroqChatProvider::class)->complete([['role' => 'user', 'content' => 'Tanya']]);
                $this->fail('Expected Groq API status '.$status.' to be handled.');
            } catch (ChatProviderException $exception) {
                $this->assertStringContainsString($expectedMessage, $exception->userMessage);
            }
        }
    }

    public function test_it_handles_network_timeout_without_retrying(): void
    {
        Http::swap(new Factory());
        Http::fake(['*' => function () { throw new ConnectionException('Connection timed out.'); }]);

        try {
            app(GroqChatProvider::class)->complete([['role' => 'user', 'content' => 'Tanya']]);
            $this->fail('Expected network failure to be converted into a user-facing error.');
        } catch (ChatProviderException $exception) {
            $this->assertStringContainsString('belum merespons', $exception->userMessage);
        }
    }
}
