@extends('layouts.app')

@section('title', 'Creativemu Academy | Bootcamp Digital Marketing & Web Development')
@section('meta_description', 'Ikuti bootcamp digital marketing dan web development di Creativemu Academy. Belajar melalui studi kasus, mentoring profesional, dan bangun portofolio.')
@section('meta_keywords', 'Creativemu Academy, bootcamp digital marketing, pelatihan digital marketing, kursus digital marketing, bootcamp web development, bootcamp WebDev Laravel, belajar Laravel, pelatihan Laravel, sertifikasi BNSP, pelatihan profesional, digital marketing Indonesia, social media marketing, Facebook Ads, Instagram Ads, corporate training')
@section('canonical_url', url('/'))

@section('content')
    @php
        $wa = 'https://api.whatsapp.com/send/?phone=6285177114036&text=Halo+Creativemu+Academy+saya+ingin+bertanya';

        $slides = ['gambar1.webp', 'gambar2.webp', 'gambar3.webp', 'gambar4.webp', 'gambar4.jpeg', 'gambar5.jpeg'];

        $benefits = [
            ['Berbasis studi kasus', 'Materi dipraktikkan lewat kasus nyata yang sedang terjadi di dunia digital.', 'M4 4h16v16H4zM8 9h8M8 13h8'],
            ['Full mentoring', 'Dipandu mentor bersertifikat dan berpengalaman di bidangnya.', 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 21a8 8 0 0 1 16 0'],
            ['Sertifikat dan portofolio', 'Hasil belajar menjadi bukti kemampuan yang siap ditunjukkan ke pemberi kerja.', 'M12 15a6 6 0 1 0 0-12 6 6 0 0 0 0 12zM8.5 14 7 21l5-3 5 3-1.5-7'],
            ['Peluang kerja terbuka', 'Skill digital marketing dibutuhkan di hampir semua bidang usaha.', 'M3 8h18v12H3zM9 8V5h6v3'],
        ];

        $programs = [
            ['Bootcamp Digital Marketing', 'Asah skill untuk menjual produk atau jasa secara digital.', 'https://creativemuacademy.com/bootcamp-digital-marketing/'],
            ['Bootcamp WebDev Laravel', 'Belajar membuat website dengan Laravel, dilengkapi sertifikat BNSP.', 'https://laravel.creativemuacademy.com/'],
            ['Corporate Training', 'Pelatihan lanjutan untuk meningkatkan kemampuan karyawan perusahaan.', 'https://creativemuacademy.com/corporate-training/'],
            ['Sertifikasi BNSP', 'Uji kompetensi langsung melalui LSP Teknologi Digital.', 'https://creativemuacademy.com/sertifikasi/'],
        ];

        $mentors = [
            ['Rizki Setiawan', 'Social Media Marketing', 'profilR.webp'],
            ['Arianto', 'Digital Marketing', 'profil2.webp'],
            ['Agung Lilik Prasetyo', 'Facebook, Instagram, Ads, Marketplace', 'profil3.webp'],
            ['Resa Rahman', 'Software Engineer', 'profil4.webp'],
            ['Hario Broto', 'Social Media Marketing', 'profil5.webp'],
        ];

        $testimonials = [
            ['Alumni bootcamp', 'Kelasnya berorientasi hasil, bukan sekadar teori. Mentornya praktisi semua.'],
            ['Peserta workshop UMKM', 'Materi CRM dan optimasi iklan marketplace sangat relevan dengan usaha kami.'],
            ['Peserta magang', 'Selama magang saya mendapat banyak ilmu baru yang sebelumnya belum saya ketahui.'],
        ];

        $news = [
            ['Momen Kegiatan Onboarding UMKM 2026 Tahap Edukasi', '26 Juni 2026', 'https://creativemuacademy.com/momen-kegiatan-onboarding-umkm-2026-tahap-edukasi/'],
            ['Program Digdaya Onboarding UMKM DIY 2026', '24 Juni 2026', 'https://creativemuacademy.com/program-digdaya-onboarding-umkm-diy-2026/'],
            ['Preview Class Bootcamp Laravel Developer', '23 Juni 2026', 'https://creativemuacademy.com/preview-class-bootcamp-laravel-developer/'],
        ];
    @endphp

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=DM+Sans:wght@400;500;700&display=swap');

        .cm {
            /* Ganti warna di sini agar sesuai brand Creativemu */
            --cm-ink: #14213d;
            --cm-ink-soft: #4a566f;
            --cm-line: #dde4ee;
            --cm-mist: #f1f5fa;
            --cm-accent: #ffb703;
            --cm-accent-dark: #e09f00;
            --cm-nav-bg: #14213d;
            --cm-nav-text: #ffffff;
            --cm-radius: 20px;

            font-family: 'DM Sans', system-ui, sans-serif;
            color: var(--cm-ink);
            max-width: 1120px;
            margin: 0 auto 2rem;
            padding: 0 1.25rem;
            line-height: 1.6;
        }
        .cm *, .cm *::before, .cm *::after { box-sizing: border-box; }
        .cm a { color: inherit; }
        .cm h1, .cm h2, .cm h3 { margin: 0; font-family: 'Bricolage Grotesque', 'DM Sans', sans-serif; letter-spacing: -.02em; line-height: 1.15; }
        .cm p { margin: 0; }
        html { scroll-behavior: smooth; }

        /* Struktur section */
        .cm-section { padding-top: 5.5rem; scroll-margin-top: 5rem; }
        .cm-head { max-width: 560px; margin-bottom: 2.25rem; }
        .cm-head h2 { font-size: clamp(1.65rem, 3.4vw, 2.3rem); font-weight: 800; }
        .cm-head p { margin-top: .6rem; color: var(--cm-ink-soft); }
        .cm-grid { display: grid; gap: 1.25rem; }
        .cm-grid--4 { grid-template-columns: repeat(4, 1fr); }
        .cm-grid--3 { grid-template-columns: repeat(3, 1fr); }
        .cm-grid--5 { grid-template-columns: repeat(5, 1fr); gap: 1rem; }

        /* Tombol */
        .cm-btn { display: inline-flex; align-items: center; justify-content: center; padding: .8rem 1.6rem; border-radius: 999px; background: var(--cm-accent); color: var(--cm-ink) !important; font-weight: 700; text-decoration: none; white-space: nowrap; transition: background .2s ease; }
        .cm-btn:hover { background: var(--cm-accent-dark); }
        .cm-btn--outline { background: transparent; box-shadow: inset 0 0 0 2px var(--cm-line); }
        .cm-btn--outline:hover { background: var(--cm-mist); }
        .cm-btn--sm { padding: .55rem 1.2rem; }
        .cm a:focus-visible, .cm label:focus-visible { outline: 3px solid var(--cm-accent); outline-offset: 3px; }

        /* Navbar */
        .cm-nav { position: fixed; top: 0; left: 0; right: 0; z-index: 50; background: var(--cm-nav-bg); color: var(--cm-nav-text); box-shadow: 0 10px 24px -16px rgba(20, 33, 61, .7); }
        .cm-nav-space { height: 72px; }
        .cm-nav__inner { display: flex; align-items: center; gap: 1.5rem; max-width: 1120px; margin: 0 auto; padding: .8rem 1.25rem; }
        .cm-logo { display: block; flex: none; height: 44px; width: auto; max-width: none; object-fit: contain; }
        .cm-nav__inner > a { flex: none; }
        .cm-menu { display: flex; align-items: center; gap: .25rem; margin: 0 0 0 auto; padding: 0; list-style: none; }
        .cm-menu > li > a { display: block; padding: .5rem .9rem; border-radius: 999px; text-decoration: none; font-weight: 500; white-space: nowrap; }
        .cm-menu > li > a:hover { background: rgba(255, 255, 255, .12); }
        .cm-drop { position: relative; }
        .cm-drop__list { display: none; position: absolute; top: 100%; left: 0; min-width: 240px; margin: 0; padding: .5rem; list-style: none; border-radius: 16px; background: #fff; color: var(--cm-ink); box-shadow: 0 18px 36px -14px rgba(20, 33, 61, .45); }
        .cm-drop:hover .cm-drop__list, .cm-drop:focus-within .cm-drop__list { display: block; }
        .cm-drop__list a { display: block; padding: .6rem .85rem; border-radius: 10px; text-decoration: none; }
        .cm-drop__list a:hover { background: var(--cm-mist); }
        .cm-auth { display: flex; align-items: center; gap: .5rem; }
        .cm-nav .cm-btn--outline { box-shadow: inset 0 0 0 2px rgba(255, 255, 255, .4); color: var(--cm-nav-text) !important; }
        .cm-nav .cm-btn--outline:hover { background: rgba(255, 255, 255, .12); }
        .cm-menu__auth { display: none; }
        .cm-toggle, .cm-burger { display: none; }

        /* Hero */
        .cm-hero { display: grid; grid-template-columns: 1fr 1.05fr; gap: 3rem; align-items: center; padding-top: 1.25rem; }
        .cm-hero > * { min-width: 0; }
        .cm-hero h1 { font-size: clamp(2.2rem, 5vw, 3.5rem); font-weight: 800; }
        .cm-hero__lead { margin-top: 1.25rem; max-width: 46ch; font-size: 1.08rem; color: var(--cm-ink-soft); }
        .cm-hello { margin-top: 1.5rem; font-weight: 700; font-size: 1.1rem; }
        .cm-actions { display: flex; flex-wrap: wrap; gap: .75rem; margin-top: 2rem; }
        .cm-panel { margin-top: 2.5rem; padding: 1.75rem 2.25rem; border-radius: 28px; background: var(--cm-ink); color: #fff; }
        .cm-panel ul { display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; margin: 0; padding: 0; list-style: none; }
        .cm-panel li { display: grid; grid-template-columns: 44px 1fr; gap: 1rem; align-items: start; }
        .cm-panel li > span { display: grid; place-items: center; width: 44px; height: 44px; border-radius: 14px; background: var(--cm-accent); }
        .cm-panel svg { width: 22px; height: 22px; stroke: var(--cm-ink); }
        .cm-panel strong { display: block; font-family: 'Bricolage Grotesque', sans-serif; font-size: 1.1rem; }
        .cm-panel small { display: block; margin-top: .15rem; font-size: .92rem; color: #c3cee2; }
        .cm svg { fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }

        /* Logo di atas slider */
        .cm-hero__media { align-self: center; display: flex; flex-direction: column; }
        .cm-hero__logo { display: block; flex: none; width: 100%; height: clamp(160px, 20vw, 240px); margin: 0 0 .5rem; object-fit: contain; object-position: center; }
        .cm-slider { flex: none; }

        /* Slider foto */
        .cm-slider { position: relative; overflow: hidden; border-radius: 28px; background: var(--cm-mist); box-shadow: 0 24px 48px -28px rgba(20, 33, 61, .55); }
        .cm-slider__track { display: flex; overflow-x: auto; scroll-snap-type: x mandatory; scrollbar-width: none; }
        .cm-slider__track::-webkit-scrollbar { display: none; }
        .cm-slide { flex: 0 0 100%; margin: 0; scroll-snap-align: center; aspect-ratio: 5 / 4; }
        .cm-slide img { display: block; width: 100%; height: 100%; object-fit: cover; }
        .cm-slider__btn { position: absolute; top: 50%; transform: translateY(-50%); display: grid; place-items: center; width: 44px; height: 44px; padding: 0; border: 0; border-radius: 50%; background: rgba(255, 255, 255, .92); color: var(--cm-ink); cursor: pointer; box-shadow: 0 6px 16px -6px rgba(20, 33, 61, .5); transition: background .2s ease; }
        .cm-slider__btn:hover { background: var(--cm-accent); }
        .cm-slider__btn:focus-visible, .cm-slider__track:focus-visible { outline: 3px solid var(--cm-accent); outline-offset: -3px; }
        .cm-slider__btn--prev { left: .9rem; }
        .cm-slider__btn--next { right: .9rem; }
        .cm-slider__btn svg { width: 22px; height: 22px; stroke: currentColor; }
        .cm-slider__dots { position: absolute; left: 0; right: 0; bottom: .9rem; display: flex; justify-content: center; gap: .45rem; }
        .cm-slider__dots button { width: 9px; height: 9px; padding: 0; border: 0; border-radius: 999px; background: rgba(255, 255, 255, .65); cursor: pointer; transition: width .2s ease, background .2s ease; }
        .cm-slider__dots button[aria-current="true"] { width: 24px; background: var(--cm-accent); }

        /* Mitra */
        .cm-partners { display: flex; flex-wrap: wrap; align-items: center; gap: .75rem 2rem; margin-top: 4rem; padding: 1.25rem 1.75rem; border: 1px solid var(--cm-line); border-radius: var(--cm-radius); }
        .cm-partners > p { font-size: .95rem; color: var(--cm-ink-soft); }
        .cm-partners ul { display: flex; flex-wrap: wrap; gap: .5rem 1.75rem; margin: 0; padding: 0; list-style: none; font-weight: 700; }

        /* Kartu */
        .cm-card { display: block; padding: 1.75rem; border: 1px solid var(--cm-line); border-radius: var(--cm-radius); background: #fff; text-decoration: none; }
        .cm-card h3 { font-size: 1.15rem; font-weight: 800; }
        .cm-card p { margin-top: .5rem; font-size: .96rem; color: var(--cm-ink-soft); }
        .cm-icon { display: grid; place-items: center; width: 48px; height: 48px; margin-bottom: 1.25rem; border-radius: 14px; background: var(--cm-mist); }
        .cm-icon svg { width: 24px; height: 24px; stroke: var(--cm-ink); }
        .cm-prog { display: flex; flex-direction: column; height: 100%; background: var(--cm-mist); border-color: transparent; transition: background .2s ease; }
        .cm-prog:hover { background: var(--cm-accent); }
        .cm-prog p { flex: 1; }
        .cm-prog span { margin-top: 1.25rem; font-weight: 700; font-size: .95rem; }

        /* Mentor */
        .cm-mentor { overflow: hidden; border: 1px solid var(--cm-line); border-radius: var(--cm-radius); background: #fff; }
        .cm-mentor__photo { display: grid; place-items: center; aspect-ratio: 4 / 5; background: var(--cm-mist); font-family: 'Bricolage Grotesque', sans-serif; font-weight: 800; font-size: 3rem; }
        .cm-mentor__photo img { display: block; width: 100%; height: 100%; object-fit: cover; object-position: top; }
        .cm-mentor__info { padding: 1rem 1.1rem 1.2rem; }
        .cm-mentor h3 { font-size: 1.05rem; font-weight: 800; }
        .cm-mentor p { margin-top: .25rem; font-size: .88rem; color: var(--cm-ink-soft); }

        /* Mentor berjalan */
        .cm-run { overflow: hidden; padding: .5rem 0; }
        .cm-run__track { display: flex; width: max-content; animation: cm-run 40s linear infinite; }
        .cm-run:hover .cm-run__track { animation-play-state: paused; }
        .cm-run__group { display: flex; gap: 1rem; padding-right: 1rem; }
        .cm-run .cm-mentor { flex: none; width: 210px; }
        @keyframes cm-run { to { transform: translateX(-50%); } }

        /* Testimoni */
        .cm-quote { margin: 0; padding: 1.75rem; border-radius: var(--cm-radius); background: var(--cm-mist); border-left: 5px solid var(--cm-accent); }
        .cm-quote p { font-size: 1.02rem; }
        .cm-quote footer { margin-top: 1.1rem; font-weight: 700; font-size: .92rem; }

        /* Kabar terbaru */
        .cm-news { margin: 0; padding: 0; list-style: none; border-top: 1px solid var(--cm-line); }
        .cm-news a { display: grid; grid-template-columns: 150px 1fr; gap: 1.5rem; align-items: baseline; padding: 1.4rem .25rem; border-bottom: 1px solid var(--cm-line); text-decoration: none; transition: padding .2s ease; }
        .cm-news a:hover { padding-left: 1rem; }
        .cm-news time { font-size: .92rem; color: var(--cm-ink-soft); }
        .cm-news strong { font-family: 'Bricolage Grotesque', sans-serif; font-size: 1.2rem; }

        /* Pemanis */
        .cm-mark { background: linear-gradient(transparent 62%, var(--cm-accent) 62%); -webkit-box-decoration-break: clone; box-decoration-break: clone; }
        .cm-card, .cm-mentor { transition: transform .2s ease, box-shadow .2s ease; }
        .cm-card:hover, .cm-mentor:hover { transform: translateY(-4px); box-shadow: 0 18px 32px -20px rgba(20, 33, 61, .45); }
        .cm-js .cm-reveal { opacity: 0; transform: translateY(26px); transition: opacity .6s ease, transform .6s ease; }
        .cm-js .cm-reveal.is-in { opacity: 1; transform: none; }
        .cm-wa { position: fixed; right: 1.25rem; bottom: 1.25rem; z-index: 40; display: inline-flex; align-items: center; gap: .6rem; padding: .8rem 1.3rem; border-radius: 999px; background: #25d366; color: #fff !important; font-weight: 700; text-decoration: none; box-shadow: 0 14px 28px -12px rgba(18, 140, 70, .8); transition: transform .2s ease; }
        .cm-wa:hover { transform: translateY(-3px); }
        .cm-wa svg { width: 24px; height: 24px; stroke: currentColor; }

        /* CTA & footer */
        .cm-cta { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1.5rem 2rem; margin-top: 5.5rem; padding: 2.5rem 2.75rem; border-radius: 28px; background: var(--cm-accent); }
        .cm-cta h2 { max-width: 20ch; font-size: clamp(1.5rem, 3vw, 2.1rem); font-weight: 800; }
        .cm-cta p { margin-top: .5rem; max-width: 46ch; }
        .cm-cta .cm-btn { background: var(--cm-ink); color: #fff !important; }
        .cm-cta .cm-btn:hover { background: #0d1830; }
        .cm-footer { display: grid; grid-template-columns: 1.7fr 1fr 1fr 1fr; gap: 2.5rem; margin-top: 1.25rem; padding: 3rem 2.75rem; border-radius: 28px; background: var(--cm-nav-bg); color: var(--cm-nav-text); }
        .cm-footer > div:first-child p { margin-top: 1rem; max-width: 36ch; font-size: .92rem; opacity: .8; }
        .cm-footer h3 { margin-bottom: 1rem; font-size: 1rem; }
        .cm-footer ul { display: grid; gap: .6rem; margin: 0; padding: 0; list-style: none; font-size: .93rem; }
        .cm-footer a { text-decoration: none; opacity: .85; }
        .cm-footer a:hover { opacity: 1; color: var(--cm-accent); }
        .cm-copy { margin-top: 1.25rem; text-align: center; font-size: .88rem; color: var(--cm-ink-soft); }

        /* Responsif */
        @media (max-width: 1000px) {
            .cm-grid--4 { grid-template-columns: repeat(2, 1fr); }
            .cm-grid--5 { grid-template-columns: repeat(3, 1fr); }
            .cm-grid--3 { grid-template-columns: 1fr; }
            .cm-hero { grid-template-columns: 1fr; gap: 2.5rem; }
            .cm-hero__logo { height: 170px; }
            .cm-footer { grid-template-columns: 1fr 1fr; }
            .cm-panel ul { grid-template-columns: 1fr; gap: 1.5rem; }
        }
        @media (max-width: 860px) {
            .cm-nav__inner { flex-wrap: wrap; }
            .cm-burger { display: block; margin-left: auto; padding: .45rem .9rem; border-radius: 999px; box-shadow: inset 0 0 0 2px rgba(255, 255, 255, .4); cursor: pointer; font-weight: 700; }
            .cm-auth { display: none; }
            .cm-menu { display: none; flex-direction: column; align-items: stretch; width: 100%; margin: .5rem 0 0; }
            .cm-toggle:checked ~ .cm-menu { display: flex; }
            .cm-menu__auth { display: flex; gap: .5rem; padding: .5rem .9rem; }
            .cm-drop__list { display: block; position: static; min-width: 0; padding: 0 0 0 .9rem; background: transparent; color: inherit; box-shadow: none; }
            .cm-drop__list a:hover { background: rgba(255, 255, 255, .12); }
        }
        @media (max-width: 600px) {
            .cm-section { padding-top: 4rem; }
            .cm-grid--4, .cm-footer { grid-template-columns: 1fr; }
            .cm-grid--5 { grid-template-columns: repeat(2, 1fr); }
            .cm-news a { grid-template-columns: 1fr; gap: .25rem; }
            .cm-cta, .cm-footer { padding: 2rem 1.5rem; }
            .cm-hero { padding-top: 1rem; }
            .cm-wa { padding: .85rem; }
            .cm-wa span { display: none; }
            .cm-hero__logo { height: 130px; }
        }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .cm-btn, .cm-prog, .cm-news a, .cm-slider__btn, .cm-slider__dots button { transition: none; }
            .cm-run { overflow-x: auto; }
            .cm-run__track { animation: none; }
            .cm-run__group[aria-hidden="true"] { display: none; }
            .cm-card:hover, .cm-mentor:hover, .cm-wa:hover { transform: none; }
            .cm-card, .cm-mentor, .cm-wa { transition: none; }
        }
    </style>

    <div class="cm">
        {{-- NAVBAR --}}
        <header class="cm-nav">
            <div class="cm-nav__inner">
            <a href="{{ url('/') }}" aria-label="Creativemu Academy">
                <img class="cm-logo" src="{{ asset('images/logocreativemu.png') }}" alt="Creativemu Academy">
            </a>

            <input type="checkbox" id="cm-toggle" class="cm-toggle" aria-label="Buka menu">
            <label for="cm-toggle" class="cm-burger">Menu</label>

            <ul class="cm-menu">
                <li class="cm-drop">
                    <a href="#kelas">Program</a>
                    <ul class="cm-drop__list">
                        @foreach ($programs as $p)
                            <li><a href="{{ $p[2] }}" target="_blank" rel="noopener">{{ $p[0] }}</a></li>
                        @endforeach
                    </ul>
                </li>
                <li><a href="#mentor">Mentor</a></li>
                <li><a href="#testimoni">Testimoni</a></li>
                <li><a href="#kabar">Kabar terbaru</a></li>
                <li class="cm-menu__auth">
                    @auth
                        <a class="cm-btn cm-btn--sm" href="{{ route('dashboard') }}">Dashboard</a>
                    @else
                        <a class="cm-btn cm-btn--sm cm-btn--outline" href="{{ route('login') }}">Login</a>
                        <a class="cm-btn cm-btn--sm" href="{{ route('register') }}">Register</a>
                    @endauth
                </li>
            </ul>

            <div class="cm-auth">
                @auth
                    <a class="cm-btn cm-btn--sm" href="{{ route('dashboard') }}">Dashboard</a>
                @else
                    <a class="cm-btn cm-btn--sm cm-btn--outline" href="{{ route('login') }}">Login</a>
                    <a class="cm-btn cm-btn--sm" href="{{ route('register') }}">Register</a>
                @endauth
            </div>
            </div>
        </header>
        <div class="cm-nav-space" aria-hidden="true"></div>

        {{-- HERO --}}
        <section class="cm-hero">
            <div>
                <h1>Tingkatkan skill dan bangun portofolio bersama <span class="cm-mark">Creativemu Academy</span></h1>
                <p class="cm-hero__lead">Pelatihan Digital Marketing dan Software Development yang berfokus pada studi kasus nyata dan portofolio berkualitas.</p>

                @auth
                    <p class="cm-hello">Halo, {{ auth()->user()->name }}!</p>
                    <div class="cm-actions" style="margin-top:1rem">
                        <a class="cm-btn" href="{{ route('dashboard') }}">Buka Dashboard</a>
                        <a class="cm-btn cm-btn--outline" href="#kelas">Jelajahi kelas</a>
                    </div>
                @else
                    <p class="cm-hello">Silakan login untuk melanjutkan.</p>
                    <div class="cm-actions" style="margin-top:1rem">
                        <a class="cm-btn" href="{{ route('login') }}">Login</a>
                        <a class="cm-btn cm-btn--outline" href="{{ route('register') }}">Register</a>
                        <a class="cm-btn cm-btn--outline" href="#kelas">Jelajahi kelas</a>
                    </div>
                @endauth
            </div>

            <div class="cm-hero__media">
                <img class="cm-hero__logo" src="{{ asset('images/logocreativemu.png') }}" alt="Creativemu Academy">
            <div class="cm-slider" role="group" aria-roledescription="carousel" aria-label="Foto kegiatan Creativemu Academy">
                <div class="cm-slider__track" id="cm-slides" tabindex="0">
                    @foreach ($slides as $i => $s)
                        <figure class="cm-slide">
                            <img src="{{ asset('images/' . $s) }}" alt="Dokumentasi kegiatan Creativemu Academy {{ $i + 1 }}" @if ($i > 0) loading="lazy" @endif>
                        </figure>
                    @endforeach
                </div>
                <button type="button" class="cm-slider__btn cm-slider__btn--prev" data-dir="-1" aria-label="Foto sebelumnya"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg></button>
                <button type="button" class="cm-slider__btn cm-slider__btn--next" data-dir="1" aria-label="Foto berikutnya"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg></button>
                <div class="cm-slider__dots"></div>
            </div>
            </div>
        </section>

        {{-- KEUNGGULAN SINGKAT --}}
        <aside class="cm-panel" aria-label="Keunggulan">
                <ul>
                    <li>
                        <span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 15a6 6 0 1 0 0-12 6 6 0 0 0 0 12zM8.5 14 7 21l5-3 5 3-1.5-7"/></svg></span>
                        <div><strong>Sertifikasi BNSP</strong><small>Melalui LSP Teknologi Digital</small></div>
                    </li>
                    <li>
                        <span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 21a8 8 0 0 1 16 0"/></svg></span>
                        <div><strong>Mentor praktisi</strong><small>Belajar langsung dari yang berpengalaman</small></div>
                    </li>
                    <li>
                        <span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h16v16H4zM8 9h8M8 13h8"/></svg></span>
                        <div><strong>Studi kasus nyata</strong><small>Hasilnya menjadi portofolio Anda</small></div>
                    </li>
                </ul>
        </aside>

        {{-- MITRA --}}
        <div class="cm-partners">
            <p>Dipercaya oleh</p>
            {{-- Ganti dengan <img> logo mitra jika sudah ada --}}
            <ul>
                <li>LSP Teknologi Digital</li>
                <li>Alfabank Jogja</li>
                <li>Praxis Academy</li>
            </ul>
        </div>

        {{-- KEUNGGULAN --}}
        <section class="cm-section">
            <div class="cm-head">
                <h2>Apa yang kamu dapatkan di Creativemu Academy?</h2>
                <p>Empat hal yang membuat belajar di sini langsung terasa hasilnya.</p>
            </div>
            <div class="cm-grid cm-grid--4">
                @foreach ($benefits as $b)
                    <article class="cm-card">
                        <div class="cm-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $b[2] }}"/></svg></div>
                        <h3>{{ $b[0] }}</h3>
                        <p>{{ $b[1] }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- PROGRAM --}}
        <section class="cm-section" id="kelas">
            <div class="cm-head">
                <h2>Program pelatihan terpopuler</h2>
                <p>Pilih program sesuai tujuan belajar atau kebutuhan tim Anda.</p>
            </div>
            <div class="cm-grid cm-grid--4">
                @foreach ($programs as $p)
                    <a class="cm-card cm-prog" href="{{ $p[2] }}" target="_blank" rel="noopener">
                        <h3>{{ $p[0] }}</h3>
                        <p>{{ $p[1] }}</p>
                        <span>Lihat detail</span>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- MENTOR --}}
        <section class="cm-section" id="mentor">
            <div class="cm-head">
                <h2>Mentor yang ahli di bidangnya</h2>
                <p>Semua mentor aktif berpraktik, jadi materinya selalu relevan.</p>
            </div>
            <div class="cm-run">
                <div class="cm-run__track">
                    @for ($copy = 0; $copy < 2; $copy++)
                        <div class="cm-run__group" @if ($copy) aria-hidden="true" @endif>
                            @foreach ($mentors as $m)
                                <article class="cm-mentor">
                                    <div class="cm-mentor__photo">
                                        @if (!empty($m[2]))
                                            <img src="{{ asset('images/' . $m[2]) }}" alt="@if (!$copy)Foto {{ $m[0] }}@endif" loading="lazy">
                                        @else
                                            <span aria-hidden="true">{{ strtoupper(mb_substr($m[0], 0, 1)) }}</span>
                                        @endif
                                    </div>
                                    <div class="cm-mentor__info">
                                        <h3>{{ $m[0] }}</h3>
                                        <p>{{ $m[1] }}</p>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endfor
                </div>
            </div>
        </section>

        {{-- TESTIMONI (contoh, ganti dengan testimoni asli) --}}
        <section class="cm-section" id="testimoni">
            <div class="cm-head">
                <h2>Testimoni alumni</h2>
                <p>Cerita dari peserta yang sudah merasakan pelatihannya.</p>
            </div>
            <div class="cm-grid cm-grid--3">
                @foreach ($testimonials as $t)
                    <blockquote class="cm-quote">
                        <p>{{ $t[1] }}</p>
                        <footer>{{ $t[0] }}</footer>
                    </blockquote>
                @endforeach
            </div>
        </section>

        {{-- KABAR TERBARU --}}
        <section class="cm-section" id="kabar">
            <div class="cm-head">
                <h2>Seputar Creativemu Academy terbaru</h2>
                <p>Kegiatan dan program yang baru kami jalankan.</p>
            </div>
            <ul class="cm-news">
                @foreach ($news as $n)
                    <li>
                        <a href="{{ $n[2] }}" target="_blank" rel="noopener">
                            <time>{{ $n[1] }}</time>
                            <strong>{{ $n[0] }}</strong>
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>

        {{-- CTA --}}
        <section class="cm-cta">
            <div>
                <h2>Mulai pelatihan dan bangun portofoliomu sekarang</h2>
                <p>Ikuti pelatihan Digital Marketing dan Software Development bersama Creativemu Academy.</p>
            </div>
            <a class="cm-btn" href="{{ $wa }}" target="_blank" rel="noopener">Konsultasi gratis</a>
        </section>

        {{-- FOOTER --}}
        <footer class="cm-footer">
            <div>
                <img class="cm-logo" src="{{ asset('images/logocreativemu.png') }}" alt="Creativemu Academy">
                <p>Lembaga pendidikan dan pelatihan Digital Marketing, Teknologi Informasi, dan pengembangan SDM yang mencetak generasi kreatif dan berkarakter unggul.</p>
            </div>
            <div>
                <h3>Menu</h3>
                <ul>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="https://creativemuacademy.com/tentang/" target="_blank" rel="noopener">Tentang kami</a></li>
                    <li><a href="https://creativemuacademy.com/galeri/" target="_blank" rel="noopener">Galeri</a></li>
                    <li><a href="https://creativemuacademy.com/contact/" target="_blank" rel="noopener">Kontak</a></li>
                </ul>
            </div>
            <div>
                <h3>Layanan</h3>
                <ul>
                    <li><a href="https://creativemuacademy.com/pelatihan/" target="_blank" rel="noopener">Pelatihan reguler</a></li>
                    <li><a href="https://creativemuacademy.com/corporate-training/" target="_blank" rel="noopener">Pelatihan korporat</a></li>
                    <li><a href="https://creativemuacademy.com/sertifikasi/" target="_blank" rel="noopener">Sertifikasi BNSP</a></li>
                </ul>
            </div>
            <div>
                <h3>Hubungi kami</h3>
                <ul>
                    <li><a href="{{ $wa }}" target="_blank" rel="noopener">+62 851-7711-4036</a></li>
                    <li><a href="https://wa.me/6288229657831" target="_blank" rel="noopener">+62 882-2965-7831</a></li>
                    <li><a href="https://www.instagram.com/creativemu_academy/" target="_blank" rel="noopener">Instagram</a></li>
                    <li><a href="https://youtube.com/@creativemuacademy" target="_blank" rel="noopener">YouTube</a></li>
                </ul>
            </div>
        </footer>
        <p class="cm-copy">Copyright &copy; {{ date('Y') }} Creativemu Academy</p>

        <a class="cm-wa" href="{{ $wa }}" target="_blank" rel="noopener" aria-label="Konsultasi gratis via WhatsApp">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/></svg>
            <span>Konsultasi gratis</span>
        </a>
    </div>
    <script>
        (function () {
            var track = document.getElementById('cm-slides');
            if (!track) return;
            var slider = track.parentNode;
            var slides = track.children;
            var dotsBox = slider.querySelector('.cm-slider__dots');
            var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var timer = null;

            function current() { return Math.round(track.scrollLeft / track.clientWidth); }

            function go(i) {
                var n = slides.length;
                i = (i + n) % n;
                track.scrollTo({ left: i * track.clientWidth, behavior: reduce ? 'auto' : 'smooth' });
            }

            for (var d = 0; d < slides.length; d++) {
                (function (n) {
                    var b = document.createElement('button');
                    b.type = 'button';
                    b.setAttribute('aria-label', 'Foto ' + (n + 1));
                    b.addEventListener('click', function () { go(n); });
                    dotsBox.appendChild(b);
                })(d);
            }

            function mark() {
                var c = current();
                for (var k = 0; k < dotsBox.children.length; k++) {
                    dotsBox.children[k].setAttribute('aria-current', k === c ? 'true' : 'false');
                }
            }

            slider.querySelectorAll('.cm-slider__btn').forEach(function (btn) {
                btn.addEventListener('click', function () { go(current() + Number(btn.dataset.dir)); });
            });

            track.addEventListener('scroll', mark);
            track.addEventListener('keydown', function (e) {
                if (e.key === 'ArrowLeft') go(current() - 1);
                if (e.key === 'ArrowRight') go(current() + 1);
            });

            function start() { if (!reduce && !timer) timer = setInterval(function () { go(current() + 1); }, 5000); }
            function stop() { clearInterval(timer); timer = null; }

            slider.addEventListener('mouseenter', stop);
            slider.addEventListener('mouseleave', start);
            slider.addEventListener('focusin', stop);
            slider.addEventListener('focusout', start);
            slider.addEventListener('touchstart', stop, { passive: true });

            mark();
            start();
        })();
    </script>
    <script>
        (function () {
            var root = document.querySelector('.cm');
            var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (!root || reduce || !('IntersectionObserver' in window)) return;

            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (e) {
                    if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); }
                });
            }, { threshold: 0.12 });

            root.querySelectorAll('.cm-section, .cm-panel, .cm-cta').forEach(function (el) {
                el.classList.add('cm-reveal');
                io.observe(el);
            });
            root.classList.add('cm-js');
        })();
    </script>
@endsection