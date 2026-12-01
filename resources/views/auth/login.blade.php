<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk - Helpdesk Kampus</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f8fafc] text-slate-900 antialiased">
    @php
        $loginAction = \Illuminate\Support\Facades\Route::has('login.store') ? route('login.store') : url('/login');
        $errorBag = $errors ?? new \Illuminate\Support\ViewErrorBag;
        $hasAuthError = $errorBag->any() || session()->has('error');
    @endphp

    <div class="grid min-h-screen grid-cols-1 lg:grid-cols-2">
        {{-- Left Hero Panel --}}
        <section
            class="login-hero-bg relative flex flex-col justify-between overflow-hidden px-7 py-8 text-white sm:px-12 sm:py-10 lg:px-14 lg:py-12"
            aria-label="Tentang Helpdesk Kampus"
        >
            {{-- Concentric Subtle Rings --}}
            <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
                <div class="login-ring-outer absolute -bottom-56 -right-32 flex h-[560px] w-[560px] items-center justify-center rounded-full border border-white/[0.08]">
                    <div class="login-ring-mid flex h-[420px] w-[420px] items-center justify-center rounded-full border border-white/[0.11] bg-white/[0.03]">
                        <div class="login-ring-inner h-[270px] w-[270px] rounded-full border border-white/[0.10] bg-white/[0.02]"></div>
                    </div>
                </div>
            </div>

            {{-- Top Brand Lockup --}}
            <div class="login-fade-up relative z-10 flex items-center gap-3.5" style="--enter-delay: 50ms;">
                <span class="brand-mark-gradient login-brand-pulse flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-lg font-extrabold text-white">
                    H
                </span>
                <span class="text-lg font-bold tracking-tight text-white">Helpdesk Kampus</span>
            </div>

            {{-- Center Hero Copy --}}
            <div class="relative z-10 my-10 lg:my-0">
                <p class="login-fade-up text-[11px] font-bold uppercase tracking-[0.18em] text-blue-300/90" style="--enter-delay: 110ms;">
                    LAYANAN TI TERPADU
                </p>
                <h1 class="login-fade-up mt-4 max-w-[470px] text-3xl font-extrabold leading-[1.12] tracking-[-0.025em] text-white sm:text-4xl lg:text-[2.75rem] xl:text-[3rem]" style="--enter-delay: 180ms;">
                    Kelola kendala teknologi dengan lebih cepat dan terukur.
                </h1>
                <p class="login-fade-up mt-5 max-w-[430px] text-sm leading-relaxed text-blue-100/80 sm:text-[15px]" style="--enter-delay: 250ms;">
                    Pantau laporan, tentukan prioritas, dan selesaikan tiket melalui satu ruang kerja yang terorganisasi.
                </p>
            </div>

            {{-- Bottom Footer Stat --}}
            <div class="login-fade-up relative z-10 flex items-baseline gap-2.5" style="--enter-delay: 320ms;">
                <span class="text-2xl font-extrabold tracking-tight text-white">24/7</span>
                <span class="text-[13px] text-blue-100/75">Pencatatan laporan</span>
            </div>
        </section>

        {{-- Right Login Form Panel --}}
        <main class="flex items-center justify-center bg-[#f8fafc] px-5 py-10 sm:px-8 lg:px-12">
            <div
                @class([
                    'w-full max-w-[440px] rounded-[24px] border border-slate-200/70 bg-white p-7 shadow-[0_24px_60px_-16px_rgba(15,23,42,0.10),0_4px_16px_-4px_rgba(15,23,42,0.04)] sm:p-10',
                    'login-shake' => $hasAuthError,
                    'login-fade-up' => ! $hasAuthError,
                ])
                @if (! $hasAuthError) style="--enter-delay: 100ms;" @endif
            >
                <div @class(['login-fade-up' => ! $hasAuthError]) @if (! $hasAuthError) style="--enter-delay: 170ms;" @endif>
                    <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#1652e8]">
                        SELAMAT DATANG
                    </p>
                    <h2 class="mt-1.5 text-[26px] font-extrabold tracking-tight text-slate-900">
                        Masuk ke ruang petugas
                    </h2>
                    <p class="mt-1.5 text-[13.5px] leading-relaxed text-slate-500">
                        Gunakan akun yang telah diberikan oleh administrator.
                    </p>
                </div>

                @if (session('status'))
                    <div role="status" class="mt-5 rounded-xl border border-blue-200 bg-blue-50 px-3.5 py-2.5 text-xs font-medium text-blue-800">
                        {{ session('status') }}
                    </div>
                @endif

                @if (session('error'))
                    <div role="alert" class="mt-5 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs font-medium text-rose-700">
                        {{ session('error') }}
                    </div>
                @endif

                <form
                    method="POST"
                    action="{{ $loginAction }}"
                    data-loading-submit="Memproses..."
                    class="mt-6 space-y-4"
                >
                    @csrf

                    {{-- Email --}}
                    <div @class(['login-fade-up' => ! $hasAuthError]) @if (! $hasAuthError) style="--enter-delay: 220ms;" @endif>
                        <label for="email" class="mb-1.5 block text-[13px] font-semibold text-slate-700">
                            Alamat email
                        </label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            placeholder="admin@kampus.test"
                            required
                            autofocus
                            autocomplete="email"
                            @if ($errorBag->has('email'))
                                aria-invalid="true"
                                aria-describedby="email-error"
                            @endif
                            @class([
                                'w-full rounded-xl border px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 transition duration-200 focus:-translate-y-px focus:bg-white focus:outline-none focus:ring-4',
                                'border-rose-400 bg-rose-50/40 focus:border-rose-500 focus:ring-rose-500/15' => $errorBag->has('email'),
                                'border-slate-200/90 bg-[#eef4ff]/65 focus:border-[#2563eb] focus:ring-blue-500/15' => ! $errorBag->has('email'),
                            ])
                        >
                        @if ($errorBag->has('email'))
                            <p id="email-error" class="mt-1.5 text-xs font-medium text-rose-600">{{ $errorBag->first('email') }}</p>
                        @endif
                    </div>

                    {{-- Password --}}
                    <div @class(['login-fade-up' => ! $hasAuthError]) @if (! $hasAuthError) style="--enter-delay: 270ms;" @endif>
                        <label for="password" class="mb-1.5 block text-[13px] font-semibold text-slate-700">
                            Kata sandi
                        </label>
                        <div class="relative">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                autocomplete="current-password"
                                @if ($errorBag->has('password'))
                                    aria-invalid="true"
                                    aria-describedby="password-error"
                                @endif
                                @class([
                                    'w-full rounded-xl border px-4 py-2.5 pr-11 text-sm text-slate-900 placeholder:text-slate-400 transition duration-200 focus:-translate-y-px focus:bg-white focus:outline-none focus:ring-4',
                                    'border-rose-400 bg-rose-50/40 focus:border-rose-500 focus:ring-rose-500/15' => $errorBag->has('password'),
                                    'border-slate-200/90 bg-[#eef4ff]/65 focus:border-[#2563eb] focus:ring-blue-500/15' => ! $errorBag->has('password'),
                                ])
                            >
                            <button
                                type="button"
                                data-password-toggle="password"
                                aria-label="Tampilkan kata sandi"
                                aria-pressed="false"
                                class="absolute inset-y-0 right-0 flex cursor-pointer items-center px-3.5 text-slate-400 transition hover:text-slate-600 focus:outline-none focus-visible:text-blue-600"
                            >
                                <svg data-eye-open class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg data-eye-closed class="hidden h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.6 10.7a3 3 0 0 0 4.2 4.2M9.9 5.2A9.8 9.8 0 0 1 12 5c6 0 9.5 7 9.5 7a16.8 16.8 0 0 1-3.3 4.3M6.2 6.2A16.5 16.5 0 0 0 2.5 12s3.5 7 9.5 7a9.7 9.7 0 0 0 4.3-1" />
                                </svg>
                            </button>
                        </div>
                        @if ($errorBag->has('password'))
                            <p id="password-error" class="mt-1.5 text-xs font-medium text-rose-600">{{ $errorBag->first('password') }}</p>
                        @endif
                    </div>

                    {{-- Remember Me --}}
                    <div @class(['pt-0.5', 'login-fade-up' => ! $hasAuthError]) @if (! $hasAuthError) style="--enter-delay: 310ms;" @endif>
                        <label for="remember" class="inline-flex cursor-pointer items-center gap-2.5 text-[13px] text-slate-600 select-none">
                            <input
                                id="remember"
                                name="remember"
                                type="checkbox"
                                value="1"
                                @checked(old('remember'))
                                class="h-4 w-4 rounded border-slate-300 text-[#1652e8] focus:ring-2 focus:ring-blue-500/30"
                            >
                            <span>Ingat saya pada perangkat ini</span>
                        </label>
                    </div>

                    {{-- Submit --}}
                    <div @class(['pt-1.5', 'login-fade-up' => ! $hasAuthError]) @if (! $hasAuthError) style="--enter-delay: 350ms;" @endif>
                        <button
                            type="submit"
                            data-submit-button
                            class="login-cta-btn inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#1652e8] px-4 py-3 text-sm font-semibold text-white shadow-[0_10px_24px_-8px_rgba(22,82,232,0.65)] transition duration-200 hover:-translate-y-0.5 hover:bg-[#1244c4] active:translate-y-0 active:scale-[0.99] active:bg-[#0f39a6] focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-75"
                        >
                            Masuk ke Dashboard
                        </button>
                    </div>
                </form>

                <p @class(['mt-6 text-center text-[11.5px] text-slate-400', 'login-fade-up' => ! $hasAuthError]) @if (! $hasAuthError) style="--enter-delay: 390ms;" @endif>
                    Akun demo: admin@kampus.test &middot; password
                </p>
            </div>
        </main>
    </div>
</body>
</html>
