<footer class="site-footer">
    <div class="footer-brand">
        <a class="brand" href="{{ route('home') }}">LokaAI</a>
        <p>Misi kami: membantu generasi muda Indonesia menemukan, memahami, dan menjaga budaya daerah lewat pengetahuan yang bisa diperiksa.</p>
    </div>
    <div class="footer-nav">
        <b>Navigasi</b>
        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ auth()->check() ? route('dashboard.culture') : route('login') }}">Jelajahi Budaya</a>
        <a href="{{ auth()->check() ? route('dashboard.chat') : route('login') }}">Tanya LokaAI</a>
        <a href="{{ route('about') }}">Tentang</a>
        <a href="{{ auth()->check() ? route('dashboard.contribute') : route('register') }}">Kontribusi</a>
    </div>
    <div class="footer-sources">
        <b>Sumber dan peninjauan</b>
        <p>Status sumber dicantumkan pada setiap kisah budaya. Jawaban asisten dapat tidak lengkap; periksa kembali informasi penting melalui referensi yang tersedia.</p>
        <div class="footer-legal"><a href="{{ route('privacy') }}">Kebijakan Privasi</a><a href="{{ route('terms') }}">Syarat dan Ketentuan</a></div>
    </div>
    <div class="footer-bottom">Kontribusi ditinjau sebelum diterbitkan. · © {{ date('Y') }} LokaAI · Jelajahi cerita, jaga budaya</div>
</footer>
