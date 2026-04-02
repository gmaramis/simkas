@extends('layouts.app')

@section('title', 'Masuk - GSJA Kairos Manado')

@php
    $loginHeroPath = public_path('images/login-hero.jpg');
    $loginHeroWebpPath = public_path('images/login-hero.webp');
    $hasLoginHero = is_file($loginHeroPath) || is_file($loginHeroWebpPath);
    $loginHeroUrl = is_file($loginHeroWebpPath)
        ? asset('images/login-hero.webp')
        : (is_file($loginHeroPath) ? asset('images/login-hero.jpg') : null);
@endphp

@section('content')
<div class="flex min-h-screen w-full flex-col bg-white lg:flex-row">
    {{-- Kiri: visual biru --}}
    <aside class="relative order-1 flex min-h-[220px] w-full shrink-0 flex-col overflow-hidden bg-blue-900 sm:min-h-[260px] lg:order-none lg:min-h-screen lg:w-1/2 xl:w-[46%]">
        @if ($hasLoginHero && $loginHeroUrl)
            <img src="{{ $loginHeroUrl }}" alt=""
                 class="absolute inset-0 h-full w-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-b from-blue-900/45 via-blue-900/20 to-blue-950/88 lg:bg-gradient-to-r lg:from-blue-900/55 lg:via-blue-950/35 lg:to-blue-950/85"
                 aria-hidden="true"></div>
        @else
            <div class="absolute inset-0 bg-gradient-to-br from-blue-600 via-blue-800 to-blue-950" aria-hidden="true"></div>
            <div class="pointer-events-none absolute inset-0" aria-hidden="true">
                <div class="absolute -top-12 right-0 h-56 w-56 rounded-full bg-white/15 blur-3xl sm:h-72 sm:w-72 lg:right-8"></div>
                <div class="absolute left-0 top-1/2 h-80 w-80 -translate-x-1/3 -translate-y-1/2 rounded-full bg-sky-400/25 blur-3xl"></div>
                <div class="absolute bottom-[-20%] right-[-10%] h-96 w-96 rounded-full bg-blue-400/20 blur-3xl"></div>
            </div>
            {{-- Grid halus (biru + putih, modern & ringkas) --}}
            <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.04)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.04)_1px,transparent_1px)] bg-[size:48px_48px] [mask-image:linear-gradient(to_bottom,black,transparent)]"
                 aria-hidden="true"></div>
            {{-- Ilustrasi: gereja + laporan keuangan (SVG lokal, putih–biru) --}}
            <div class="pointer-events-none absolute bottom-0 right-0 z-[5] p-3 sm:p-5 lg:inset-0 lg:flex lg:items-center lg:justify-end lg:p-8 xl:pr-10"
                 aria-hidden="true">
                <img src="{{ asset('images/login-illustration.svg') }}" alt=""
                     width="520" height="420" decoding="async"
                     class="h-auto w-36 max-h-24 object-contain opacity-95 drop-shadow-[0_16px_32px_rgba(30,58,138,0.35)] sm:w-44 sm:max-h-32 lg:max-h-[min(58vh,22rem)] lg:w-[min(92%,21rem)] xl:max-h-[min(62vh,26rem)] xl:w-[min(94%,25rem)]">
            </div>
        @endif

        <div class="relative z-10 flex flex-1 flex-col justify-center px-6 py-10 sm:px-10 sm:py-12 lg:px-12 lg:py-16 xl:px-14">
            <div class="max-w-md">
                <div class="mb-8 flex items-center gap-3" aria-hidden="true">
                    <span class="inline-flex h-1 w-12 rounded-full bg-white/90 shadow-[0_0_20px_rgba(255,255,255,0.35)]"></span>
                    <span class="h-px flex-1 max-w-[4.5rem] bg-gradient-to-r from-white/50 to-transparent"></span>
                </div>
                <figure class="w-fit max-w-[10.5rem] rounded-2xl bg-white p-4 shadow-xl shadow-blue-950/30 ring-2 ring-white/55 sm:max-w-[12rem] sm:p-5">
                    <img src="{{ asset('images/logo-kairos-manado.png') }}"
                         alt="Logo GSJA Kairos Manado"
                         width="192"
                         height="256"
                         decoding="async"
                         class="mx-auto h-auto w-full object-contain object-center">
                </figure>
                <h2 class="mt-6 text-xl font-semibold leading-snug tracking-tight text-white sm:text-2xl">
                    GSJA Kairos Manado
                </h2>
                <p class="mt-2 max-w-sm text-sm font-medium text-blue-100/95 sm:text-base">
                    Keuangan jemaat yang rapi dan transparan melalui Simkas.
                </p>
                <p class="mt-4 flex items-center gap-2 text-xs text-white/55">
                    <img src="{{ asset('images/simkas-logo.png') }}" alt="" class="h-4 w-4 object-contain opacity-90" width="16" height="16">
                    <span>Platform Simkas</span>
                </p>
            </div>
        </div>
    </aside>

    {{-- Kanan: form putih --}}
    <main class="relative order-2 flex w-full flex-1 flex-col justify-center bg-white px-4 py-10 sm:px-8 lg:px-14 xl:px-20">
        {{-- Aksen sudut halus (hanya dekorasi, putih–biru) --}}
        <div class="pointer-events-none absolute right-0 top-0 hidden h-64 w-64 rounded-bl-[100%] bg-blue-50/80 blur-2xl lg:block" aria-hidden="true"></div>
        <div class="pointer-events-none absolute bottom-0 left-0 hidden h-48 w-48 rounded-tr-[100%] bg-blue-50/60 blur-xl lg:block" aria-hidden="true"></div>

        <div class="relative mx-auto w-full max-w-[400px] space-y-10">
            <header class="text-center lg:text-left">
                <div class="mb-4 flex flex-col items-center gap-3 sm:flex-row sm:justify-center sm:gap-4 lg:justify-start">
                    <img src="{{ asset('images/logo-kairos-manado.png') }}"
                         alt=""
                         role="presentation"
                         width="120"
                         height="160"
                         decoding="async"
                         class="h-14 w-auto shrink-0 object-contain sm:h-16">
                    <div class="min-w-0 text-center sm:text-left">
                        <p class="text-sm font-semibold leading-tight text-blue-950 sm:text-base">
                            GSJA Kairos Manado
                        </p>
                        <p class="mt-0.5 text-xs text-blue-600/70">
                            Portal keuangan Simkas
                        </p>
                    </div>
                </div>
                <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-blue-100 bg-blue-50/80 px-3 py-1">
                    <span class="h-1.5 w-1.5 rounded-full bg-blue-600"></span>
                    <span class="text-xs font-semibold uppercase tracking-wide text-blue-700">Masuk</span>
                </div>
                <h1 class="text-[1.65rem] font-semibold tracking-tight text-blue-950 sm:text-3xl">
                    Selamat datang kembali
                </h1>
                <p class="mt-2 text-sm leading-relaxed text-blue-600/75">
                    Lanjutkan ke dashboard dengan akun Anda.
                </p>
            </header>

            <div class="rounded-3xl border border-blue-100/90 bg-white p-7 shadow-[0_24px_48px_-12px_rgba(30,58,138,0.12)] sm:p-8">
                @if (session('sso_error'))
                    <div class="mb-5 rounded-2xl border border-amber-200/80 bg-amber-50 px-4 py-3 text-sm text-amber-950">
                        <p class="font-medium">SSO</p>
                        <p class="mt-1 text-amber-900/90">{{ session('sso_error') }}</p>
                    </div>
                @endif

                <a href="{{ route('login.sso') }}"
                   class="flex w-full items-center justify-center gap-2 rounded-2xl border-2 border-blue-200 bg-white py-3.5 px-4 text-sm font-semibold text-blue-800 shadow-sm transition hover:border-blue-300 hover:bg-blue-50/80 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    <i class="fas fa-shield-halved text-base text-blue-600" aria-hidden="true"></i>
                    Masuk dengan SSO
                </a>
                <p class="mt-2 text-center text-xs text-blue-600/65">
                    @if (config('sso.enabled'))
                        Akun organisasi melalui penyedia identitas
                    @else
                        SSO dapat diaktifkan oleh administrator ketika penyedia sudah siap
                    @endif
                </p>

                <div class="relative my-6">
                    <div class="absolute inset-0 flex items-center" aria-hidden="true">
                        <div class="w-full border-t border-blue-100"></div>
                    </div>
                    <div class="relative flex justify-center text-xs font-medium">
                        <span class="bg-white px-3 text-blue-500">atau masuk dengan email</span>
                    </div>
                </div>

                <form class="space-y-5" method="POST" action="{{ route('login') }}">
                    @csrf

                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-medium text-blue-950">
                            Email
                        </label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                                <i class="fas fa-envelope text-sm text-blue-400" aria-hidden="true"></i>
                            </div>
                            <input id="email" name="email" type="email" autocomplete="email" required
                                   class="block w-full rounded-2xl border bg-blue-50/40 py-3 pl-10 pr-3 text-blue-950 placeholder:text-blue-300/90 shadow-sm transition focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/25 {{ $errors->has('email') ? 'border-red-400 focus:border-red-500 focus:ring-red-500/20' : 'border-blue-100 focus:border-blue-500' }}"
                                   placeholder="nama@email.com"
                                   value="{{ old('email') }}">
                        </div>
                        @error('email')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-medium text-blue-950">
                            Kata sandi
                        </label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                                <i class="fas fa-lock text-sm text-blue-400" aria-hidden="true"></i>
                            </div>
                            <input id="password" name="password" type="password" autocomplete="current-password" required
                                   class="block w-full rounded-2xl border bg-blue-50/40 py-3 pl-10 pr-3 text-blue-950 placeholder:text-blue-300/90 shadow-sm transition focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/25 {{ $errors->has('password') ? 'border-red-400 focus:border-red-500 focus:ring-red-500/20' : 'border-blue-100 focus:border-blue-500' }}"
                                   placeholder="••••••••">
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox"
                               class="h-4 w-4 rounded border-blue-200 text-blue-600 focus:ring-blue-500/40">
                        <label for="remember" class="ml-2.5 block text-sm text-blue-800/80">
                            Ingat saya
                        </label>
                    </div>

                    <button type="submit"
                            class="flex w-full items-center justify-center gap-2 rounded-2xl bg-blue-600 py-3.5 px-4 text-sm font-semibold text-white shadow-lg shadow-blue-600/25 transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        <i class="fas fa-arrow-right-to-bracket text-sm opacity-95" aria-hidden="true"></i>
                        Masuk
                    </button>

                    @if ($errors->any())
                        <div class="rounded-2xl border border-red-100 bg-red-50 p-4">
                            <div class="flex gap-3">
                                <i class="fas fa-circle-exclamation mt-0.5 flex-shrink-0 text-red-500" aria-hidden="true"></i>
                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-red-900">
                                        Terjadi kesalahan
                                    </p>
                                    <ul class="mt-2 list-disc space-y-1 pl-4 text-sm text-red-800/90">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </main>
</div>
@endsection
