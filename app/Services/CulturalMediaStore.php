<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class CulturalMediaStore
{
    private function remote(): bool
    {
        return config('services.cultural_media.driver') === 'supabase';
    }

    private function disk()
    {
        return Storage::disk(config('services.cultural_media.disk', 'culture_media'));
    }

    private function storageUrl(string $path = ''): string
    {
        $base = rtrim((string) config('services.cultural_media.supabase_url'), '/');
        $bucket = rawurlencode((string) config('services.cultural_media.supabase_bucket'));
        $object = implode('/', array_map('rawurlencode', explode('/', ltrim($path, '/'))));

        return $base.'/storage/v1/object/'.$bucket.($object !== '' ? '/'.$object : '');
    }

    private function headers(): array
    {
        $key = (string) config('services.cultural_media.supabase_key');
        if (!$key || !config('services.cultural_media.supabase_url') || !config('services.cultural_media.supabase_bucket')) {
            throw new RuntimeException('Penyimpanan foto Supabase belum dikonfigurasi.');
        }

        return ['Authorization' => 'Bearer '.$key, 'apikey' => $key];
    }

    public function store(UploadedFile $file): string
    {
        if (!$this->remote()) {
            $path = $file->store('contributions', config('services.cultural_media.disk', 'culture_media'));
            if (!$path) throw new RuntimeException('Foto tidak dapat disimpan.');
            return $path;
        }

        $path = 'contributions/'.str_replace('\\', '', $file->hashName());
        $contents = file_get_contents($file->getRealPath());
        if ($contents === false) throw new RuntimeException('Foto tidak dapat dibaca.');

        $response = Http::withHeaders($this->headers())
            ->withHeaders(['x-upsert' => 'false', 'cache-control' => '3600'])
            ->timeout(45)
            ->withBody($contents, $file->getMimeType() ?: 'application/octet-stream')
            ->post($this->storageUrl($path));

        if (!$response->successful()) throw new RuntimeException('Foto tidak dapat dikirim ke Supabase Storage.');

        return $path;
    }

    public function delete(string $path): void
    {
        if (!$this->remote()) {
            $this->disk()->delete($path);
            return;
        }

        $response = Http::withHeaders($this->headers())
            ->timeout(20)
            ->withBody(json_encode(['prefixes' => [$path]], JSON_THROW_ON_ERROR), 'application/json')
            ->delete($this->storageUrl());

        if (!$response->successful()) throw new RuntimeException('Foto sementara tidak dapat dibersihkan.');
    }

    /** @return array{stream: resource, mime: string} */
    public function read(string $path): array
    {
        if (!$this->remote()) {
            $disk = $this->disk();
            abort_unless($disk->exists($path), 404);
            $stream = $disk->readStream($path);
            abort_unless(is_resource($stream), 404);

            return ['stream' => $stream, 'mime' => $disk->mimeType($path) ?: 'application/octet-stream'];
        }

        $response = Http::withHeaders($this->headers())->timeout(30)->get($this->storageUrl($path));
        abort_unless($response->successful(), 404);
        $stream = fopen('php://temp', 'r+');
        fwrite($stream, $response->body());
        rewind($stream);

        return ['stream' => $stream, 'mime' => $response->header('Content-Type') ?: 'application/octet-stream'];
    }
}
