@extends('layouts.app')
@section('content')
<main class="landing-page">
    <section class="landing-hero page-width">
        <div class="landing-copy">
            <span class="eyebrow hero-tag">CERITA DARI BERBAGAI PENJURU NUSANTARA</span>
            <h1>Budaya Lokal, <em>Cerita yang Terus Hidup</em></h1>
            <p>Jelajahi cerita, bahasa, kesenian, kuliner, dan tradisi yang tumbuh di berbagai daerah Indonesia. Kenali konteksnya, telusuri sumbernya, dan bantu merawat pengetahuan budaya bersama.</p>
            <form class="hero-search" action="{{ auth()->check() ? route('dashboard.culture') : route('login') }}">
                <span aria-hidden="true">⌕</span><input name="q" placeholder="Cari cerita rakyat, peribahasa, atau tradisi..." aria-label="Cari koleksi budaya"><button type="submit">Cari</button>
            </form>
            <div class="hero-actions"><a class="button" href="{{ auth()->check() ? route('dashboard.culture') : route('login', ['redirect' => route('dashboard.culture')]) }}">Jelajahi Budaya</a><a class="button button-outline" href="{{ auth()->check() ? route('dashboard.chat') : route('login', ['redirect' => route('dashboard.chat')]) }}">Tanya LokaAI</a></div>
            <small class="hero-note">Keterangan sumber dan status peninjauan tersedia pada setiap kisah budaya.</small>
        </div>
        @php($landingHeroImage = 'images/GWK Bali.jpg')
        <div class="hero-illustration {{ file_exists(public_path($landingHeroImage)) ? 'has-image' : 'is-placeholder' }}">
            @if(file_exists(public_path($landingHeroImage)))
                <img class="hero-image" src="{{ asset($landingHeroImage) }}" alt="Foto pilihan yang memperkenalkan kekayaan budaya Indonesia" fetchpriority="high">
            @else
                <div class="hero-image-placeholder" role="img" aria-label="Ruang untuk foto budaya pilihan LokaAI">
                    <span>FOTO PILIHAN LOKAAI</span><b>Ruang untuk cerita visual Nusantara</b><small>Tempatkan foto pilihan di <code>public/images/landing-hero.jpg</code></small>
                </div>
            @endif
            <div class="question-card"><small>COBA TANYAKAN</small><b>“Apa makna budaya ini?”</b><span>Jelajahi kisah dari berbagai daerah</span></div>
        </div>
    </section>
    <section class="page-width page-section categories-section">
        <span class="eyebrow">RAGAM WARISAN</span><h2>Banyak cara untuk mengenal Indonesia</h2><p class="section-intro">Dari cerita dan bahasa hingga kesenian, kuliner, kerajinan, dan arsitektur tradisional—setiap daerah memiliki kisahnya sendiri.</p>
        <div class="category-grid target-category-grid">
            @foreach([['Cerita Rakyat','Legenda dan dongeng yang menjelaskan asal-usul tempat dan nilai hidup.','sangkuriang.svg'],['Peribahasa','Ungkapan singkat yang memuat nasihat, tafsir, dan cara pandang.','cikaracak-ninggang-batu.svg'],['Bahasa Daerah','Kosakata dan ungkapan sehari-hari, lengkap dengan arti dan konteks pemakaian.','punten.svg'],['Tradisi','Upacara, kesenian, dan kebiasaan yang masih dijalankan komunitasnya.','seren-taun.svg']] as [$name,$desc,$art])
                <a class="category-card" href="{{ auth()->check() ? route('dashboard.culture',['category'=>$name]) : route('login',['redirect'=>route('dashboard.culture',['category'=>$name])]) }}"><span class="category-visual"><img src="{{ asset('images/budaya/'.$art) }}" alt="Ilustrasi {{ $name }}" loading="lazy"><span class="category-copy"><b>{{ $name }}</b><p>{{ $desc }}</p><small>Lihat koleksi</small></span></span></a>
            @endforeach
        </div>
    </section>
    <section class="page-width page-section popular-section"><div class="section-heading"><div><span class="eyebrow">PILIHAN BUDAYA</span><h2>Mulai menjelajah dari sini</h2></div><a class="button button-outline" href="{{ auth()->check() ? route('dashboard.culture') : route('login',['redirect'=>route('dashboard.culture')]) }}">Jelajahi koleksi</a></div><div id="featured-culture-grid" class="entry-grid target-entry-grid">@foreach($entries as $entry)@include('components.entry-card',['entry'=>$entry])@endforeach</div></section>
    <section class="steps-band"><div class="page-width"><span class="eyebrow">CARA KERJA</span><h2>Dari rasa ingin tahu ke pemahaman yang lebih utuh</h2><div class="three-steps"><article><span>1</span><b>Telusuri kekayaan budaya</b><p>Temukan cerita, bahasa, dan tradisi melalui pencarian kategori, daerah, atau kata kunci.</p></article><article><span>2</span><b>Pelajari makna dan konteks</b><p>Baca keterangan budaya beserta sumber yang tersedia, lalu tanyakan hal yang ingin kamu pahami.</p></article><article><span>3</span><b>Bagikan pengetahuanmu</b><p>Kirim cerita dan dokumentasi visual dari daerahmu untuk ditinjau bersama sebelum masuk koleksi.</p></article></div></div></section>
    <section class="ai-band"><div class="page-width ai-band-inner"><div><span class="eyebrow">AI YANG BERTANGGUNG JAWAB</span><h2>Asisten yang tahu batas pengetahuannya</h2><ul><li>Merujuk pada koleksi budaya yang tersedia.</li><li>Menyebut sumber hanya jika sumber tersebut dicantumkan.</li><li>Membedakan keterangan dari pemaknaan.</li><li>Mengatakan bila informasi yang ada belum cukup.</li></ul><a class="button button-outline-light" href="{{ route('about') }}">Pelajari pendekatan kami</a></div><div class="chat-preview"><small>SAAT REFERENSI BELUM TERSEDIA</small><b>“Saya belum menemukan keterangan yang cukup.”</b><p>Asisten akan menjelaskan batas informasi yang tersedia dan mengarahkanmu untuk menelusuri koleksi atau mengirimkan sumber yang dapat ditinjau.</p><span>Referensi ditampilkan jika tersedia.</span></div></div></section>
    <section class="page-width contribution-cta"><div><h2>Punya cerita dari kampung halamanmu?</h2><p>Kirimkan cerita, ungkapan, atau tradisi lengkap dengan sumbernya.<br>Setiap kontribusi ditinjau dulu sebelum diberi label terverifikasi.</p></div><a class="button button-terracotta" href="{{ auth()->check() ? route('dashboard.contribute') : route('login',['redirect'=>route('dashboard.contribute')]) }}">Kirim Kontribusi</a></section>
</main>
@endsection
