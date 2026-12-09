@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=DM+Sans:wght@400;500;700&display=swap');

        .lt-auth {
            --lt-ink: #14213d;
            --lt-ink-soft: #3d4a66;
            --lt-mist: #e9eef5;
            --lt-sun: #ffb703;
            --lt-sun-dark: #e09f00;
            --lt-error: #b42318;

            font-family: 'DM Sans', system-ui, sans-serif;
            color: var(--lt-ink);
            max-width: 480px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .lt-auth__card {
            overflow: hidden;
            border-radius: 28px;
            background: #fff;
            box-shadow: 0 24px 48px -24px rgba(20, 33, 61, .45);
        }

        .lt-auth__head {
            padding: 2.25rem 2rem 2rem;
            background: var(--lt-ink);
            color: #fff;
            border-radius: 0 0 50% 50% / 0 0 24px 24px;
        }

        .lt-auth__title {
            margin: 0 0 .4rem;
            font-family: 'Bricolage Grotesque', 'DM Sans', sans-serif;
            font-weight: 800;
            font-size: 2rem;
            letter-spacing: -.02em;
        }

        .lt-auth__sub {
            margin: 0;
            color: #c9d3e6;
        }

        .lt-auth__form {
            padding: 2rem;
        }

        .lt-field {
            margin-bottom: 1.15rem;
        }

        .lt-field label {
            display: block;
            margin-bottom: .4rem;
            font-weight: 700;
            font-size: .95rem;
        }

        .lt-field input {
            width: 100%;
            box-sizing: border-box;
            padding: .8rem 1rem;
            border: 2px solid var(--lt-mist);
            border-radius: 14px;
            background: var(--lt-mist);
            color: var(--lt-ink);
            font: inherit;
            transition: border-color .2s ease, background .2s ease;
        }

        .lt-field input:focus {
            outline: none;
            border-color: var(--lt-sun);
            background: #fff;
        }

        .lt-field--invalid input {
            border-color: var(--lt-error);
            background: #fff;
        }

        .lt-error {
            margin: .4rem 0 0;
            font-size: .875rem;
            color: var(--lt-error);
        }

        .lt-submit {
            width: 100%;
            margin-top: .5rem;
            padding: .9rem 1.6rem;
            border: 0;
            border-radius: 999px;
            background: var(--lt-sun);
            color: var(--lt-ink);
            font: inherit;
            font-weight: 700;
            cursor: pointer;
            transition: background .2s ease, transform .2s ease;
        }

        .lt-submit:hover {
            background: var(--lt-sun-dark);
            transform: translateY(-2px);
        }

        .lt-submit:focus-visible {
            outline: 3px solid var(--lt-ink);
            outline-offset: 3px;
        }

        .lt-auth__foot {
            margin: 1.5rem 0 0;
            text-align: center;
            color: var(--lt-ink-soft);
        }

        .lt-auth__foot a {
            color: var(--lt-ink);
            font-weight: 700;
        }

        @media (prefers-reduced-motion: reduce) {
            .lt-submit,
            .lt-field input {
                transition: none;
            }

            .lt-submit:hover {
                transform: none;
            }
        }
    </style>

    <div class="lt-auth">
        <div class="lt-auth__card">
            <div class="lt-auth__head">
                <h1 class="lt-auth__title">Buat akun baru</h1>
                <p class="lt-auth__sub">Isi data di bawah untuk mulai memakai Laraveltest.</p>
            </div>

            <form class="lt-auth__form" method="POST" action="{{ route('register') }}">
                @csrf

                <div class="lt-field @error('name') lt-field--invalid @enderror">
                    <label for="name">Nama lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}"
                           required autofocus autocomplete="name">
                    @error('name')
                        <p class="lt-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="lt-field @error('email') lt-field--invalid @enderror">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                           required autocomplete="email">
                    @error('email')
                        <p class="lt-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="lt-field @error('password') lt-field--invalid @enderror">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password"
                           required autocomplete="new-password">
                    @error('password')
                        <p class="lt-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="lt-field">
                    <label for="password_confirmation">Konfirmasi password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation"
                           required autocomplete="new-password">
                </div>

                <button class="lt-submit" type="submit">Daftar</button>

                <p class="lt-auth__foot">
                    Sudah punya akun? <a href="{{ route('login') }}">Login</a>
                </p>
            </form>
        </div>
    </div>
@endsection