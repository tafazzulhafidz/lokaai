<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\Ai\ChatProvider;
use Tests\TestCase;

class LokaAssistantTest extends TestCase
{
    public function test_retrieved_culture_is_sent_to_ai_and_returned_with_real_collection_references(): void
    {
        config(['services.groq.api_key' => 'test-key', 'services.groq.model' => 'test-model']);
        $provider = new FakeChatProvider('Ringkasan entri menyebut kisah Sangkuriang sebagai salah satu versi tradisi tutur Sunda.');
        $this->app->instance(ChatProvider::class, $provider);

        $this->actingAs(new User(['id' => 27, 'name' => 'Demo']))
            ->post(route('dashboard.ask'), ['question' => 'Ceritakan legenda Sangkuriang berdasarkan sumber yang tersedia.'])
            ->assertRedirect(route('dashboard.chat'));

        $this->assertStringContainsString('Legenda Sangkuriang', $provider->messages[0]['content']);
        $this->get(route('dashboard.chat'))
            ->assertOk()
            ->assertSee('DIBANTU GROQ')
            ->assertSee('Legenda Sangkuriang')
            ->assertSee('data demo / belum diverifikasi');
    }

    public function test_missing_and_out_of_scope_references_return_a_safe_collection_fallback_without_calling_ai(): void
    {
        $provider = new FakeChatProvider('Jawaban ini tidak boleh digunakan.');
        $this->app->instance(ChatProvider::class, $provider);

        $this->actingAs(new User(['id' => 28, 'name' => 'Demo']))
            ->post(route('dashboard.ask'), ['question' => 'Berapa harga saham Apple hari ini?'])
            ->assertRedirect(route('dashboard.chat'));

        $this->assertSame([], $provider->messages);
        $this->get(route('dashboard.chat'))
            ->assertOk()
            ->assertSee('belum menemukan entri koleksi yang cukup relevan')
            ->assertDontSee('Jawaban ini tidak boleh digunakan');
    }

    public function test_follow_up_question_receives_recent_session_context(): void
    {
        config(['services.groq.api_key' => 'test-key', 'services.groq.model' => 'test-model']);
        $provider = new FakeChatProvider('Jawaban singkat dari referensi koleksi.');
        $this->app->instance(ChatProvider::class, $provider);
        $user = new User(['id' => 29, 'name' => 'Demo']);

        $this->actingAs($user)->post(route('dashboard.ask'), ['question' => 'Apa isi legenda Sangkuriang?']);
        $this->post(route('dashboard.ask'), ['question' => 'Jelaskan lagi bagian itu.']);

        $this->assertStringContainsString('Apa isi legenda Sangkuriang?', json_encode($provider->messages, JSON_UNESCAPED_UNICODE));
        $this->get(route('dashboard.chat'))->assertSee('Jelaskan lagi bagian itu.');
    }

    public function test_chat_submission_is_rate_limited(): void
    {
        $provider = new FakeChatProvider('Jawaban demo.');
        $this->app->instance(ChatProvider::class, $provider);
        $this->actingAs(new User(['id' => 30, 'name' => 'Demo']));

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('dashboard.ask'), ['question' => 'Apa itu Sangkuriang?'])->assertRedirect(route('dashboard.chat'));
        }

        $this->post(route('dashboard.ask'), ['question' => 'Apa itu Sangkuriang?'])->assertTooManyRequests();
    }

    public function test_question_length_is_validated_before_retrieval_or_ai_call(): void
    {
        $provider = new FakeChatProvider('Jawaban tidak boleh dipanggil.');
        $this->app->instance(ChatProvider::class, $provider);

        $this->actingAs(new User(['id' => 31, 'name' => 'Demo']))
            ->from(route('dashboard.chat'))
            ->post(route('dashboard.ask'), ['question' => str_repeat('x', 501)])
            ->assertRedirect(route('dashboard.chat'))
            ->assertSessionHasErrors('question');

        $this->assertSame([], $provider->messages);
    }
}

class FakeChatProvider implements ChatProvider
{
    public array $messages = [];

    public function __construct(private readonly string $answer) {}

    public function complete(array $messages): string
    {
        $this->messages = $messages;
        return $this->answer;
    }
}
