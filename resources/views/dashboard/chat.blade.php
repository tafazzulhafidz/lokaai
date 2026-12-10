@extends('layouts.dashboard', ['title' => 'Tanya LokaAI'])
@section('dashboard-content')
<section class="assistant-page">
    <header class="assistant-heading"><span class="eyebrow">ASISTEN BUDAYA</span><h1>Tanya LokaAI</h1><p>Tanyakan budaya dari berbagai daerah yang tercakup dalam koleksi. LokaAI akan menjelaskan bila sumbernya belum cukup.</p></header>
    @unless(config('services.groq.api_key') && config('services.groq.model'))<div class="assistant-demo-alert"><b>Mode koleksi.</b> Groq belum dikonfigurasi, jadi LokaAI hanya memberi tahu apakah referensi tersedia dan tidak membuat jawaban dari model bahasa.</div>@endunless
    <div class="assistant-layout"><section class="conversation-card"><header class="conversation-top"><b>Percakapan sesi ini</b>@if($context)<span class="context-chip">Konteks: {{ data_get($context,'title') }}<a href="{{ route('dashboard.chat') }}" aria-label="Hapus konteks">×</a></span>@endif</header>
        <div class="conversation-body"><div class="assistant-greeting">Halo, saya LokaAI. Saya membantu menelusuri kisah budaya yang tersedia dan menjelaskan bila rujukan belum cukup. Pilih pertanyaan di bawah atau tulis pertanyaanmu sendiri.</div>
            @foreach($history as $turn)
                <div class="chat-question"><b>Kamu</b><p>{{ $turn['question'] }}</p></div>
                <div class="answer-bubble"><small>PENJELASAN LOKAAI · {{ $turn['mode'] === 'ai' ? 'DIBANTU GROQ' : ($turn['mode'] === 'unavailable' ? 'AI TIDAK TERSEDIA' : 'BERDASARKAN KOLEKSI') }}</small><p>{{ $turn['answer'] }}</p>
                    @if(!empty($turn['sources']))<div class="answer-sources"><b>Referensi yang ditemukan</b>@foreach($turn['sources'] as $source)<a href="{{ route('dashboard.detail', $source['slug']) }}">{{ $source['title'] }} · {{ $source['verification_status'] === 'verified' ? 'terverifikasi' : 'data demo / belum diverifikasi' }}</a>@if(!empty($source['source_url']))<a href="{{ $source['source_url'] }}" target="_blank" rel="noopener noreferrer">Sumber: {{ $source['source_name'] ?: 'buka tautan' }}</a>@endif @endforeach</div>@endif
                </div>
            @endforeach
        </div>
        <div class="prompt-area"><b>Coba tanyakan</b><div class="prompt-list"><button type="button" data-prompt="Apa makna peribahasa daerah ini?">Apa makna peribahasa daerah?</button><button type="button" data-prompt="Ceritakan legenda Sangkuriang berdasarkan sumber yang tersedia.">Ceritakan legenda Sangkuriang</button><button type="button" data-prompt="Apa makna tradisi Seren Taun?">Apa makna tradisi Seren Taun?</button><button type="button" data-prompt="Apa yang diketahui tentang rumah Gadang?">Apa yang diketahui tentang rumah Gadang?</button></div>
            @error('question')<p class="form-error" role="alert">{{ $message }}</p>@enderror
            <form class="chat-form" method="post" action="{{ route('dashboard.ask') }}" data-chat-form>@csrf<input type="hidden" name="context" value="{{ old('context', request('context')) }}"><label for="question">Pertanyaanmu</label><div><input id="question" name="question" value="{{ old('question') }}" placeholder="Tulis pertanyaan tentang budaya Indonesia..." maxlength="500" required><button class="button" type="submit">Kirim</button></div></form><p class="chat-disclaimer">Jawaban dapat keliru atau tidak lengkap. Periksa klaim penting pada referensi yang ditampilkan. Maksimal 500 karakter. Riwayat percakapan tersimpan selama sesi ini.</p>
        </div>
    </section><aside class="assistant-aside"><section class="assistant-help"><h2>Cara LokaAI menjawab</h2><ul><li>Mengambil beberapa kisah paling relevan dari koleksi.</li><li>Hanya merujuk bahan yang benar-benar tersedia.</li><li>Memisahkan “yang tercatat” dari “tafsiran”.</li><li>Berkata terus terang saat data belum cukup.</li></ul></section><section class="assistant-contribute"><p><b>Tahu sesuatu yang belum ada?</b> Kirimkan lewat halaman kontribusi agar bisa ditinjau dan masuk koleksi.</p><a class="button button-outline" href="{{ route('dashboard.contribute') }}">Kirim Kontribusi</a></section></aside></div>
</section>
@endsection
