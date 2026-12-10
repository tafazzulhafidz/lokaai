@php($isReviewed = in_array(data_get($entry, 'verification_status'), ['verified', 'approved'], true))
@php($isDemo = data_get($entry, 'verification_status') === 'demo')
@php($uploadedImage = data_get($entry, 'contribution_id') && data_get($entry, 'image_path'))
@php($placeLabel = trim(implode(' · ', array_filter([data_get($entry, 'region'), data_get($entry, 'province')]))))
<article class="entry-card target-entry-card">
    <a href="{{ route('dashboard.detail', data_get($entry, 'slug')) }}">
        <div class="entry-art">
            @if($uploadedImage)
                <img src="{{ route('dashboard.media.contribution', data_get($entry, 'contribution_id')) }}" alt="{{ data_get($entry, 'image_caption') ?: 'Dokumentasi '.data_get($entry, 'title') }}" loading="lazy" onerror="this.hidden=true;this.parentElement.classList.add('entry-art-fallback')">
            @else
                <img src="{{ asset('images/budaya/'.data_get($entry, 'slug').'.svg') }}" alt="Ilustrasi {{ data_get($entry, 'title') }}" loading="lazy" onerror="this.hidden=true;this.parentElement.classList.add('entry-art-fallback')">
            @endif
            <div class="entry-copy">
                <span class="entry-category">{{ data_get($entry, 'category') }}</span>
                <h3>{{ data_get($entry, 'title') }}</h3>
                <p>{{ data_get($entry, 'summary') }}</p>
                <div class="entry-meta">
                    <span>{{ $placeLabel }}</span>
                    <span class="review-pill {{ $isReviewed ? 'review-pill-done' : '' }}">{{ $isReviewed ? 'Sumber ditinjau' : ($isDemo ? 'Contoh · belum diverifikasi' : 'Perlu peninjauan sumber') }}</span>
                </div>
            </div>
        </div>
    </a>
</article>
