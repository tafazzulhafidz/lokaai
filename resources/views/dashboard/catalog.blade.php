@extends('layouts.dashboard', ['title' => 'Jelajahi Budaya'])
@section('dashboard-content')
<section class="catalog-page">
    <header class="catalog-heading"><span class="eyebrow">KOLEKSI NUSANTARA</span><h1>Jelajahi Budaya</h1><p>Temukan cerita, ungkapan, kesenian, kuliner, dan warisan budaya dari berbagai daerah Indonesia.</p></header>
    <form class="catalog-filter" method="get" action="{{ route('dashboard.culture') }}">
        <label class="filter-search-label">Cari budaya<input data-debounce-search name="q" value="{{ request('q') }}" placeholder="Cari nama budaya, cerita, atau kata kunci"></label>
        <fieldset class="category-filter"><legend>Jenis budaya</legend><div class="filter-pills"><a @class(['selected' => !request('category')]) href="{{ route('dashboard.culture',request()->except('category','page')) }}">Semua</a>@foreach($categories as $category)<a @class(['selected' => request('category')===$category]) href="{{ route('dashboard.culture',array_merge(request()->except('category','page'),['category'=>$category])) }}">{{ $category }}</a>@endforeach</div></fieldset>
        <div class="filter-selects filter-regions"><label>Daerah atau komunitas<input name="region" value="{{ request('region') }}" placeholder="Misalnya Tana Toraja"></label><label>Provinsi<select name="province"><option value="">Semua provinsi</option>@foreach($provinces as $province)<option value="{{ $province }}" @selected(request('province')===$province)>{{ $province }}</option>@endforeach</select></label><label>Urutkan<select name="sort"><option value="newest" @selected(request('sort','newest')==='newest')>Terbaru ditambahkan</option><option value="title" @selected(request('sort')==='title')>Nama A–Z</option><option value="region" @selected(request('sort')==='region')>Daerah A–Z</option></select></label></div>
        <div class="filter-actions"><a href="{{ route('dashboard.culture') }}">Hapus filter</a></div>
    </form>
    <p class="result-count"><strong>{{ $entries instanceof \Illuminate\Pagination\LengthAwarePaginator ? $entries->total() : $entries->count() }} budaya</strong> ditemukan</p>
    @if($entries->count())<div class="entry-grid target-entry-grid catalog-grid">@foreach($entries as $entry)@include('components.entry-card',['entry'=>$entry])@endforeach</div>@else<div class="empty-state"><span>⌕</span><h2>Budaya belum ditemukan</h2><p>Coba kata kunci, jenis budaya, atau wilayah lain.</p><a class="button button-terracotta" href="{{ route('dashboard.culture') }}">Jelajahi semua budaya</a></div>@endif
    @if($entries instanceof \Illuminate\Pagination\LengthAwarePaginator)<div class="pagination">{{ $entries->links() }}</div>@endif
</section>
@endsection
