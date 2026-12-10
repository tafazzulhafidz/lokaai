@extends('layouts.dashboard', ['title' => data_get($entry, 'title')])
@section('dashboard-content')
@php
    $slug = data_get($entry, 'slug');
    $status = data_get($entry, 'verification_status');
    $isReviewed = in_array($status, ['verified', 'approved'], true);
    $isDemo = $status === 'demo';
    $uploadedImage = data_get($entry, 'contribution_id') && data_get($entry, 'image_path');
    $storedContent = trim((string) data_get($entry, 'content', ''));
    $paragraphs = preg_split('/\n\s*\n/', $storedContent);
    $expandedSangkuriang = $slug === 'sangkuriang' && mb_strlen($storedContent) < 650 && !$isReviewed;
    if ($expandedSangkuriang) $paragraphs = [
        'Dalam salah satu versi cerita yang dikenal luas, Dayang Sumbi hidup bersama putranya, Sangkuriang, dan seekor anjing bernama Tumang. Suatu hari Sangkuriang pergi berburu. Peristiwa di hutan membuatnya kembali tanpa hasil buruan yang diharapkan.',
        'Setelah dewasa, Sangkuriang mengembara jauh dari rumah. Bertahun-tahun kemudian ia kembali dan bertemu Dayang Sumbi. Mereka tidak saling mengenali. Ketika Dayang Sumbi mengetahui siapa pemuda itu, ia berusaha menghentikan rencana pernikahan dengan mengajukan syarat yang sangat berat.',
        'Sangkuriang diminta membuat danau dan perahu dalam satu malam. Dengan bantuan makhluk-makhluk gaib dalam kisah, pekerjaan itu hampir selesai. Dayang Sumbi membuat suasana seolah-olah fajar telah tiba. Merasa gagal, Sangkuriang menendang perahu yang belum selesai hingga terbalik.',
        'Dalam penuturan yang menghubungkan cerita dengan bentang alam setempat, perahu terbalik itu kemudian dikenal sebagai Gunung Tangkuban Parahu. Cerita ini memiliki beragam versi lisan. Uraian tersebut adalah penceritaan kembali, bukan catatan sejarah.'
    ];
@endphp
<article class="entry-detail">
    <section class="detail-hero">
        <div class="detail-intro">
            <a class="breadcrumb" href="{{ route('dashboard.culture') }}">Jelajahi Budaya</a><span class="breadcrumb-sep">/</span><span>{{ data_get($entry,'category') }}</span><span class="breadcrumb-sep">/</span><span>{{ data_get($entry,'title') }}</span>
            <div class="detail-tags"><span class="tag tag-sage">{{ data_get($entry,'category') }}</span><span class="tag">{{ data_get($entry,'region') }} · {{ data_get($entry,'province') ?: data_get($entry,'region') }}</span><span class="tag {{ $isReviewed ? 'tag-sage' : 'tag-review' }}">{{ $isReviewed ? 'Sumber telah ditinjau' : ($isDemo ? 'Contoh · belum diverifikasi' : 'Perlu peninjauan sumber') }}</span></div>
            <h1>{{ data_get($entry,'title') }}</h1><p class="detail-lead">{{ data_get($entry,'summary') }}</p>
            <div class="detail-actions"><a class="button" href="{{ route('dashboard.chat',['context'=>$slug]) }}">Tanyakan ke LokaAI</a><button class="button button-outline" type="button" data-share>Bagikan</button></div>
        </div>
        <figure class="detail-illustration">@if($uploadedImage)<img src="{{ route('dashboard.media.contribution', data_get($entry,'contribution_id')) }}" alt="{{ data_get($entry,'image_caption') ?: 'Dokumentasi '.data_get($entry,'title') }}" onerror="this.hidden=true;this.parentElement.classList.add('detail-illustration-fallback')">@else<img src="{{ asset('images/budaya/'.$slug.'.svg') }}" alt="Ilustrasi {{ data_get($entry,'title') }}" onerror="this.hidden=true;this.parentElement.classList.add('detail-illustration-fallback')">@endif @if($uploadedImage && data_get($entry,'image_caption'))<figcaption>{{ data_get($entry,'image_caption') }}</figcaption>@endif</figure>
    </section>
    <div class="textile-divider detail-divider" aria-hidden="true"></div>
    <section class="detail-columns"><div class="detail-article">
        <h2>{{ data_get($entry,'category') === 'Cerita Rakyat' ? 'Kisah yang dituturkan' : 'Mengenal budaya ini' }}</h2>
        @foreach($paragraphs as $paragraph)<p>{{ $paragraph }}</p>@endforeach
        @if($expandedSangkuriang)<aside class="editorial-note"><b>Penceritaan kembali</b><p>Urutan peristiwa dan detail kisah berbeda menurut sumber dan penutur. Versi pada halaman ini belum dilengkapi referensi bacaan yang ditautkan.</p></aside>@endif
        @if($slug === 'sangkuriang')
            <aside class="editorial-note"><b>Tokoh dalam kisah</b><p><strong>Sangkuriang</strong>, pemuda dalam cerita; <strong>Dayang Sumbi</strong>, ibunya; dan <strong>Tumang</strong>, anjing yang hadir dalam salah satu versi tutur.</p></aside>
        @endif
        <h2>Konteks budaya</h2><p>{{ data_get($entry,'meaning') ?: 'Konteks tambahan belum dicantumkan pada koleksi.' }}</p>
        @if(data_get($entry,'category') === 'Cerita Rakyat')
            <h2>Nilai yang dapat direnungkan</h2><div class="meaning-box"><small>PEMAKNAAN CERITA</small><p>Nilai dan pesan dapat ditafsirkan berbeda menurut versi, penutur, dan konteks. Bacalah sebagai bagian dari tradisi tutur, bukan sebagai catatan sejarah.</p></div>
        @endif
    </div>
    <aside class="detail-aside"><section class="detail-info-card"><b>STATUS SUMBER</b><span class="status-outline">{{ $isReviewed ? 'Ditinjau' : ($isDemo ? 'Contoh · belum ditinjau' : 'Perlu peninjauan') }}</span><p>{{ $isReviewed ? 'Sumber kisah budaya ini telah melalui peninjauan.' : ($isDemo ? 'Bahan ini adalah contoh untuk demonstrasi dan belum diperiksa secara independen. Jangan gunakan sebagai rujukan.' : 'Keterangan ini belum ditinjau terhadap sumber oleh peninjau. Gunakan sebagai pengantar dan telusuri referensi sebelum mengutip.') }}</p></section>
        <section class="detail-info-card"><b>REFERENSI BACAAN</b><div class="source-box">@if(data_get($entry,'source_url'))<strong>{{ data_get($entry,'source_name') ?: 'Sumber bacaan' }}</strong><a href="{{ data_get($entry,'source_url') }}" rel="noopener noreferrer" target="_blank">Buka referensi</a><small>Periksa isi sumber dan konteks kutipan.</small>@else @if($isDemo)Belum ada sumber yang ditautkan pada contoh ini. @else Belum ada referensi yang ditautkan. @endif Sumber khusus untuk kisah ini perlu ditambahkan sebelum informasi dikutip sebagai rujukan.@endif</div></section>
        <section class="detail-ask-card"><h3>Ingin memahami versi lain?</h3><p>Pertanyaanmu akan disertai konteks budaya yang sedang dibaca.</p><a class="button button-light" href="{{ route('dashboard.chat',['context'=>$slug]) }}">Tanyakan ke LokaAI</a></section>
    </aside></section>
</article>
<section class="related-band"><div class="page-width"><h2>Jelajahi budaya lainnya</h2><div class="entry-grid related-grid">@forelse($related as $entry)@include('components.entry-card',['entry'=>$entry])@empty<p>Belum ada pilihan budaya terkait untuk ditampilkan.</p>@endforelse</div></div></section>
@endsection
