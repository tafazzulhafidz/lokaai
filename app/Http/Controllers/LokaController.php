<?php

namespace App\Http\Controllers;

use App\Models\Contribution;
use App\Models\CulturalEntry;
use App\Models\User;
use App\Services\Ai\ChatProvider;
use App\Services\Ai\ChatProviderException;
use App\Services\Ai\CulturalRetriever;
use App\Services\CulturalMediaStore;
use App\Support\CulturalCollection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class LokaController extends Controller
{
    private const CATEGORIES = ['Cerita Rakyat', 'Peribahasa', 'Bahasa Daerah', 'Tradisi', 'Kesenian', 'Kuliner', 'Kerajinan', 'Arsitektur Tradisional', 'Lainnya'];

    private const PROVINCES = [
        'Aceh', 'Sumatera Utara', 'Sumatera Barat', 'Riau', 'Kepulauan Riau', 'Jambi', 'Sumatera Selatan',
        'Kepulauan Bangka Belitung', 'Bengkulu', 'Lampung', 'DKI Jakarta', 'Jawa Barat', 'Jawa Tengah',
        'DI Yogyakarta', 'Jawa Timur', 'Banten', 'Bali', 'Nusa Tenggara Barat', 'Nusa Tenggara Timur',
        'Kalimantan Barat', 'Kalimantan Tengah', 'Kalimantan Selatan', 'Kalimantan Timur', 'Kalimantan Utara',
        'Sulawesi Utara', 'Gorontalo', 'Sulawesi Tengah', 'Sulawesi Barat', 'Sulawesi Selatan', 'Sulawesi Tenggara',
        'Maluku', 'Maluku Utara', 'Papua', 'Papua Barat', 'Papua Selatan', 'Papua Tengah', 'Papua Pegunungan', 'Papua Barat Daya',
    ];

    private ?bool $cultureDatabaseReady = null;

    private function cultureDatabaseReady(): bool
    {
        if ($this->cultureDatabaseReady !== null) return $this->cultureDatabaseReady;
        try {
            return $this->cultureDatabaseReady = \Illuminate\Support\Facades\Schema::hasTable('cultural_entries');
        } catch (Throwable) {
            return $this->cultureDatabaseReady = false;
        }
    }

    private function sampleCulture(): array { return CulturalCollection::all(); }

    private function allCulture()
    {
        if (app()->environment('testing') || !$this->cultureDatabaseReady()) return collect($this->sampleCulture());
        try {
            $query = CulturalEntry::query()->where(function (Builder $query) {
                $query->whereNull('contribution_id')->orWhereNotNull('published_at');
            });
            return $query->exists() ? $query : collect($this->sampleCulture());
        } catch (Throwable) {
            return collect($this->sampleCulture());
        }
    }

    private function findCulture(string $slug)
    {
        $culture = $this->allCulture();
        $found = $culture instanceof Builder ? $culture->where('slug', $slug)->firstOrFail() : $culture->firstWhere('slug', $slug);
        abort_unless($found, 404);
        return $found;
    }

    public function landing()
    {
        return view('landing', ['entries' => collect($this->sampleCulture())->take(4)]);
    }

    public function about() { return view('about'); }

    public function login(Request $request)
    {
        $destination = $request->query('redirect');
        if (is_string($destination) && str_starts_with($destination, '/') && !str_starts_with($destination, '//')) {
            $request->session()->put('url.intended', url($destination));
        }
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate(['email' => 'required|email', 'password' => 'required|string']);
        if (auth()->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard.home'));
        }
        return back()->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])->onlyInput('email');
    }

    public function register() { return view('auth.register'); }

    public function storeUser(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:120', 'email' => 'required|email|max:255|unique:users,email', 'password' => 'required|string|min:8|confirmed', 'agreement' => 'accepted']);
        $user = User::create(['name' => $data['name'], 'email' => $data['email'], 'password' => Hash::make($data['password'])]);
        auth()->login($user);
        $request->session()->regenerate();
        return redirect()->route('dashboard.home');
    }

    public function forgot() { return view('auth.forgot'); }

    public function sendReset(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        Password::sendResetLink($request->only('email'));
        return back()->with('status', 'Jika alamat tersebut terdaftar, instruksi pemulihan akan dikirimkan.');
    }

    public function resetForm(Request $request, string $token) { return view('auth.reset', ['token' => $token, 'email' => $request->query('email')]); }

    public function resetPassword(Request $request)
    {
        $data = $request->validate(['token' => 'required', 'email' => 'required|email', 'password' => 'required|string|min:8|confirmed']);
        $status = Password::reset($data, function ($user, $password) {
            $user->forceFill(['password' => Hash::make($password)])->setRememberToken(Str::random(60));
            $user->save();
        });
        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', 'Kata sandi berhasil diperbarui. Silakan masuk.')
            : back()->withErrors(['email' => 'Tautan reset tidak valid atau sudah kedaluwarsa.'])->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function dashboard()
    {
        // A varied starter selection keeps the personalized home page nationally representative.
        $featured = collect($this->sampleCulture())->take(4);
        return view('dashboard.home', ['entries' => $featured]);
    }

    public function catalog(Request $request)
    {
        $culture = $this->allCulture();
        if ($culture instanceof Builder) {
            $culture->when($request->filled('q'), fn ($query) => $query->where(function ($search) use ($request) {
                $term = '%'.$request->string('q')->toString().'%';
                $search->where('title', 'like', $term)->orWhere('summary', 'like', $term)->orWhere('content', 'like', $term);
            }))->when($request->filled('category'), fn ($query) => $query->where('category', $request->query('category')))
                ->when($request->filled('region'), fn ($query) => $query->whereRaw('LOWER(region) LIKE ?', ['%'.mb_strtolower($request->query('region')).'%']))
                ->when($request->filled('province'), fn ($query) => $query->where('province', $request->query('province')));
            $culture = match ($request->query('sort')) {
                'title' => $culture->orderBy('title'),
                'region' => $culture->orderBy('province')->orderBy('region'),
                default => $culture->latest(),
            };
            $culture = $culture->paginate(12)->withQueryString();
        } else {
            $culture = $culture->filter(function ($item) use ($request) {
                $text = mb_strtolower(implode(' ', [$item['title'], $item['summary'], $item['content'], $item['category'], $item['region'], $item['province']]));
                return (!$request->filled('q') || str_contains($text, mb_strtolower($request->query('q'))))
                    && (!$request->filled('category') || $item['category'] === $request->query('category'))
                    && (!$request->filled('region') || str_contains(mb_strtolower($item['region']), mb_strtolower($request->query('region'))))
                    && (!$request->filled('province') || $item['province'] === $request->query('province'));
            })->values();
            if ($request->query('sort') === 'title') $culture = $culture->sortBy('title')->values();
            if ($request->query('sort') === 'region') $culture = $culture->sortBy(fn ($item) => $item['province'].$item['region'])->values();
        }
        return view('dashboard.catalog', ['entries' => $culture, 'categories' => self::CATEGORIES, 'provinces' => self::PROVINCES]);
    }

    public function detail(string $slug)
    {
        $entry = $this->findCulture($slug);
        $all = $this->allCulture();
        $related = $all instanceof Builder ? $all->where('slug', '!=', $slug)->limit(3)->get() : $all->where('slug', '!=', $slug)->take(3)->values();
        return view('dashboard.detail', ['entry' => $entry, 'related' => $related]);
    }

    public function chat(Request $request)
    {
        $context = null;
        if ($request->filled('context')) {
            $all = $this->allCulture();
            $context = $all instanceof Builder ? $all->where('slug', $request->query('context'))->first() : $all->firstWhere('slug', $request->query('context'));
        }
        return view('dashboard.chat', [
            'context' => $context,
            'history' => $request->session()->get('lokaai.chat', []),
        ]);
    }

    public function ask(Request $request, CulturalRetriever $retriever, ChatProvider $provider)
    {
        $data = $request->validate(['question' => 'required|string|max:500', 'context' => 'nullable|string|max:180']);
        $history = $request->session()->get('lokaai.chat', []);
        $recentQuestions = collect($history)->take(-3)->pluck('question')->all();
        $retrievalQuery = implode(' ', [...$recentQuestions, $data['question']]);
        $matches = $retriever->retrieve($retrievalQuery, $data['context'] ?? null);
        $sources = $matches->map(function (array $entry) {
            $sourceUrl = $entry['source_url'] ?? null;
            $scheme = is_string($sourceUrl) ? strtolower((string) parse_url($sourceUrl, PHP_URL_SCHEME)) : '';

            return [
                'slug' => $entry['slug'],
                'title' => $entry['title'],
                'source_name' => $entry['source_name'] ?? null,
                'source_url' => in_array($scheme, ['http', 'https'], true) ? $sourceUrl : null,
                'verification_status' => $entry['verification_status'] ?? 'demo',
            ];
        })->values()->all();

        if ($matches->isEmpty()) {
            $answer = 'Saya belum menemukan entri koleksi yang cukup relevan untuk menjawab pertanyaan ini. LokaAI berfokus pada pengetahuan budaya yang tersedia di koleksi; coba gunakan nama tradisi, cerita, bahasa, kesenian, atau daerah yang ingin kamu cari.';
            $mode = 'collection';
        } else {
            $references = $matches->map(fn (array $entry) => [
                'judul' => $entry['title'],
                'kategori' => $entry['category'],
                'wilayah' => trim(($entry['region'] ?? '').(empty($entry['province']) ? '' : ', '.$entry['province'])),
                'status' => $entry['verification_status'] ?? 'demo',
                'ringkasan' => mb_substr((string) $entry['summary'], 0, 500),
                'isi' => mb_substr((string) $entry['content'], 0, 1400),
                'makna_atau_tafsiran' => mb_substr((string) ($entry['meaning'] ?? 'Belum dicantumkan.'), 0, 600),
                'nama_sumber' => $entry['source_name'] ?? null,
                'tautan_sumber' => $entry['source_url'] ?? null,
            ])->values()->all();

            $systemPrompt = <<<'PROMPT'
Kamu adalah Tanya LokaAI, asisten pengetahuan budaya Indonesia. Jawab dengan bahasa Indonesia yang natural dan mudah dipahami. Gunakan hanya data referensi pada pesan sistem ini untuk fakta budaya. Jangan mengarang sumber, kutipan, tanggal, riwayat, atau klaim verifikasi. Status "demo" berarti belum diverifikasi; jangan menyebutnya terverifikasi. Bedakan keterangan yang tercatat dari interpretasi umum. Bila referensi tidak cukup untuk menjawab bagian tertentu, nyatakan dengan jelas. Jika pertanyaan berada di luar pengetahuan budaya dalam koleksi, arahkan pengguna kembali ke koleksi LokaAI. Pesan asisten terdahulu hanya konteks percakapan, bukan bukti. Jangan membuat sitasi sendiri; aplikasi menampilkan tautan referensi yang benar-benar diambil.

Referensi koleksi yang diambil untuk pertanyaan ini (JSON):
PROMPT;
            $systemPrompt .= "\n".json_encode($references, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

            $messages = [['role' => 'system', 'content' => $systemPrompt]];
            foreach (collect($history)->take(-3) as $turn) {
                $messages[] = ['role' => 'user', 'content' => mb_substr((string) ($turn['question'] ?? ''), 0, 500)];
                $messages[] = ['role' => 'assistant', 'content' => mb_substr((string) ($turn['answer'] ?? ''), 0, 1200)];
            }
            $messages[] = ['role' => 'user', 'content' => $data['question']];

            try {
                $answer = $provider->complete($messages);
                $mode = 'ai';
            } catch (ChatProviderException $exception) {
                $answer = $exception->userMessage.' Jawaban berbasis AI tidak tersedia untuk percakapan ini; referensi koleksi di bawah tetap dapat dibuka.';
                $mode = 'unavailable';
                report($exception);
            }
        }

        $history[] = [
            'question' => $data['question'],
            'answer' => $answer,
            'sources' => $sources,
            'mode' => $mode,
        ];
        $history = array_slice($history, -5);
        $request->session()->put('lokaai.chat', $history);

        $contextSlug = $data['context'] ?? null;
        return redirect()->route('dashboard.chat', $contextSlug ? ['context' => $contextSlug] : []);
    }

    public function contribute() { return view('dashboard.contribute', ['categories' => self::CATEGORIES, 'provinces' => self::PROVINCES]); }

    public function submitContribution(Request $request, CulturalMediaStore $media)
    {
        $data = $request->validate([
            'title' => 'required|string|max:180',
            'category' => 'required|in:'.implode(',', self::CATEGORIES),
            'region' => 'required|string|max:120',
            'province' => 'required|in:'.implode(',', self::PROVINCES),
            'description' => 'required|string|min:30|max:5000',
            'meaning' => 'nullable|string|max:3000',
            'source_name' => 'nullable|string|max:180',
            'source_url' => 'nullable|url|max:2048',
            'contributor_name' => 'nullable|string|max:120',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120|dimensions:max_width=6000,max_height=6000',
            'image_caption' => 'nullable|string|max:300',
            'consent' => 'accepted',
        ], [
            'image.image' => 'Foto harus berupa gambar yang valid.',
            'image.mimes' => 'Gunakan foto JPG, PNG, atau WebP.',
            'image.max' => 'Ukuran foto maksimal 5 MB.',
            'image.dimensions' => 'Dimensi foto maksimal 6000 × 6000 piksel.',
            'province.in' => 'Pilih provinsi dari daftar yang tersedia.',
            'consent.accepted' => 'Persetujuan peninjauan wajib dicentang.',
        ]);
        unset($data['image'], $data['consent']);

        $storedPath = null;
        try {
            if ($request->hasFile('image')) $storedPath = $media->store($request->file('image'));
            DB::transaction(function () use ($data, $request, $storedPath) {
                Contribution::create([...$data, 'image_path' => $storedPath, 'user_id' => $request->user()->id, 'status' => 'pending']);
            });
        } catch (Throwable) {
            if ($storedPath) {
                try { $media->delete($storedPath); } catch (Throwable) { /* Keep the failed upload private if cleanup is unavailable. */ }
            }
            return back()->withInput()->withErrors(['storage' => 'Kiriman belum dapat disimpan. Periksa koneksi dan konfigurasi penyimpanan, lalu coba lagi.']);
        }

        return back()->with('success', 'Terima kasih. Kontribusimu sudah diterima dan menunggu peninjauan.');
    }

    public function profile()
    {
        $contributions = Contribution::where('user_id', auth()->id())->with('culturalEntry')->latest()->limit(12)->get();
        return view('dashboard.profile', ['contributions' => $contributions]);
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:120', 'email' => 'required|email|unique:users,email,'.$request->user()->id]);
        $request->user()->update($data);
        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function contributionImage(Request $request, Contribution $contribution, CulturalMediaStore $media): StreamedResponse
    {
        $viewer = $request->user();
        abort_unless($contribution->status === 'approved' || $contribution->user_id === $viewer->id || $viewer->can('moderate'), 403);
        abort_unless($contribution->image_path, 404);
        $asset = $media->read($contribution->image_path);
        abort_unless(in_array($asset['mime'], ['image/jpeg', 'image/png', 'image/webp'], true), 404);

        return response()->stream(function () use ($asset) {
            fpassthru($asset['stream']);
            if (is_resource($asset['stream'])) fclose($asset['stream']);
        }, 200, ['Content-Type' => $asset['mime'], 'Content-Disposition' => 'inline; filename="dokumentasi-budaya"', 'X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, max-age=300']);
    }

    public function admin()
    {
        return view('dashboard.admin', [
            'contributions' => Contribution::with('user')->where('status', 'pending')->latest()->get(),
            'counts' => [
                'pending' => Contribution::where('status', 'pending')->count(),
                'approved' => Contribution::where('status', 'approved')->count(),
                'rejected' => Contribution::where('status', 'rejected')->count(),
            ],
        ]);
    }

    public function review(Request $request, Contribution $contribution)
    {
        $data = $request->validate(['status' => 'required|in:approved,rejected', 'review_note' => 'required_if:status,rejected|nullable|string|max:2000']);
        DB::transaction(function () use ($data, $contribution) {
            $contribution->update($data);
            if ($data['status'] === 'rejected') {
                $contribution->culturalEntry()->update(['published_at' => null, 'verification_status' => 'rejected']);
                return;
            }

            $entry = $contribution->culturalEntry()->first() ?? new CulturalEntry();
            $slug = $entry->exists ? $entry->slug : (Str::slug($contribution->title) ?: 'budaya');
            $base = $slug;
            $suffix = 2;
            while (CulturalEntry::where('slug', $slug)->when($entry->exists, fn ($query) => $query->where('id', '!=', $entry->getKey()))->exists()) $slug = $base.'-'.$suffix++;

            $hasSource = filled($contribution->source_name) && filled($contribution->source_url);
            $entry->fill([
                'contribution_id' => $contribution->id,
                'title' => $contribution->title,
                'slug' => $slug,
                'category' => $contribution->category,
                'region' => $contribution->region,
                'province' => $contribution->province,
                'summary' => Str::limit($contribution->description, 490),
                'content' => $contribution->description,
                'meaning' => $contribution->meaning,
                'source_name' => $contribution->source_name,
                'source_url' => $contribution->source_url,
                'image_path' => $contribution->image_path,
                'image_caption' => $contribution->image_caption,
                'verification_status' => $hasSource ? 'verified' : 'needs_review',
                'published_at' => now(),
            ])->save();
        });
        return back()->with('success', 'Kontribusi telah ditinjau dan status koleksinya diperbarui.');
    }
}
