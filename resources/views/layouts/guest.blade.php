<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'PLN Fleet') }}</title>

        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="guest-shell antialiased text-slate-800">
        <div class="guest-layout min-h-screen lg:flex">
            <aside class="guest-aside hidden lg:flex lg:w-[46%]">
                <svg class="guest-route-art" viewBox="0 0 700 760" fill="none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
                    <path class="guest-route-line" d="M72 678C164 632 182 542 279 512C365 486 389 410 430 338C470 268 509 220 628 170" stroke="white" stroke-width="2" stroke-linecap="round" stroke-dasharray="5 10"/>
                    <circle cx="279" cy="512" r="8" fill="#FFF200"/>
                    <circle cx="430" cy="338" r="8" fill="#FFF200"/>
                    <circle class="guest-route-pulse" cx="628" cy="170" r="8" fill="#FFF200"/>
                    <circle cx="628" cy="170" r="17" stroke="#FFF200" stroke-opacity=".55"/>
                </svg>

                <div class="guest-aside-content">
                    <div class="guest-brand">
                        <x-application-logo class="block h-11 w-11 shrink-0 rounded-sm" />
                        <div>
                            <span class="guest-brand-name">PLN Fleet</span>
                            <span class="guest-brand-caption">OPERASIONAL ARMADA</span>
                        </div>
                    </div>

                    <div class="guest-hero-mark" aria-hidden="true">
                        <div class="guest-hero-glow"></div>
                        <x-application-logo class="guest-hero-logo" />
                        <span class="guest-hero-label">PLN FLEET</span>
                    </div>

                    <div class="guest-aside-copy">
                        <p class="guest-kicker"><span></span> PORTAL INTERNAL</p>
                        <h1>Urus armada dinas, tanpa kehilangan jejak.</h1>
                        <p>Catat kendaraan, pantau odometer, atur perawatan, dan rapikan laporan dari satu tempat.</p>
                        <div class="guest-feature-line" aria-label="Fitur portal">
                            <span>Kendaraan</span><i></i><span>Perawatan</span><i></i><span>Laporan</span>
                        </div>
                    </div>

                    <div class="guest-aside-footer">&copy; {{ date('Y') }} PT PLN (Persero) <span>•</span> Penggunaan internal</div>
                </div>
            </aside>

            <main class="guest-main flex flex-1 items-center justify-center p-5 sm:p-10">
                <div class="w-full max-w-[30rem]">
                    <div class="guest-mobile-brand mb-8 flex items-center gap-3 lg:hidden">
                        <x-application-logo class="block h-10 w-10 shrink-0 rounded-md shadow-sm shadow-blue-900/10" />
                        <div>
                            <span class="block text-sm font-bold text-slate-800">PLN Fleet</span>
                            <span class="block text-[10px] font-semibold tracking-[0.16em] text-slate-500">OPERASIONAL ARMADA</span>
                        </div>
                    </div>

                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>
