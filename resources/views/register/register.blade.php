@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=DM+Sans:wght@400;500;700&display=swap');

        .cma {
            /* Samakan dengan variabel warna di halaman welcome */
            --cm-ink: #14213d;
            --cm-ink-soft: #4a566f;
            --cm-line: #dde4ee;
            --cm-mist: #f1f5fa;
            --cm-accent: #ffb703;
            --cm-accent-dark: #e09f00;
            --cm-nav-bg: #14213d;
            --cm-error: #b42318;

            font-family: 'DM Sans', system-ui, sans-serif;
            color: var(--cm-ink);
            max-width: 460px;
            margin: 2rem auto 3rem;
            padding: 0 1.25rem;
            line-height: 1.6;
        }
        .cma *, .cma *::before, .cma *::after { box-sizing: border-box; }
        .cma a { color: inherit; }
        .cma__card { overflow: hidden; border-radius: 28px; background: #fff; border: 1px solid var(--cm-line); box-shadow: 0 24px 48px -28px rgba(20, 33, 61, .5); }

        .cma__head { padding: 2rem 2rem 2.25rem; background: var(--cm-nav-bg); color: #fff; border-radius: 0 0 50% 50% / 0 0 24px 24px; }
        .cma__logo { display: block; height: 38px; width: auto; margin-bottom: 1.5rem; }
        .cma__title { margin: 0; font-family: 'Bricolage Grotesque', 'DM Sans', sans-serif; font-weight: 800; font-size: 2rem; letter-spacing: -.02em; line-height: 1.15; }
        .cma__sub { margin: .5rem 0 0; color: #c3cee2; }

        .cma__form { padding: 2rem; }
        .cma__field { margin-bottom: 1.15rem; }
        .cma__field label { display: block; margin-bottom: .4rem; font-weight: 700; font-size: .95rem; }
        .cma__field input { width: 100%; padding: .8rem 1rem; border: 2px solid var(--cm-mist); border-radius: 14px; background: var(--cm-mist); color: var(--cm-ink); font: inherit; transition: border-color .2s ease, background .2s ease; }
        .cma__field input:focus { outline: none; border-color: var(--cm-accent); background: #fff; }
        .cma__field--invalid input { border-color: var(--cm-error); background: #fff; }
        .cma__msg { margin: .4rem 0 0; font-size: .875rem; color: var(--cm-error); }

        .cma__submit { width: 100%; margin-top: .5rem; padding: .9rem 1.6rem; border: 0; border-radius: 999px; background: var(--cm-accent); color: var(--cm-ink); font: inherit; font-weight: 700; cursor: pointer; transition: background .2s ease; }
        .cma__submit:hover { background: var(--cm-accent-dark); }
        .cma__submit:focus-visible, .cma a:focus-visible { outline: 3px solid var(--cm-accent); outline-offset: 3px; }

        .cma__foot { margin: 1.5rem 0 0; text-align: center; color: var(--cm-ink-soft); font-size: .95rem; }
        .cma__foot a { color: var(--cm-ink); font-weight: 700; }
        .cma__back { display: block; margin-top: 1.25rem; text-align: center; font-size: .92rem; color: var(--cm-ink-soft); }

        @media (prefers-reduced-motion: reduce) {
            .cma__submit, .cma__field input { transition: none; }
        }
    </style>

    <div class="cma">
        <div class="cma__card">
            <div class="cma__head">
                <img class="cma__logo" src="{{ asset('images/logocreativemu.png') }}" alt="Creativemu Academy">
                <h1 class="cma__title">Buat akun baru</h1>
                <p class="cma__sub">Isi data di bawah untuk mulai memakai Laraveltest.</p>
            </div>

            <form class="cma__form" method="POST" action="{{ route('register') }}">
                @csrf

                <div class="cma__field @error('name') cma__field--invalid @enderror">
                    <label for="name">Nama lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}"
                           required autofocus autocomplete="name">
                    @error('name')
                        <p class="cma__msg">{{ $message }}</p>
                    @enderror
                </div>

                <div class="cma__field @error('email') cma__field--invalid @enderror">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                           required autocomplete="email">
                    @error('email')
                        <p class="cma__msg">{{ $message }}</p>
                    @enderror
                </div>

                <div class="cma__field @error('password') cma__field--invalid @enderror">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password"
                           required autocomplete="new-password">
                    @error('password')
                        <p class="cma__msg">{{ $message }}</p>
                    @enderror
                </div>

                <div class="cma__field">
                    <label for="password_confirmation">Konfirmasi password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation"
                           required autocomplete="new-password">
                </div>

                <button class="cma__submit" type="submit">Daftar</button>

                <p class="cma__foot">
                    Sudah punya akun? <a href="{{ route('login') }}">Login</a>
                </p>
                <a class="cma__back" href="{{ url('/') }}">Kembali ke beranda</a>
            </form>
        </div>
    </div>
@endsection