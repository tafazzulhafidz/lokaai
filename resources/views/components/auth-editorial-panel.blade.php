@props(['eyebrow', 'title', 'description', 'signature' => 'LOKAAI Â· JELAJAHI CERITA, JAGA BUDAYA'])
@php($authImage = 'images/image.png')
<aside class="auth-art auth-editorial-art">
    @if(file_exists(public_path($authImage)))
        <img class="auth-art-photo" src="{{ asset($authImage) }}" alt="" aria-hidden="true">
    @else
        <div class="auth-art-placeholder" role="img" aria-label="Ilustrasi lanskap budaya dengan matahari dan perbukitan">
            <span class="auth-placeholder-sun"></span>
            <span class="auth-placeholder-mountain auth-placeholder-mountain-back"></span>
            <span class="auth-placeholder-mountain auth-placeholder-mountain-front"></span>
        </div>
    @endif
    <div class="auth-art-scrim" aria-hidden="true"></div>
    <span class="eyebrow auth-art-eyebrow">{{ $eyebrow }}</span>
    <div class="auth-art-copy">
        <h1>{!! nl2br(e($title)) !!}</h1>
        <p>{{ $description }}</p>
    </div>
    @if($signature)<small class="auth-art-signature">{{ $signature }}</small>@endif
</aside>

