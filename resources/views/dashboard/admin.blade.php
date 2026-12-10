@extends('layouts.dashboard', ['title' => 'Moderasi Kontribusi'])
@section('dashboard-content')
<section class="admin-page">
    <header class="admin-page-heading"><h1>Moderasi kontribusi</h1><p>Periksa isi dan sumber kiriman komunitas sebelum menetapkan statusnya.</p></header>
    <div class="admin-stats"><article><span>MENUNGGU</span><b>{{ $counts['pending'] }}</b></article><article><span>DISETUJUI</span><b>{{ $counts['approved'] }}</b></article><article><span>DITOLAK</span><b>{{ $counts['rejected'] }}</b></article></div>
    @if($contributions->isEmpty())
        <div class="empty-state"><span aria-hidden="true">✓</span><h2>Semua kiriman sudah ditinjau.</h2><p>Kiriman baru akan muncul di antrean setelah dikirim oleh komunitas.</p></div>
    @else
        <div class="admin-queue">
            <aside class="admin-queue-list"><h2>Antrean kiriman</h2>@foreach($contributions as $item)<a href="#submission-{{ $item->id }}"><b>{{ $item->title }}</b><span>{{ $item->category }} · {{ $item->region }}, {{ $item->province }}</span><small>{{ $item->user->name }}</small></a>@endforeach</aside>
            <div class="admin-submissions">
                @foreach($contributions as $item)
                    <article class="admin-submission" id="submission-{{ $item->id }}"><span class="eyebrow">KIRIMAN MENUNGGU</span><h2>{{ $item->title }}</h2><div class="detail-tags"><span class="tag tag-sage">{{ $item->category }}</span><span class="tag">{{ $item->region }} · {{ $item->province }}</span><span class="tag tag-demo">Menunggu</span></div><p><b>Nama kontributor:</b> {{ $item->contributor_name ?: $item->user->name }}</p>@if($item->image_path)<img class="admin-photo" src="{{ route('dashboard.media.contribution',$item) }}" alt="Foto pendukung kiriman {{ $item->title }}">@if($item->image_caption)<p class="admin-photo-caption">{{ $item->image_caption }}</p>@endif @endif<h3>Deskripsi</h3><p>{{ $item->description }}</p>@if($item->meaning)<h3>Makna atau konteks</h3><p>{{ $item->meaning }}</p>@endif<h3>Sumber yang dicantumkan</h3><div class="source-box"><b>{{ $item->source_name ?: 'Nama sumber tidak dicantumkan' }}</b>@if($item->source_url)<a rel="noopener noreferrer" target="_blank" href="{{ $item->source_url }}">{{ $item->source_url }}</a>@endif</div>
                    <form method="post" action="{{ route('admin.review',$item) }}">@csrf @method('PATCH')<label>Catatan peninjauan <span>(wajib saat menolak)</span><textarea name="review_note" rows="3" placeholder="Jelaskan alasan peninjauan dan bagian yang perlu diperbaiki."></textarea></label><button class="button" name="status" value="approved">Setujui</button><button class="button button-outline button-reject" name="status" value="rejected">Tolak dengan alasan</button></form></article>
                @endforeach
            </div>
        </div>
    @endif
</section>
@endsection
