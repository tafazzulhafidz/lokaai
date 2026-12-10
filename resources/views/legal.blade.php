@extends('layouts.app',['title'=>$title.' · LokaAI'])
@section('content')
<main class="legal-page page-width">
    <header class="legal-heading"><span class="eyebrow">INFORMASI LAYANAN</span><h1>{{ $title }}</h1><p>Informasi tentang penggunaan LokaAI dan pengelolaan data pada layanan ini.</p></header>
    <article class="legal-content">
        @if(request()->routeIs('privacy'))
            <h2>Informasi yang digunakan</h2><p>Saat membuat akun, LokaAI menggunakan nama dan alamat email untuk autentikasi serta pengelolaan profil. Kontribusi yang dikirim mencakup isi, kategori, daerah, sumber yang dicantumkan, dan identitas akun pengirim.</p>
            <h2>Kata sandi dan sesi</h2><p>Kata sandi diproses melalui mekanisme hashing Laravel dan tidak ditampilkan sebagai teks biasa. Sesi digunakan untuk menjaga akun tetap masuk dan menjalankan fitur yang memerlukan autentikasi.</p>
            <h2>Kontribusi dan peninjauan</h2><p>Kiriman budaya digunakan untuk proses peninjauan. Kiriman tidak otomatis diterbitkan atau diberi status terverifikasi. Hindari memasukkan informasi pribadi sensitif ke dalam isi kontribusi.</p>
            <h2>Asisten budaya</h2><p>Pertanyaan diproses menggunakan bahan koleksi yang relevan. Jika penyedia AI eksternal dikonfigurasi, pertanyaan dan konteks koleksi dapat dikirim ke penyedia tersebut untuk menghasilkan jawaban. Jangan masukkan informasi rahasia atau data pribadi sensitif.</p>
            <h2>Pembaruan informasi</h2><p>Pengaturan penyimpanan dan operasional dapat berubah seiring perkembangan layanan. Informasi penting akan diperbarui pada halaman ini.</p>
        @else
            <h2>Menggunakan LokaAI</h2><p>Gunakan katalog dan asisten untuk tujuan pembelajaran budaya. Informasi disajikan sebagai bahan pengantar; periksa sumber yang tersedia sebelum mengutip atau menggunakannya sebagai rujukan.</p>
            <h2>Akun pengguna</h2><p>Jaga kerahasiaan akses akun dan pastikan informasi profil yang kamu kirim benar. Kamu bertanggung jawab atas aktivitas yang dilakukan melalui akunmu.</p>
            <h2>Kontribusi komunitas</h2><p>Kirimkan materi yang relevan dan jelaskan sumbernya dengan jujur. Jangan mengirim materi yang melanggar hak pihak lain, memuat informasi sensitif, atau sengaja menyesatkan. Kontribusi akan ditinjau sebelum diterbitkan dan dapat ditolak bila sumber atau isinya tidak memadai.</p>
            <h2>Penggunaan asisten AI</h2><p>Jawaban asisten dapat keliru, tidak lengkap, atau tidak mencakup keragaman tradisi tutur. Jawaban bukan pengganti sumber primer maupun penilaian komunitas terkait.</p>
            <h2>Perubahan ketentuan</h2><p>Ketentuan dapat diperbarui ketika fitur dan cara kerja layanan berubah. Penggunaan layanan setelah pembaruan berarti kamu membaca ketentuan yang berlaku pada halaman ini.</p>
        @endif
    </article>
</main>
@endsection
