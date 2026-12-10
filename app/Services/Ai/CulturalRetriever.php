<?php

namespace App\Services\Ai;

use App\Models\CulturalEntry;
use App\Support\CulturalCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Throwable;

class CulturalRetriever
{
    private const SEARCH_FIELDS = ['title', 'category', 'region', 'province', 'summary', 'content', 'meaning'];

    private const STOP_WORDS = [
        'apa', 'bagaimana', 'siapa', 'kapan', 'dimana', 'mengapa', 'jelaskan', 'ceritakan', 'tentang',
        'makna', 'arti', 'budaya', 'daerah', 'ini', 'itu', 'yang', 'dan', 'atau', 'dari', 'untuk',
        'dengan', 'pada', 'dalam', 'berdasarkan', 'sumber', 'tersedia', 'saya', 'lagi', 'lebih',
        'dong', 'ya', 'kah', 'adalah', 'bisa', 'diketahui', 'koleksi', 'lokaai',
    ];

    /** @return Collection<int, array<string, mixed>> */
    public function retrieve(string $query, ?string $contextSlug = null): Collection
    {
        $tokens = $this->tokens($query);
        if (!$tokens && !$contextSlug) {
            return collect();
        }

        $entries = $this->publishedEntries($tokens, $contextSlug);

        return $this->rank($entries, $tokens, $contextSlug);
    }

    /** @return array<int, string> */
    private function tokens(string $query): array
    {
        return collect(preg_split('/[^\pL\pN]+/u', mb_strtolower($query)) ?: [])
            ->filter(fn (string $word) => mb_strlen($word) > 2 && !in_array($word, self::STOP_WORDS, true))
            ->unique()
            ->take(12)
            ->values()
            ->all();
    }

    /** @return array<int, array<string, mixed>> */
    private function publishedEntries(array $tokens, ?string $contextSlug): array
    {
        if (app()->environment('testing')) {
            return CulturalCollection::all();
        }

        try {
            if (!Schema::hasTable('cultural_entries')) {
                return CulturalCollection::all();
            }

            $query = CulturalEntry::query()
                ->where(fn ($visible) => $visible->whereNull('contribution_id')->orWhereNotNull('published_at'));

            if ($tokens) {
                $query->where(function ($search) use ($tokens, $contextSlug) {
                    foreach ($tokens as $token) {
                        $search->orWhere(function ($term) use ($token) {
                            foreach (self::SEARCH_FIELDS as $field) {
                                $term->orWhereRaw('LOWER('.$field.') LIKE ?', ['%'.mb_strtolower($token).'%']);
                            }
                        });
                    }
                    if ($contextSlug) {
                        $search->orWhere('slug', $contextSlug);
                    }
                });
            } elseif ($contextSlug) {
                $query->where('slug', $contextSlug);
            } else {
                return [];
            }

            return $query->select([
                'title', 'slug', 'category', 'region', 'province', 'summary', 'content', 'meaning',
                'source_name', 'source_url', 'verification_status',
            ])->limit(50)->get()->toArray();
        } catch (Throwable) {
            // If the remote database is unavailable, use only the explicitly labeled local demo collection.
            return CulturalCollection::all();
        }
    }

    /** @return Collection<int, array<string, mixed>> */
    private function rank(array $entries, array $tokens, ?string $contextSlug): Collection
    {
        $weights = ['title' => 6, 'category' => 3, 'region' => 3, 'province' => 2, 'summary' => 2, 'content' => 1, 'meaning' => 1];

        return collect($entries)
            ->map(function ($entry) use ($tokens, $weights) {
                $entry = is_array($entry) ? $entry : $entry->toArray();
                $score = 0;
                $matchedTerms = 0;
                $strongMatch = false;
                foreach ($tokens as $token) {
                    $matched = false;
                    foreach ($weights as $field => $weight) {
                        $value = mb_strtolower((string) ($entry[$field] ?? ''));
                        if (preg_match('/(?<![\pL\pN])'.preg_quote($token, '/').'(?![\pL\pN])/u', $value) === 1) {
                            $score += $weight;
                            $matched = true;
                            if (in_array($field, ['title', 'category', 'region', 'province'], true)) {
                                $strongMatch = true;
                            }
                        }
                    }
                    if ($matched) $matchedTerms++;
                }
                $entry['_score'] = $score;
                $entry['_matched_terms'] = $matchedTerms;
                $entry['_strong_match'] = $strongMatch;

                return $entry;
            })
            ->filter(fn (array $entry) => ($entry['_strong_match'] || $entry['_matched_terms'] >= 2)
                || ($contextSlug && ($entry['slug'] ?? null) === $contextSlug))
            ->sort(function (array $left, array $right) use ($contextSlug) {
                $leftIsContext = $contextSlug && ($left['slug'] ?? null) === $contextSlug;
                $rightIsContext = $contextSlug && ($right['slug'] ?? null) === $contextSlug;
                if ($leftIsContext !== $rightIsContext) return $leftIsContext ? -1 : 1;
                return $right['_score'] <=> $left['_score'];
            })
            ->take(3)
            ->map(function (array $entry) {
                unset($entry['_score']);
                unset($entry['_matched_terms']);
                unset($entry['_strong_match']);
                return $entry;
            })
            ->values();
    }
}
