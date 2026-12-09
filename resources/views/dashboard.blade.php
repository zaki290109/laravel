@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=DM+Sans:wght@400;500;700&display=swap');

        .cmd {
            /* Samakan dengan variabel warna di halaman welcome */
            --cm-ink: #14213d;
            --cm-ink-soft: #4a566f;
            --cm-line: #dde4ee;
            --cm-mist: #f1f5fa;
            --cm-accent: #ffb703;
            --cm-accent-dark: #e09f00;
            --cm-nav-bg: #14213d;

            font-family: 'DM Sans', system-ui, sans-serif;
            color: var(--cm-ink);
            max-width: 860px;
            margin: 2rem auto 3rem;
            padding: 0 1.25rem;
            line-height: 1.6;
        }
        .cmd *, .cmd *::before, .cmd *::after { box-sizing: border-box; }
        .cmd a { color: inherit; }

        .cmd__hero { display: flex; align-items: center; gap: 1.75rem; padding: 2.5rem; border-radius: 28px; background: var(--cm-nav-bg); color: #fff; box-shadow: 0 24px 48px -28px rgba(20, 33, 61, .6); }
        .cmd__avatar { flex: none; display: grid; place-items: center; width: 88px; height: 88px; border-radius: 50%; background: var(--cm-accent); color: var(--cm-ink); font-family: 'Bricolage Grotesque', sans-serif; font-weight: 800; font-size: 2.2rem; box-shadow: 0 0 0 6px rgba(255, 255, 255, .15); }
        .cmd__title { margin: 0; font-family: 'Bricolage Grotesque', 'DM Sans', sans-serif; font-weight: 800; font-size: clamp(1.7rem, 4vw, 2.4rem); letter-spacing: -.02em; line-height: 1.15; overflow-wrap: anywhere; }
        .cmd__status { display: inline-flex; align-items: center; gap: .5rem; margin-top: .75rem; padding: .35rem .9rem; border-radius: 999px; background: rgba(255, 255, 255, .12); font-size: .92rem; font-weight: 500; }
        .cmd__status::before { content: ''; width: 9px; height: 9px; border-radius: 50%; background: #4ade80; }

        .cmd__grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.25rem; margin-top: 1.25rem; }
        .cmd__card { padding: 1.5rem 1.75rem; border: 1px solid var(--cm-line); border-radius: 20px; background: #fff; }
        .cmd__label { margin: 0 0 .35rem; font-size: .88rem; color: var(--cm-ink-soft); }
        .cmd__value { margin: 0; font-weight: 700; font-size: 1.1rem; overflow-wrap: anywhere; }

        .cmd__actions { margin-top: 1.5rem; }
        .cmd__btn { display: inline-flex; align-items: center; justify-content: center; padding: .8rem 1.6rem; border-radius: 999px; background: var(--cm-accent); color: var(--cm-ink); font-weight: 700; text-decoration: none; transition: background .2s ease; }
        .cmd__btn:hover { background: var(--cm-accent-dark); }
        .cmd__btn:focus-visible { outline: 3px solid var(--cm-accent); outline-offset: 3px; }

        @media (max-width: 600px) {
            .cmd__hero { flex-direction: column; align-items: flex-start; padding: 2rem 1.5rem; }
        }
        @media (prefers-reduced-motion: reduce) {
            .cmd__btn { transition: none; }
        }
    </style>

    <div class="cmd">
        <section class="cmd__hero">
            <div class="cmd__avatar" aria-hidden="true">
                {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div>
                <h1 class="cmd__title">Halo, {{ auth()->user()->name }}!</h1>
                <span class="cmd__status">Login berhasil.</span>
            </div>
        </section>

        <section class="cmd__grid">
            <div class="cmd__card">
                <p class="cmd__label">Nama</p>
                <p class="cmd__value">{{ auth()->user()->name }}</p>
            </div>
            <div class="cmd__card">
                <p class="cmd__label">Email</p>
                <p class="cmd__value">{{ auth()->user()->email }}</p>
            </div>
        </section>

        <div class="cmd__actions">
            <a class="cmd__btn" href="{{ url('/') }}">Kembali ke beranda</a>
        </div>
    </div>
@endsection