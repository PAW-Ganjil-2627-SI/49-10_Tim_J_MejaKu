<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MejaKu — Kafe &amp; Bakeri Artisan</title>
    <meta name="description" content="Kopi berkualitas, minuman racikan spesial, roti segar, dan suasana kafe yang hangat.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body>

@php
    $cangkir = '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 8h13v5a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5V8z"/><path d="M17 9h1.5a2.5 2.5 0 0 1 0 5H17"/><path d="M8 3v2M12 3v2"/></svg>';
@endphp

{{-- NAVBAR --}}
<header class="nav">
    <div class="wrap">
        <a href="#" class="logo">
            <i>{!! $cangkir !!}</i>
            <span><b>MejaKu</b><small>Kafe &amp; Bakeri Artisan</small></span>
        </a>
        <nav class="menu">
            <a href="#kopi">Kopi</a>
            <a href="#roti">Roti &amp; Pastri</a>
            <a href="#menu">Menu</a>
            <a href="#tentang">Tentang Kami</a>
            <a href="#lokasi">Lokasi</a>
            <a href="#ulasan">Ulasan</a>
        </nav>
        @auth
            <a href="{{ route('beranda') }}" class="pill">Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="pill">Pesan Sekarang</a>
        @endauth
    </div>
</header>

{{-- HERO --}}
<section class="hero" id="tentang">
    <div class="wrap">
        <div class="hero-isi">
            <span class="badge">Kafe &amp; Bakeri Artisan</span>
            <h1>Racikan Kopi <em>&amp; Momen Hangat</em></h1>
            <p>Nikmati kopi berkualitas, minuman racikan spesial, roti segar, dan suasana kafe yang hangat nan nyaman untuk menemani setiap cerita dan momen berharga Anda.</p>
            <div class="cta">
                <a href="#menu" class="btn btn-emas">Jelajahi Menu</a>
                <a href="#ulasan" class="btn btn-kaca">Kisah Kami</a>
            </div>
        </div>
    </div>
</section>

{{-- 3 KARTU FITUR --}}
<section class="fitur">
    <div class="wrap">
        <div class="grid">
            <div class="kaca" id="kopi">
                <span class="ikon">{!! $cangkir !!}</span>
                <h3>Kopi Khas</h3>
                <p>Pilihan kopi espresso dan minuman racikan khas dengan cita rasa istimewa hasil sangrai segar.</p>
                <span class="lagi">Selengkapnya →</span>
            </div>
            <div class="kaca" id="roti">
                <span class="ikon">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12c0-3 3-5.5 8-5.5s8 2.5 8 5.5v1.5H4V12z"/><path d="M5 13.5V17a1.5 1.5 0 0 0 1.5 1.5h11A1.5 1.5 0 0 0 19 17v-3.5"/><path d="M9 10.5l1 1M13 10l1 1"/></svg>
                </span>
                <h3>Roti &amp; Pastri Segar</h3>
                <p>Berbagai pilihan roti aromatik dan pastry mentega prancis yang dipanggang hangat setiap pagi.</p>
                <span class="lagi">Selengkapnya →</span>
            </div>
            <div class="kaca">
                <span class="ikon">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 4h12l-1.2 14a2 2 0 0 1-2 1.8H9.2a2 2 0 0 1-2-1.8L6 4z"/><path d="M6.5 9h11"/></svg>
                </span>
                <h3>Minuman Spesial</h3>
                <p>Beragam mocktail artisanal menyegarkan dan racikan minuman buah botani dengan rasa unik.</p>
                <span class="lagi">Selengkapnya →</span>
            </div>
        </div>
    </div>
</section>

{{-- SPESIALISASI --}}
<section class="seksi" id="menu">
    <div class="wrap">
        <div class="kepala">
            <span class="kecil">Menu Favorit Pilihan</span>
            <h2>Spesialisasi Kafe Kami</h2>
            <hr>
            <p>Setiap sajian dirancang dengan ketelitian, dedikasi rasa, serta bahan baku terbaik untuk menghadirkan pengalaman kuliner yang berkesan.</p>
        </div>

        <div class="grid-menu">
            <article class="kartu">
                <div class="foto f1"><span class="tag">Khas</span></div>
                <div class="isi"><h3>Bar Espresso</h3><p>Berbagai pilihan kopi espresso berkualitas dengan racikan barista profesional dan crema sempurna.</p></div>
            </article>
            <article class="kartu">
                <div class="foto f2"><span class="tag">Segar Setiap Hari</span></div>
                <div class="isi"><h3>Pastri Segar</h3><p>Croissant mentega, pain au chocolat, dan aneka pastry yang dipanggang segar keemasan setiap hari.</p></div>
            </article>
            <article class="kartu">
                <div class="foto f3"><span class="tag">Sepanjang Hari</span></div>
                <div class="isi"><h3>Menu Sarapan</h3><p>Pilihan menu sarapan lezat bernutrisi untuk menemani waktu pagi santai maupun diskusi hangat Anda.</p></div>
            </article>
            <article class="kartu">
                <div class="foto f4"></div>
                <div class="isi"><h3>Pilihan Seduh Dingin</h3><p>Ekstraksi tetesan dingin 16 jam dengan rasa lembut, tingkat keasaman rendah, dan aroma memikat.</p></div>
            </article>
            <article class="kartu">
                <div class="foto f5"></div>
                <div class="isi"><h3>Hidangan Penutup Spesial</h3><p>Aneka potongan cake dan hidangan penutup manis dengan sentuhan kelezatan khas artisan pastry chef.</p></div>
            </article>
            <article class="kartu">
                <div class="foto f6"></div>
                <div class="isi"><h3>Biji Kopi Pilihan</h3><p>Biji kopi pilihan single origin dan house blend terbaik yang disangrai dengan profil presisi.</p></div>
            </article>
        </div>
    </div>
</section>

{{-- TESTIMONI + INSTAGRAM --}}
<section class="testi" id="ulasan">
    <div class="wrap dua">
        <div>
            <div class="bintang">
                @for ($i = 0; $i < 5; $i++)
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3 6.9 7.5.7-5.6 5 1.7 7.4L12 18l-6.6 4 1.7-7.4-5.6-5 7.5-.7L12 2z"/></svg>
                @endfor
            </div>
            <p class="kutip">"Suasana kafe yang sangat hangat dan menenangkan. Kopinya diracik dengan standar kelas dunia dan pastry-nya selalu renyah segar setiap pagi. Menjadi tempat favorit untuk bekerja dan bersantai bersama keluarga."</p>
            <div class="orang">
                <div class="ava"></div>
                <div><b>Elena Rossi</b><span>Pecinta Kopi &amp; Pelanggan Setia</span></div>
            </div>
            <div class="angka">
                <div><b>4.9 / 5.0</b><span>Dari 2.500+ ulasan terverifikasi</span></div>
                <i></i>
                <div><b class="e">100%</b><span>Biji Arabika Pilihan</span></div>
            </div>
        </div>

        <div>
            <div class="ig-kepala">
                <span>Galeri Instagram</span>
                <a href="https://instagram.com/mejakucafe" target="_blank" rel="noopener">@mejakucafe di Instagram ↗</a>
            </div>
            <div class="ig"><div></div><div></div><div></div><div></div><div></div><div></div></div>
        </div>
    </div>
</section>

{{-- FOOTER --}}
<footer id="lokasi">
    <div class="wrap">
        <div class="kolom">
            <div>
                <a href="#" class="logo">
                    <i>{!! $cangkir !!}</i>
                    <span><b>MejaKu</b><small>Kafe &amp; Bakeri Artisan</small></span>
                </a>
                <p>"Dibuat dengan dedikasi dan cinta untuk kesempurnaan rasa." MejaKu menyajikan perpaduan seni memanggang roti artisan dan kenikmatan kopi spesialitas nusantara &amp; dunia.</p>
            </div>
            <div>
                <h4>Tautan Cepat</h4>
                <ul>
                    <li><a href="#kopi">Kopi Spesialitas</a></li>
                    <li><a href="#roti">Bakeri &amp; Pastri Artisan</a></li>
                    <li><a href="#menu">Menu Sarapan &amp; Brunch</a></li>
                    <li><a href="#tentang">Kisah Kami</a></li>
                    <li><a href="#lokasi">Lokasi &amp; Reservasi Meja</a></li>
                    <li><a href="{{ route('login') }}">Pesan Antar Online</a></li>
                </ul>
            </div>
            <div>
                <h4>Jam Operasional</h4>
                <div class="jam">
                    <div><b>Senin — Jumat:</b><span>07.00 — 22.00 WIB</span></div>
                    <div><b>Sabtu — Minggu:</b><span>08.00 — 23.00 WIB</span></div>
                    <small>*Dapur bakery memanggang roti segar mulai pukul 06.30 WIB setiap hari.</small>
                </div>
            </div>
            <div>
                <h4>Kontak &amp; Lokasi</h4>
                <ul>
                    <li>Jl. Senopati No. 45, Kebayoran Baru, Jakarta Selatan 12190</li>
                    <li>Telepon: +62 21 555-0192</li>
                    <li>Email: halo@mejaku.id</li>
                </ul>
                <div class="sosmed">
                    <a href="https://instagram.com/mejakucafe" aria-label="Instagram" target="_blank" rel="noopener"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg></a>
                    <a href="#" aria-label="Facebook"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M14 8V6.5c0-.7.3-1 1-1h2V2h-3c-3 0-4.5 1.8-4.5 4.4V8H7v3.5h2.5V22H14V11.5h2.8L17 8h-3z"/></svg></a>
                    <a href="#" aria-label="X"><svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M17.5 3h3.2l-7 8 8.3 10h-6.5l-5-6.2L4.8 21H1.6l7.5-8.6L1 3h6.6l4.6 5.7L17.5 3z"/></svg></a>
                </div>
            </div>
        </div>

        <div class="bawah">
            <span>© {{ date('Y') }} MejaKu Kafe &amp; Bakeri Artisan. Seluruh hak cipta dilindungi.</span>
            <nav><a href="#">Kebijakan Privasi</a><a href="#">Syarat &amp; Ketentuan</a></nav>
        </div>
    </div>
</footer>

</body>
</html>
