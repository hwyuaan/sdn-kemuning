<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Website Resmi SDN Kemuning — Sekolah Dasar Negeri yang cerdas, berkarakter, ramah anak, dan berprestasi.">
    <title>SDN Kemuning — Sekolah Cerdas, Berkarakter &amp; Ceria</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="overflow-x-hidden bg-[#fffdf8] text-slate-900 antialiased">
    <!-- Top Info Ribbon -->
    <div class="bg-gradient-to-r from-red-700 via-red-600 to-orange-600 py-2 text-sm font-medium text-white">
        <div class="mx-auto flex w-[min(1180px,92%)] flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2.5">
                <span class="inline-flex items-center rounded-full bg-white/20 px-3 py-0.5 text-xs font-bold tracking-wide">INFO PPDB</span>
                <span>Penerimaan Peserta Didik Baru SDN Kemuning Tahun Ajaran Baru telah dibuka!</span>
            </div>
            <button type="button" class="cursor-pointer font-bold underline underline-offset-4 hover:text-amber-100" data-open-ppdb>
                Daftar Sekarang &rarr;
            </button>
        </div>
    </div>

    <!-- Sticky Header & Navbar -->
    <header id="siteHeader" class="sticky top-0 z-50 border-b border-slate-200/70 bg-[#fffdf8]/90 backdrop-blur-md transition-shadow duration-200">
        <div class="relative mx-auto flex w-[min(1180px,92%)] items-center justify-between gap-4 py-3">
            <a href="#beranda" class="group flex shrink-0 items-center gap-3" aria-label="Beranda SDN Kemuning">
                <img src="/images/logo-sdn-kemuning-navbar.png" alt="Logo SDN Kemuning" class="h-12 w-12 shrink-0 object-contain transition-transform duration-300 group-hover:scale-105 sm:h-14 sm:w-14">
                <div class="flex flex-col leading-tight">
                    <span class="font-[family-name:var(--font-display)] text-lg font-bold whitespace-nowrap text-slate-900 sm:text-xl">SDN Kemuning</span>
                    <span class="text-[11px] font-semibold whitespace-nowrap text-slate-500 sm:text-xs">Cerdas &bull; Berkarakter &bull; Ceria</span>
                </div>
            </a>

            <nav aria-label="Navigasi utama">
                <ul id="navMenu" class="hidden flex-col items-start gap-3.5 border-b border-slate-200 bg-[#fffdf8] px-[5%] py-4 shadow-lg max-lg:absolute max-lg:inset-x-0 max-lg:top-full lg:flex lg:flex-row lg:items-center lg:gap-7 lg:border-none lg:bg-transparent lg:p-0 lg:shadow-none">
                    <li><a href="#beranda" class="font-semibold whitespace-nowrap text-red-600 transition-colors hover:text-red-600">Beranda</a></li>
                    <li><a href="#galeri" class="font-semibold whitespace-nowrap text-slate-700 transition-colors hover:text-red-600">Aktivitas Murid</a></li>
                    <li><a href="#program" class="font-semibold whitespace-nowrap text-slate-700 transition-colors hover:text-red-600">Program</a></li>
                    <li><a href="#profil" class="font-semibold whitespace-nowrap text-slate-700 transition-colors hover:text-red-600">Profil &amp; Visi</a></li>
                    <li><a href="#berita" class="font-semibold whitespace-nowrap text-slate-700 transition-colors hover:text-red-600">Berita</a></li>
                    <li><a href="#kontak" class="font-semibold whitespace-nowrap text-slate-700 transition-colors hover:text-red-600">Kontak</a></li>
                </ul>
            </nav>

            <div class="flex shrink-0 items-center gap-2.5">
                {{-- <button type="button" class="cursor-pointer rounded-full bg-gradient-to-br from-red-600 to-rose-600 px-4 py-2 text-sm font-bold whitespace-nowrap text-white shadow-md shadow-red-600/25 transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-red-600/35 active:scale-95" data-open-ppdb>
                    Info PPDB
                </button> --}}
                <button type="button" id="navToggle" class="inline-flex h-10 w-10 cursor-pointer items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-900 lg:hidden" aria-label="Buka menu" aria-expanded="false" aria-controls="navMenu">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                        <line x1="4" y1="6" x2="20" y2="6"/>
                        <line x1="4" y1="12" x2="20" y2="12"/>
                        <line x1="4" y1="18" x2="20" y2="18"/>
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <main>
        <!-- Hero Section with Animated Student Illustration -->
        <section id="beranda" class="relative overflow-hidden bg-[radial-gradient(circle_at_12%_18%,rgba(254,243,199,0.9)_0%,transparent_42%),radial-gradient(circle_at_88%_12%,rgba(224,242,254,0.95)_0%,transparent_45%),linear-gradient(180deg,#fffdf8_0%,#fff7ed_100%)] pt-12 pb-16 lg:pt-14 lg:pb-20">
            <div class="mx-auto grid w-[min(1180px,92%)] items-center gap-11 lg:grid-cols-[1.04fr_0.96fr]">
                <div>
                    <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-amber-200 bg-white px-4 py-1.5 text-sm font-bold text-amber-800 shadow-sm shadow-amber-500/10">
                        <span class="h-2.5 w-2.5 animate-pulse rounded-full bg-emerald-500 ring-4 ring-emerald-500/20" aria-hidden="true"></span>
                        <span>Akreditasi A &bull; Sekolah Ramah Anak</span>
                    </div>

                    <h1 class="mb-4 font-[family-name:var(--font-display)] text-4xl leading-[1.13] font-bold tracking-tight text-slate-900 sm:text-5xl">
                        Tumbuh <span class="text-red-600">Cerdas</span>, Berkarakter, dan
                        <span class="text-sky-600">Ceria</span> di SDN Kemuning
                    </h1>

                    <p class="mb-7 max-w-[54ch] text-base leading-relaxed text-slate-700 sm:text-lg">
                        Lingkungan belajar dasar yang hangat, kreatif, dan menyenangkan bagi putra-putri Anda.
                        Kami membina kemampuan literasi, numerasi, budi pekerti, serta bakat siswa sejak dini.
                    </p>

                    <div class="mb-8 flex flex-wrap gap-3.5">
                        {{-- <button type="button" class="cursor-pointer rounded-full bg-gradient-to-br from-red-600 to-rose-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-red-600/25 transition hover:-translate-y-0.5 hover:shadow-xl hover:shadow-red-600/35 active:scale-95 sm:text-base" data-open-ppdb>
                            Daftar PPDB Online
                        </button> --}}
                        <a href="#galeri" class="rounded-full border-2 border-slate-200 bg-white px-6 py-3 text-sm font-bold text-slate-900 shadow-sm transition hover:-translate-y-0.5 hover:border-sky-600 hover:text-sky-600 active:scale-95 sm:text-base">
                            Lihat Aktivitas Murid
                        </a>
                    </div>

                    <div class="grid grid-cols-2 gap-3.5 rounded-2xl border border-slate-200/90 bg-white/90 p-4 shadow-sm sm:grid-cols-4" aria-label="Statistik SDN Kemuning">
                        <div>
                            <div class="font-[family-name:var(--font-display)] text-2xl font-bold text-slate-900" data-count="360" data-suffix="+">360+</div>
                            <div class="mt-0.5 text-xs font-semibold text-slate-500">Murid Aktif</div>
                        </div>
                        <div>
                            <div class="font-[family-name:var(--font-display)] text-2xl font-bold text-slate-900" data-count="24" data-suffix="">24</div>
                            <div class="mt-0.5 text-xs font-semibold text-slate-500">Guru &amp; Tendik</div>
                        </div>
                        <div>
                            <div class="font-[family-name:var(--font-display)] text-2xl font-bold text-slate-900" data-count="10" data-suffix="+">10+</div>
                            <div class="mt-0.5 text-xs font-semibold text-slate-500">Ekstrakurikuler</div>
                        </div>
                        <div>
                            <div class="font-[family-name:var(--font-display)] text-2xl font-bold text-slate-900">A</div>
                            <div class="mt-0.5 text-xs font-semibold text-slate-500">Akreditasi BAN-PDM</div>
                        </div>
                    </div>
                </div>

                <!-- Interactive Animated Student Stage -->
                <div id="studentStage" class="student-stage is-waving relative rounded-[34px] border-[3px] border-white bg-gradient-to-br from-sky-100 via-yellow-100 to-rose-100 p-4 shadow-2xl shadow-slate-900/10 transition-transform duration-200 ease-out sm:p-5">
                    <div id="studentSpeech" class="anim-float-speech relative z-10 mb-3 rounded-2xl border-2 border-amber-200 bg-white px-4 py-2.5 font-[family-name:var(--font-display)] text-sm font-semibold text-slate-900 shadow-lg md:absolute md:-top-3.5 md:left-6 md:mb-0 md:max-w-[280px]">
                        Halo! Selamat datang di SDN Kemuning!
                        <span class="hidden md:block md:absolute md:-bottom-2 md:left-7 md:h-3.5 md:w-3.5 md:rotate-45 md:border-r-2 md:border-b-2 md:border-amber-200 md:bg-white" aria-hidden="true"></span>
                    </div>

                    <div id="studentSvgWrap" class="relative cursor-pointer overflow-hidden rounded-3xl bg-gradient-to-b from-sky-200 via-sky-100 to-green-200" title="Klik gambar murid untuk menyapa!">
                        <div id="confettiLayer" class="pointer-events-none absolute inset-0 overflow-hidden rounded-3xl" aria-hidden="true"></div>

                        <svg class="block h-auto w-full" viewBox="0 0 640 480" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Animasi ilustrasi murid SDN Kemuning berseragam merah putih sedang melambai dan membawa buku">
                            <defs>
                                <linearGradient id="skyGrad" x1="320" y1="0" x2="320" y2="330" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#7DD3FC"/>
                                    <stop offset="1" stop-color="#E0F2FE"/>
                                </linearGradient>
                                <linearGradient id="lawnGrad" x1="320" y1="305" x2="320" y2="480" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#86EFAC"/>
                                    <stop offset="1" stop-color="#4ADE80"/>
                                </linearGradient>
                            </defs>

                            <!-- Sky & Sun -->
                            <rect width="640" height="340" fill="url(#skyGrad)"/>
                            <g transform="translate(538 72)">
                                <g class="anim-sun">
                                    <circle cx="0" cy="0" r="32" fill="#FDE047"/>
                                    <circle cx="0" cy="0" r="42" fill="#FEF08A" fill-opacity="0.4"/>
                                    <g stroke="#FACC15" stroke-width="4" stroke-linecap="round">
                                        <line x1="0" y1="-54" x2="0" y2="-46"/>
                                        <line x1="0" y1="46" x2="0" y2="54"/>
                                        <line x1="-54" y1="0" x2="-46" y2="0"/>
                                        <line x1="46" y1="0" x2="54" y2="0"/>
                                        <line x1="-38" y1="-38" x2="-32" y2="-32"/>
                                        <line x1="32" y1="32" x2="38" y2="38"/>
                                        <line x1="-38" y1="38" x2="-32" y2="32"/>
                                        <line x1="32" y1="-32" x2="38" y2="-38"/>
                                    </g>
                                </g>
                            </g>

                            <!-- Drifting Clouds -->
                            <g class="anim-cloud-1" opacity="0.92">
                                <path d="M74 92C74 81 83 72 94 72C98 60 110 52 123 52C140 52 154 65 155 82C165 83 173 91 173 101C173 111 164 120 153 120H90C81 120 74 108 74 92Z" fill="#FFFFFF"/>
                            </g>
                            <g class="anim-cloud-2" opacity="0.88">
                                <path d="M350 74C350 65 357 58 366 58C370 49 380 42 391 42C405 42 416 53 417 67C425 68 431 75 431 83C431 92 424 99 415 99H364C356 99 350 88 350 74Z" fill="#FFFFFF"/>
                            </g>

                            <!-- Distant Green Hills -->
                            <path d="M0 315C110 265 230 278 335 305C445 332 545 270 640 296V340H0V315Z" fill="#BBF7D0"/>

                            <!-- SDN Kemuning School Building Silhouette -->
                            <g transform="translate(150 162)">
                                <rect x="35" y="54" width="270" height="96" rx="6" fill="#FFFBEB" stroke="#FDE68A" stroke-width="3"/>
                                <path d="M18 58L170 8L322 58H18Z" fill="#EA580C"/>
                                <path d="M30 58L170 14L310 58H30Z" fill="#DC2626"/>
                                <rect x="108" y="64" width="124" height="24" rx="8" fill="#0284C7"/>
                                <text x="170" y="80" text-anchor="middle" fill="#FFFFFF" font-family="Fredoka, sans-serif" font-size="11.5" font-weight="700">SDN KEMUNING</text>
                                <rect x="55" y="86" width="32" height="32" rx="5" fill="#BAE6FD" stroke="#0284C7" stroke-width="2"/>
                                <rect x="253" y="86" width="32" height="32" rx="5" fill="#BAE6FD" stroke="#0284C7" stroke-width="2"/>
                                <rect x="148" y="96" width="44" height="54" rx="6" fill="#92400E"/>
                                <rect x="155" y="102" width="14" height="48" rx="3" fill="#B45309"/>
                                <rect x="172" y="102" width="14" height="48" rx="3" fill="#B45309"/>
                            </g>

                            <!-- Flagpole & Waving Merah-Putih Flag -->
                            <g transform="translate(108 128)">
                                <rect x="0" y="0" width="5" height="184" rx="2.5" fill="#64748B"/>
                                <circle cx="2.5" cy="0" r="5" fill="#F59E0B"/>
                                <g transform="translate(5 8)">
                                    <g class="anim-flag">
                                        <rect x="0" y="0" width="54" height="18" rx="2" fill="#DC2626"/>
                                        <rect x="0" y="18" width="54" height="18" rx="2" fill="#FFFFFF"/>
                                        <rect x="0" y="0" width="54" height="36" rx="2" stroke="#E2E8F0" stroke-width="1"/>
                                    </g>
                                </g>
                            </g>

                            <!-- Schoolyard Lawn & Path -->
                            <rect y="310" width="640" height="170" fill="url(#lawnGrad)"/>
                            <path d="M225 480L270 315H370L415 480H225Z" fill="#FEF3C7" opacity="0.72"/>

                            <!-- Ground Shadows under Students -->
                            <ellipse cx="165" cy="436" rx="46" ry="11" fill="#16A34A" opacity="0.28"/>
                            <ellipse cx="320" cy="442" rx="50" ry="12" fill="#16A34A" opacity="0.3"/>
                            <ellipse cx="475" cy="436" rx="46" ry="11" fill="#16A34A" opacity="0.28"/>

                            <!-- STUDENT 1 (Left): Putri Berhijab Waving -->
                            <g transform="translate(165 320)">
                                <g class="student-char student-char--1">
                                    <rect x="-18" y="68" width="12" height="38" rx="6" fill="#FDBA74"/>
                                    <rect x="6" y="68" width="12" height="38" rx="6" fill="#FDBA74"/>
                                    <rect x="-20" y="88" width="16" height="16" rx="4" fill="#FFFFFF"/>
                                    <rect x="4" y="88" width="16" height="16" rx="4" fill="#FFFFFF"/>
                                    <ellipse cx="-14" cy="108" rx="13" ry="7" fill="#1E293B"/>
                                    <ellipse cx="14" cy="108" rx="13" ry="7" fill="#1E293B"/>

                                    <path d="M-28 24H28L36 74H-36L-28 24Z" fill="#DC2626"/>
                                    <line x1="-12" y1="26" x2="-15" y2="73" stroke="#B91C1C" stroke-width="2"/>
                                    <line x1="0" y1="26" x2="0" y2="73" stroke="#B91C1C" stroke-width="2"/>
                                    <line x1="12" y1="26" x2="15" y2="73" stroke="#B91C1C" stroke-width="2"/>

                                    <g transform="translate(-28 -18)">
                                        <g class="student-arm-wave">
                                            <path d="M4 20C-14 6 -24 -12 -24 -30" stroke="#FFFFFF" stroke-width="15" stroke-linecap="round"/>
                                            <circle cx="-24" cy="-34" r="9" fill="#FDBA74"/>
                                        </g>
                                    </g>

                                    <path d="M26 -16C38 -2 40 16 34 26" stroke="#FFFFFF" stroke-width="14" stroke-linecap="round"/>
                                    <circle cx="33" cy="28" r="8" fill="#FDBA74"/>

                                    <rect x="-28" y="-24" width="56" height="50" rx="14" fill="#FFFFFF" stroke="#E2E8F0" stroke-width="2"/>
                                    <path d="M-10 -24L0 -8L10 -24" fill="#DC2626"/>
                                    <rect x="8" y="-6" width="11" height="13" rx="2.5" fill="#FEE2E2" stroke="#DC2626" stroke-width="1.5"/>

                                    <path d="M-36 -56C-36 -82 -20 -98 0 -98C20 -98 36 -82 36 -56V-20C22 -10 -22 -10 -36 -20V-56Z" fill="#FFFFFF" stroke="#E2E8F0" stroke-width="2"/>
                                    <circle cx="0" cy="-58" r="25" fill="#FED7AA"/>
                                    <ellipse class="student-eye" cx="-9" cy="-60" rx="3.2" ry="4.2" fill="#0F172A"/>
                                    <ellipse class="student-eye" cx="9" cy="-60" rx="3.2" ry="4.2" fill="#0F172A"/>
                                    <circle cx="-15" cy="-52" r="4" fill="#FDA4AF" opacity="0.65"/>
                                    <circle cx="15" cy="-52" r="4" fill="#FDA4AF" opacity="0.65"/>
                                    <path d="M-8 -49C-4 -43 4 -43 8 -49" stroke="#9A3412" stroke-width="2.6" stroke-linecap="round"/>
                                </g>
                            </g>

                            <!-- STUDENT 2 (Center): Putra Holding Books -->
                            <g transform="translate(320 314)">
                                <g class="student-char student-char--2">
                                    <rect x="-36" y="-20" width="72" height="44" rx="16" fill="#0284C7"/>
                                    <rect x="-18" y="66" width="12" height="44" rx="6" fill="#FDBA74"/>
                                    <rect x="6" y="66" width="12" height="44" rx="6" fill="#FDBA74"/>
                                    <rect x="-19" y="92" width="14" height="16" rx="4" fill="#FFFFFF"/>
                                    <rect x="5" y="92" width="14" height="16" rx="4" fill="#FFFFFF"/>
                                    <ellipse cx="-13" cy="112" rx="14" ry="7" fill="#0F172A"/>
                                    <ellipse cx="13" cy="112" rx="14" ry="7" fill="#0F172A"/>

                                    <path d="M-28 24H28L30 72H4L0 52L-4 72H-30L-28 24Z" fill="#DC2626"/>
                                    <rect x="-29" y="23" width="58" height="6" rx="2" fill="#1E293B"/>

                                    <rect x="-30" y="-26" width="60" height="52" rx="14" fill="#FFFFFF" stroke="#E2E8F0" stroke-width="2"/>
                                    <path d="M-4 -25H4L6 2L0 10L-6 2L-4 -25Z" fill="#DC2626"/>
                                    <rect x="10" y="-10" width="12" height="14" rx="2.5" fill="#FEE2E2" stroke="#DC2626" stroke-width="1.5"/>

                                    <path d="M-30 -12C-40 2 -32 16 -18 16" stroke="#FFFFFF" stroke-width="14" stroke-linecap="round"/>
                                    <path d="M30 -12C40 2 32 16 18 16" stroke="#FFFFFF" stroke-width="14" stroke-linecap="round"/>

                                    <g transform="translate(-24 4)">
                                        <rect x="0" y="10" width="48" height="12" rx="3" fill="#F59E0B"/>
                                        <rect x="3" y="0" width="42" height="11" rx="3" fill="#0EA5E9"/>
                                        <rect x="6" y="-9" width="36" height="10" rx="3" fill="#10B981"/>
                                        <line x1="8" y1="16" x2="40" y2="16" stroke="#FEF3C7" stroke-width="2"/>
                                    </g>
                                    <circle cx="-20" cy="15" r="7.5" fill="#FDBA74"/>
                                    <circle cx="20" cy="15" r="7.5" fill="#FDBA74"/>

                                    <circle cx="0" cy="-60" r="27" fill="#FED7AA"/>
                                    <path d="M-28 -64C-28 -84 -14 -94 2 -94C18 -94 30 -82 28 -62C20 -70 8 -73 -8 -68C-16 -66 -22 -64 -28 -64Z" fill="#1E293B"/>
                                    <ellipse class="student-eye" cx="-9" cy="-60" rx="3.4" ry="4.4" fill="#0F172A"/>
                                    <ellipse class="student-eye" cx="9" cy="-60" rx="3.4" ry="4.4" fill="#0F172A"/>
                                    <circle cx="-16" cy="-52" r="4" fill="#FDA4AF" opacity="0.6"/>
                                    <circle cx="16" cy="-52" r="4" fill="#FDA4AF" opacity="0.6"/>
                                    <path d="M-9 -49C-4 -42 4 -42 9 -49" stroke="#9A3412" stroke-width="2.8" stroke-linecap="round"/>
                                </g>
                            </g>

                            <!-- STUDENT 3 (Right): Putri Berkuncir Dua with Star -->
                            <g transform="translate(475 320)">
                                <g class="student-char student-char--3">
                                    <rect x="-17" y="68" width="11" height="38" rx="5.5" fill="#FDBA74"/>
                                    <rect x="6" y="68" width="11" height="38" rx="5.5" fill="#FDBA74"/>
                                    <rect x="-19" y="88" width="15" height="16" rx="4" fill="#FFFFFF"/>
                                    <rect x="4" y="88" width="15" height="16" rx="4" fill="#FFFFFF"/>
                                    <ellipse cx="-13" cy="108" rx="13" ry="7" fill="#1E293B"/>
                                    <ellipse cx="13" cy="108" rx="13" ry="7" fill="#1E293B"/>

                                    <path d="M-27 24H27L35 74H-35L-27 24Z" fill="#DC2626"/>
                                    <line x1="-10" y1="26" x2="-13" y2="73" stroke="#B91C1C" stroke-width="2"/>
                                    <line x1="10" y1="26" x2="13" y2="73" stroke="#B91C1C" stroke-width="2"/>

                                    <g transform="translate(26 -16)">
                                        <g class="student-arm-wave-left">
                                            <path d="M-2 16C14 2 22 -14 22 -30" stroke="#FFFFFF" stroke-width="14" stroke-linecap="round"/>
                                            <circle cx="22" cy="-34" r="8.5" fill="#FDBA74"/>
                                            <path d="M22 -58L26 -48L36 -47L28 -40L30 -30L22 -35L14 -30L16 -40L8 -47L18 -48L22 -58Z" fill="#F59E0B" stroke="#FEF3C7" stroke-width="1.5"/>
                                        </g>
                                    </g>

                                    <path d="M-26 -16C-36 -2 -38 15 -32 25" stroke="#FFFFFF" stroke-width="14" stroke-linecap="round"/>
                                    <circle cx="-31" cy="27" r="8" fill="#FDBA74"/>

                                    <rect x="-27" y="-24" width="54" height="50" rx="14" fill="#FFFFFF" stroke="#E2E8F0" stroke-width="2"/>
                                    <path d="M-9 -24L0 -8L9 -24" fill="#DC2626"/>

                                    <circle cx="-30" cy="-66" r="11" fill="#1E293B"/>
                                    <circle cx="30" cy="-66" r="11" fill="#1E293B"/>
                                    <circle cx="-24" cy="-70" r="4" fill="#DC2626"/>
                                    <circle cx="24" cy="-70" r="4" fill="#DC2626"/>
                                    <circle cx="0" cy="-58" r="25" fill="#FED7AA"/>
                                    <path d="M-26 -62C-26 -80 -14 -88 0 -88C14 -88 26 -80 26 -62C17 -69 6 -71 0 -64C-6 -71 -17 -69 -26 -62Z" fill="#1E293B"/>
                                    <ellipse class="student-eye" cx="-9" cy="-58" rx="3.2" ry="4.2" fill="#0F172A"/>
                                    <ellipse class="student-eye" cx="9" cy="-58" rx="3.2" ry="4.2" fill="#0F172A"/>
                                    <circle cx="-15" cy="-50" r="4" fill="#FDA4AF" opacity="0.65"/>
                                    <circle cx="15" cy="-50" r="4" fill="#FDA4AF" opacity="0.65"/>
                                    <path d="M-8 -47C-3 -41 3 -41 8 -47" stroke="#9A3412" stroke-width="2.6" stroke-linecap="round"/>
                                </g>
                            </g>

                            <!-- Floating Educational Icons & Sparkles -->
                            <g transform="translate(68 232)">
                                <g class="anim-float-slow">
                                    <rect x="0" y="0" width="44" height="44" rx="14" fill="#FFFFFF" fill-opacity="0.92"/>
                                    <path d="M11 16C15 14 19 14.5 22 17C25 14.5 29 14 33 16V30C29 28 25 28.5 22 31C19 28.5 15 28 11 30V16Z" fill="#0284C7"/>
                                </g>
                            </g>

                            <g transform="translate(534 214)">
                                <g class="anim-float-delay">
                                    <rect x="0" y="0" width="44" height="44" rx="14" fill="#FFFFFF" fill-opacity="0.92"/>
                                    <path d="M15 29L27 13L32 17L20 33L14 34L15 29Z" fill="#F59E0B"/>
                                </g>
                            </g>

                            <g transform="translate(242 150)">
                                <g class="anim-sparkle">
                                    <path d="M10 0L12.5 7.5L20 10L12.5 12.5L10 20L7.5 12.5L0 10L7.5 7.5L10 0Z" fill="#F59E0B"/>
                                </g>
                            </g>
                            <g transform="translate(432 134)">
                                <g class="anim-sparkle">
                                    <path d="M8 0L10 6L16 8L10 10L8 16L6 10L0 8L6 6L8 0Z" fill="#EF4444"/>
                                </g>
                            </g>
                        </svg>
                    </div>

                    <div class="mt-3.5 flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap gap-1.5" role="group" aria-label="Kontrol animasi murid">
                            <button type="button" class="cursor-pointer rounded-full border border-red-600 bg-red-600 px-3.5 py-1.5 text-xs font-bold text-white transition hover:-translate-y-0.5" data-stage-mood="wave">Sapa Murid</button>
                            <button type="button" class="cursor-pointer rounded-full border border-slate-900/10 bg-white/90 px-3.5 py-1.5 text-xs font-bold text-slate-700 transition hover:-translate-y-0.5" data-stage-mood="study">Semangat Belajar</button>
                            <button type="button" class="cursor-pointer rounded-full border border-slate-900/10 bg-white/90 px-3.5 py-1.5 text-xs font-bold text-slate-700 transition hover:-translate-y-0.5" data-stage-mood="cheer">Sorak Ceria!</button>
                        </div>
                        <span class="text-xs font-semibold text-slate-700">Klik gambar murid untuk kejutan</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Galeri & Animasi Aktivitas Murid -->
        <section id="galeri" class="bg-gradient-to-b from-white to-slate-50 py-16 lg:py-20">
            <div class="mx-auto w-[min(1180px,92%)]">
                <div class="reveal mb-10">
                    <span class="mb-2.5 inline-block rounded-full bg-red-100 px-3.5 py-1 text-xs font-extrabold tracking-wider text-red-600 uppercase">Dokumentasi Aktvitas Siswa</span>
                    <h2 class="font-[family-name:var(--font-display)] text-3xl font-bold text-slate-900 sm:text-4xl">Keseharian Murid di SDN Kemuning</h2>
                    <p class="mt-2.5 max-w-[60ch] text-slate-500">
                        Suasana belajar yang aktif, eksperimen kreatif, hingga kegiatan kepramukaan yang membentuk karakter mandiri.
                    </p>
                </div>

                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <!-- Card 1: Literasi & Belajar Aktif -->
                    <article class="group reveal flex flex-col overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1.5 hover:border-slate-300 hover:shadow-xl">
                        <div class="relative px-3.5 pt-3.5">
                            <span class="absolute top-6 left-6 z-10 rounded-full bg-white/95 px-3 py-1 text-xs font-extrabold text-slate-900 shadow-md">Literasi Pagi</span>
                            <svg class="w-full rounded-2xl" viewBox="0 0 360 220" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Animasi murid SDN Kemuning membaca buku bersama">
                                <rect width="360" height="220" fill="#EFF6FF"/>
                                <circle cx="300" cy="48" r="28" fill="#DBEAFE"/>
                                <rect x="40" y="148" width="280" height="18" rx="6" fill="#D97706"/>
                                <rect x="58" y="166" width="16" height="44" rx="4" fill="#B45309"/>
                                <rect x="286" y="166" width="16" height="44" rx="4" fill="#B45309"/>

                                <g transform="translate(120 116)">
                                    <g class="student-char student-char--1">
                                        <rect x="-22" y="-12" width="44" height="44" rx="12" fill="#FFFFFF" stroke="#E2E8F0" stroke-width="2"/>
                                        <path d="M-6 -12L0 0L6 -12" fill="#DC2626"/>
                                        <circle cx="0" cy="-36" r="20" fill="#FED7AA"/>
                                        <path d="M-21 -38C-21 -52 -11 -60 0 -60C11 -60 21 -52 21 -38C12 -44 -12 -44 -21 -38Z" fill="#1E293B"/>
                                        <ellipse class="student-eye" cx="-6" cy="-36" rx="2.4" ry="3.2" fill="#0F172A"/>
                                        <ellipse class="student-eye" cx="6" cy="-36" rx="2.4" ry="3.2" fill="#0F172A"/>
                                        <path d="M-5 -27C-2 -23 2 -23 5 -27" stroke="#9A3412" stroke-width="2" stroke-linecap="round"/>
                                    </g>
                                </g>

                                <g transform="translate(240 116)">
                                    <g class="student-char student-char--2">
                                        <rect x="-22" y="-12" width="44" height="44" rx="12" fill="#FFFFFF" stroke="#E2E8F0" stroke-width="2"/>
                                        <path d="M-26 -36C-26 -54 -14 -64 0 -64C14 -64 26 -54 26 -36V-10C15 -4 -15 -4 -26 -10V-36Z" fill="#FFFFFF" stroke="#CBD5E1" stroke-width="2"/>
                                        <circle cx="0" cy="-36" r="19" fill="#FED7AA"/>
                                        <ellipse class="student-eye" cx="-6" cy="-36" rx="2.4" ry="3.2" fill="#0F172A"/>
                                        <ellipse class="student-eye" cx="6" cy="-36" rx="2.4" ry="3.2" fill="#0F172A"/>
                                        <path d="M-5 -27C-2 -23 2 -23 5 -27" stroke="#9A3412" stroke-width="2" stroke-linecap="round"/>
                                    </g>
                                </g>

                                <g transform="translate(148 122)">
                                    <ellipse class="anim-book-glow" cx="32" cy="-6" rx="38" ry="18" fill="#FDE047" opacity="0.45"/>
                                    <path d="M2 8C12 2 22 4 32 10C42 4 52 2 62 8V28C52 24 42 25 32 30C22 25 12 24 2 28V8Z" fill="#FFFFFF" stroke="#0284C7" stroke-width="2.5"/>
                                    <line x1="32" y1="10" x2="32" y2="30" stroke="#0284C7" stroke-width="2"/>
                                </g>

                                <g transform="translate(174 52)">
                                    <g class="anim-float-slow">
                                        <path d="M8 0L10 6L16 8L10 10L8 16L6 10L0 8L6 6L8 0Z" fill="#F59E0B"/>
                                    </g>
                                </g>
                            </svg>
                        </div>
                        <div class="flex flex-1 flex-col gap-2 p-6">
                            <h3 class="font-[family-name:var(--font-display)] text-xl font-bold text-slate-900">Belajar Aktif &amp; Literasi</h3>
                            <p class="text-sm leading-relaxed text-slate-700">
                                Pembiasaan membaca 15 menit sebelum pelajaran dimulai, diskusi kelompok, dan pojok baca nyaman di setiap kelas.
                            </p>
                            <div class="mt-auto flex items-center justify-between pt-3 text-xs font-bold text-sky-600">
                                <span>Kelas 1 &ndash; 6</span>
                                <span>Kurikulum Merdeka</span>
                            </div>
                        </div>
                    </article>

                    <!-- Card 2: Sains & Kreativitas -->
                    <article class="group reveal flex flex-col overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1.5 hover:border-slate-300 hover:shadow-xl">
                        <div class="relative px-3.5 pt-3.5">
                            <span class="absolute top-6 left-6 z-10 rounded-full bg-white/95 px-3 py-1 text-xs font-extrabold text-slate-900 shadow-md">Sains &amp; Karya</span>
                            <svg class="w-full rounded-2xl" viewBox="0 0 360 220" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Animasi murid bereksperimen sains dengan tabung reaksi">
                                <rect width="360" height="220" fill="#FFFBEB"/>
                                <circle cx="72" cy="52" r="24" fill="#FEF3C7"/>
                                <rect x="44" y="152" width="272" height="16" rx="6" fill="#0284C7"/>

                                <g transform="translate(142 118)">
                                    <g class="student-char student-char--3">
                                        <rect x="-24" y="-14" width="48" height="48" rx="13" fill="#FFFFFF" stroke="#E2E8F0" stroke-width="2"/>
                                        <path d="M-3 -14H3L4 8L0 14L-4 8L-3 -14Z" fill="#DC2626"/>
                                        <circle cx="0" cy="-38" r="21" fill="#FED7AA"/>
                                        <path d="M-22 -42C-22 -56 -10 -63 2 -63C14 -63 23 -54 22 -40C14 -46 -12 -46 -22 -42Z" fill="#1E293B"/>
                                        <circle cx="-7" cy="-38" r="6" stroke="#0F172A" stroke-width="2" fill="#FFFFFF" fill-opacity="0.3"/>
                                        <circle cx="7" cy="-38" r="6" stroke="#0F172A" stroke-width="2" fill="#FFFFFF" fill-opacity="0.3"/>
                                        <line x1="-1" y1="-38" x2="1" y2="-38" stroke="#0F172A" stroke-width="2"/>
                                        <ellipse class="student-eye" cx="-7" cy="-38" rx="2" ry="2.8" fill="#0F172A"/>
                                        <ellipse class="student-eye" cx="7" cy="-38" rx="2" ry="2.8" fill="#0F172A"/>
                                        <path d="M-5 -27C-2 -23 2 -23 5 -27" stroke="#9A3412" stroke-width="2" stroke-linecap="round"/>
                                    </g>
                                </g>

                                <g transform="translate(226 106)">
                                    <path d="M12 0H28V16L40 42C41 44 39 46 37 46H3C1 46 -1 44 0 42L12 16V0Z" fill="#E0F2FE" stroke="#0284C7" stroke-width="2.5"/>
                                    <path d="M6 30H34L38 42C39 43 38 44 36 44H4C2 44 1 43 2 42L6 30Z" fill="#10B981"/>
                                    <circle class="anim-bubble-1" cx="17" cy="24" r="4" fill="#38BDF8"/>
                                    <circle class="anim-bubble-2" cx="25" cy="18" r="3" fill="#F59E0B"/>
                                </g>

                                <g transform="translate(274 52)">
                                    <g class="anim-float-delay">
                                        <circle cx="18" cy="18" r="18" fill="#FFFFFF" stroke="#FDE68A" stroke-width="2"/>
                                        <circle cx="12" cy="12" r="3.5" fill="#DC2626"/>
                                        <circle cx="24" cy="12" r="3.5" fill="#0284C7"/>
                                        <circle cx="24" cy="24" r="3.5" fill="#10B981"/>
                                    </g>
                                </g>
                            </svg>
                        </div>
                        <div class="flex flex-1 flex-col gap-2 p-6">
                            <h3 class="font-[family-name:var(--font-display)] text-xl font-bold text-slate-900">Sains, Seni &amp; Kreativitas</h3>
                            <p class="text-sm leading-relaxed text-slate-700">
                                Pembelajaran berbasis proyek (P5) yang mengajak siswa bereksperimen, melukis, dan membuat prakarya ramah lingkungan.
                            </p>
                            <div class="mt-auto flex items-center justify-between pt-3 text-xs font-bold text-sky-600">
                                <span>Proyek P5</span>
                                <span>Eksplorasi Bakat</span>
                            </div>
                        </div>
                    </article>

                    <!-- Card 3: Pramuka & Cinta Lingkungan -->
                    <article class="group reveal flex flex-col overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1.5 hover:border-slate-300 hover:shadow-xl">
                        <div class="relative px-3.5 pt-3.5" data-card-slider>
                            <span class="absolute top-6 left-6 z-10 rounded-full bg-white/95 px-3 py-1 text-xs font-extrabold text-slate-900 shadow-md">Pramuka &amp; Adiwiyata</span>
                            <div class="relative overflow-hidden rounded-2xl">
                                <div class="no-scrollbar flex snap-x snap-mandatory overflow-x-auto scroll-smooth" data-card-track>
                                    <!-- Slide Foto 1 -->
                                    <img src="/images/Ekstrakurikuler/pramuka-1.jpeg" alt="Kegiatan Pramuka murid SDN Kemuning" class="aspect-[360/220] w-full shrink-0 snap-start object-cover transition duration-500 group-hover:scale-105">

                                    <!-- Slide Foto 2 (ganti atau tambah <img> lain di sini, misal /images/pramuka-2.jpg) -->
                                    <img src="/images/Ekstrakurikuler/pramuka-2.jpeg" alt="Kegiatan Pramuka murid SDN Kemuning" class="aspect-[360/220] w-full shrink-0 snap-start object-cover transition duration-500 group-hover:scale-105">
                                </div>

                                <!-- Kontrol Mini Slider Gambar -->
                                <button type="button" data-card-prev class="absolute top-1/2 left-2 z-10 grid h-7 w-7 -translate-y-1/2 cursor-pointer place-items-center rounded-full bg-slate-900/60 text-white backdrop-blur-xs transition hover:bg-slate-900/85" aria-label="Foto sebelumnya">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
                                </button>
                                <button type="button" data-card-next class="absolute top-1/2 right-2 z-10 grid h-7 w-7 -translate-y-1/2 cursor-pointer place-items-center rounded-full bg-slate-900/60 text-white backdrop-blur-xs transition hover:bg-slate-900/85" aria-label="Foto berikutnya">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
                                </button>
                                <div data-card-dots class="absolute bottom-2.5 left-1/2 z-10 flex -translate-x-1/2 items-center gap-1.5 rounded-full bg-slate-900/45 px-2.5 py-1 backdrop-blur-xs" aria-label="Indikator foto"></div>
                            </div>
                        </div>
                        <div class="flex flex-1 flex-col gap-2 p-6">
                            <h3 class="font-[family-name:var(--font-display)] text-xl font-bold text-slate-900">Pramuka &amp; Peduli Lingkungan</h3>
                            <p class="text-sm leading-relaxed text-slate-700">
                                Kegiatan Siaga &amp; Penggalang, olahraga ceria, serta kebun sekolah hijau yang melatih kerja sama dan kemandirian.
                            </p>
                            <div class="mt-auto flex items-center justify-between pt-3 text-xs font-bold text-sky-600">
                                <span>Ekstrakurikuler Wajib</span>
                                <span>Karakter &amp; Kepemimpinan</span>
                            </div>
                        </div>
                    </article>


                    <!-- Card 4: Ekstrakurikuler Kids Coding Lab -->
                    <article class="group reveal flex flex-col overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1.5 hover:border-slate-300 hover:shadow-xl">
                        <div class="relative px-3.5 pt-3.5" data-card-slider>
                            <span class="pointer-events-none absolute top-6 left-6 z-10 rounded-full bg-white/95 px-3 py-1 text-xs font-extrabold text-slate-900 shadow-md">Kids Coding Lab</span>

                            <div class="relative overflow-hidden rounded-2xl">
                                <div class="no-scrollbar flex snap-x snap-mandatory overflow-x-auto scroll-smooth" data-card-track>
                                    <!-- Slide Foto 1 -->
                                    <img src="/images/Ekstrakurikuler/kids-coding.jpg" alt="Kegiatan Kids Coding Lab murid SDN Kemuning" class="aspect-[360/220] w-full shrink-0 snap-start object-cover transition duration-500 group-hover:scale-105">
                                    <!-- Slide Foto 2 (ganti atau tambah <img> lain di sini, misal /images/kids-coding-2.jpg) -->
                                    <img src="/images/Ekstrakurikuler/kids-coding-2.jpg" alt="Kegiatan Kids Coding Lab murid SDN Kemuning" class="aspect-[360/220] w-full shrink-0 snap-start object-cover transition duration-500 group-hover:scale-105">
                                    <img src="/images/Ekstrakurikuler/kids-coding-3.jpg" alt="Kegiatan Kids Coding Lab murid SDN Kemuning" class="aspect-[360/220] w-full shrink-0 snap-start object-cover transition duration-500 group-hover:scale-105">

                                    
                                </div>

                                <!-- Kontrol Mini Slider Gambar -->
                                <button type="button" data-card-prev class="absolute top-1/2 left-2 z-10 grid h-7 w-7 -translate-y-1/2 cursor-pointer place-items-center rounded-full bg-slate-900/60 text-white backdrop-blur-xs transition hover:bg-slate-900/85" aria-label="Foto sebelumnya">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
                                </button>
                                <button type="button" data-card-next class="absolute top-1/2 right-2 z-10 grid h-7 w-7 -translate-y-1/2 cursor-pointer place-items-center rounded-full bg-slate-900/60 text-white backdrop-blur-xs transition hover:bg-slate-900/85" aria-label="Foto berikutnya">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
                                </button>
                                <div data-card-dots class="absolute bottom-2.5 left-1/2 z-10 flex -translate-x-1/2 items-center gap-1.5 rounded-full bg-slate-900/45 px-2.5 py-1 backdrop-blur-xs" aria-label="Indikator foto"></div>
                            </div>
                        </div>
                        <div class="flex flex-1 flex-col gap-2 p-6">
                            <h3 class="font-[family-name:var(--font-display)] text-xl font-bold text-slate-900">Kids Coding Lab</h3>
                            <p class="text-sm leading-relaxed text-slate-700">
                                Pengenalan logika berpikir komputasional, gim edukasi, dan pemrograman visual seru yang melatih kreativitas anak sejak SD.
                            </p>
                            <div class="mt-auto flex items-center justify-between pt-3 text-xs font-bold text-sky-600">
                                <span>Ekstrakurikuler Pilihan</span>
                                <span>Logika &amp; Teknologi</span>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- Program Unggulan -->
        <section id="program" class="py-16 lg:py-20">
            <div class="mx-auto w-[min(1180px,92%)]">
                <div class="reveal mb-10 flex flex-col items-center text-center">
                    <span class="mb-2.5 inline-block rounded-full bg-sky-100 px-3.5 py-1 text-xs font-extrabold tracking-wider text-sky-700 uppercase">Keunggulan Sekolah</span>
                    <h2 class="font-[family-name:var(--font-display)] text-3xl font-bold text-slate-900 sm:text-4xl">Program Unggulan SDN Kemuning</h2>
                    <p class="mt-2.5 max-w-[60ch] text-slate-500">
                        Dirancang untuk menumbuhkan kecerdasan akademik, akhlak mulia, dan kegembiraan siswa selama bersekolah.
                    </p>
                </div>

                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="reveal rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <div class="mb-4 grid h-13 w-13 place-items-center rounded-2xl bg-red-100 text-2xl text-red-600">&#128218;</div>
                        <h3 class="mb-2 font-[family-name:var(--font-display)] text-lg font-bold text-slate-900">Literasi &amp; Numerasi</h3>
                        <p class="text-sm leading-relaxed text-slate-700">Pendampingan intensif membaca, menulis, dan logika matematika dengan media ajar interaktif.</p>
                    </div>
                    <div class="reveal rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <div class="mb-4 grid h-13 w-13 place-items-center rounded-2xl bg-sky-100 text-2xl text-sky-600">&#127912;</div>
                        <h3 class="mb-2 font-[family-name:var(--font-display)] text-lg font-bold text-slate-900">Ekstrakurikuler Beragam</h3>
                        <p class="text-sm leading-relaxed text-slate-700">Pramuka, Tari Tradisional, Drumband, Futsal, Seni Lukis, hingga Klub Sains &amp; Bahasa Inggris.</p>
                    </div>
                    <div class="reveal rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <div class="mb-4 grid h-13 w-13 place-items-center rounded-2xl bg-amber-100 text-2xl text-amber-600">&#11088;</div>
                        <h3 class="mb-2 font-[family-name:var(--font-display)] text-lg font-bold text-slate-900">Karakter &amp; Budi Pekerti</h3>
                        <p class="text-sm leading-relaxed text-slate-700">Pembiasaan salam, doa bersama, disiplin positif, dan anti-perundungan di lingkungan ramah anak.</p>
                    </div>
                    <div class="reveal rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <div class="mb-4 grid h-13 w-13 place-items-center rounded-2xl bg-emerald-100 text-2xl text-emerald-600">&#127793;</div>
                        <h3 class="mb-2 font-[family-name:var(--font-display)] text-lg font-bold text-slate-900">Sekolah Bersih &amp; Hijau</h3>
                        <p class="text-sm leading-relaxed text-slate-700">Halaman asri, taman edukasi tanaman obat &amp; sayur, serta budaya pilah sampah sejak dini.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sambutan Kepala Sekolah & Visi Misi -->
        <section id="profil" class="bg-gradient-to-b from-orange-50 to-[#fffdf8] py-16 lg:py-20">
            <div class="mx-auto grid w-[min(1180px,92%)] items-center gap-9 lg:grid-cols-[1fr_1.15fr]">
                <div class="reveal rounded-3xl border-2 border-amber-200 bg-gradient-to-br from-white to-amber-100 p-8 shadow-lg">
                    <span class="mb-3 inline-block rounded-full bg-red-100 px-3.5 py-1 text-xs font-extrabold tracking-wider text-red-600 uppercase">Sambutan Kepala Sekolah</span>
                    <p class="mb-6 text-base leading-relaxed font-medium text-slate-900 sm:text-lg">
                        &ldquo;Selamat datang di website resmi SDN Kemuning. Kami berkomitmen menghadirkan sekolah yang aman,
                        menggembirakan, dan menginspirasi setiap anak untuk menemukan potensi terbaiknya dengan akhlak mulia.&rdquo;
                    </p>
                    <div class="flex items-center gap-3.5">
                        <div class="grid h-13 w-13 shrink-0 place-items-center rounded-full bg-gradient-to-br from-red-600 to-amber-500 font-[family-name:var(--font-display)] text-lg font-bold text-white" aria-hidden="true">
                        <img src="/images/Profil/kepsek-sdn-kemuning.jpg" alt="Foto Kepala Sekolah SDN Kemuning" class="h-13 w-13 rounded-full object-cover">

                        </div>
                        <div>
                            <strong class="block text-slate-900">Sri Suhesti,S.Pd</strong>
                            <span class="text-sm text-slate-500">Kepala Sekolah SDN Kemuning    </span>
                        </div>
                    </div>
                </div>

                <div class="reveal rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                    <span class="mb-3 inline-block rounded-full bg-emerald-100 px-3.5 py-1 text-xs font-extrabold tracking-wider text-emerald-700 uppercase">Visi &amp; Misi Sekolah</span>
                    <h2 class="font-[family-name:var(--font-display)] text-2xl leading-snug font-bold text-slate-900 sm:text-[1.65rem]">
                        Terwujudnya Murid Berakhlak Mulia, Cerdas, Terampil, dan Berwawasan Lingkungan
                    </h2>
                    <ul class="mt-5 grid gap-3 text-sm text-slate-700 sm:text-base">
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 grid h-5.5 w-5.5 shrink-0 place-items-center rounded-full bg-emerald-100 text-xs font-extrabold text-emerald-600">&#10003;</span>
                            <span>Menyelenggarakan pembelajaran aktif, kreatif, dan berpihak pada murid sesuai Kurikulum Merdeka.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 grid h-5.5 w-5.5 shrink-0 place-items-center rounded-full bg-emerald-100 text-xs font-extrabold text-emerald-600">&#10003;</span>
                            <span>Membiasakan sikap jujur, sopan santun, gotong royong, dan religius dalam kegiatan sehari-hari.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 grid h-5.5 w-5.5 shrink-0 place-items-center rounded-full bg-emerald-100 text-xs font-extrabold text-emerald-600">&#10003;</span>
                            <span>Mengembangkan minat dan bakat murid melalui ekstrakurikuler akademik, seni, dan olahraga.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 grid h-5.5 w-5.5 shrink-0 place-items-center rounded-full bg-emerald-100 text-xs font-extrabold text-emerald-600">&#10003;</span>
                            <span>Menjalin kemitraan erat antara sekolah, orang tua, dan masyarakat sekitar.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Berita & PPDB -->
        <section id="berita" class="py-16 lg:py-20">
            <div class="mx-auto grid w-[min(1180px,92%)] gap-7 lg:grid-cols-[1.25fr_0.95fr]">
                <div class="reveal">
                    <div class="mb-6">
                        <span class="mb-2.5 inline-block rounded-full bg-sky-100 px-3.5 py-1 text-xs font-extrabold tracking-wider text-sky-700 uppercase">Kabar &amp; Agenda</span>
                        <h2 class="font-[family-name:var(--font-display)] text-3xl font-bold text-slate-900">Berita Terbaru SDN Kemuning</h2>
                    </div>

                    <div class="grid gap-4">
                        <article class="flex items-start gap-4 rounded-2xl border border-slate-200 bg-white p-5 transition hover:translate-x-1 hover:border-sky-600">
                            <div class="min-w-16 rounded-xl bg-red-100 px-2 py-2 text-center font-[family-name:var(--font-display)] text-red-700">
                                <strong class="block text-xl leading-none">18</strong>
                                <span class="text-xs font-bold uppercase">Mei</span>
                            </div>
                            <div>
                                <h3 class="mb-1 font-[family-name:var(--font-display)] text-lg font-bold text-slate-900">Gelar Karya P5 &amp; Pentas Seni Murid</h3>
                                <p class="text-sm text-slate-700">Murid kelas 1 hingga kelas 6 menampilkan karya daur ulang kreatif, tari daerah, dan bazar literasi.</p>
                            </div>
                        </article>
                        <article class="flex items-start gap-4 rounded-2xl border border-slate-200 bg-white p-5 transition hover:translate-x-1 hover:border-sky-600">
                            <div class="min-w-16 rounded-xl bg-red-100 px-2 py-2 text-center font-[family-name:var(--font-display)] text-red-700">
                                <strong class="block text-xl leading-none">02</strong>
                                <span class="text-xs font-bold uppercase">Jun</span>
                            </div>
                            <div>
                                <h3 class="mb-1 font-[family-name:var(--font-display)] text-lg font-bold text-slate-900">Pembukaan PPDB SDN Kemuning Jalur Zonasi</h3>
                                <p class="text-sm text-slate-700">Orang tua calon peserta didik dapat menyiapkan akta kelahiran, KK, dan berkas pendaftaran di sekretariat sekolah.</p>
                            </div>
                        </article>
                        <article class="flex items-start gap-4 rounded-2xl border border-slate-200 bg-white p-5 transition hover:translate-x-1 hover:border-sky-600">
                            <div class="min-w-16 rounded-xl bg-red-100 px-2 py-2 text-center font-[family-name:var(--font-display)] text-red-700">
                                <strong class="block text-xl leading-none">14</strong>
                                <span class="text-xs font-bold uppercase">Jul</span>
                            </div>
                            <div>
                                <h3 class="mb-1 font-[family-name:var(--font-display)] text-lg font-bold text-slate-900">Masa Pengenalan Lingkungan Sekolah (MPLS) Ceria</h3>
                                <p class="text-sm text-slate-700">Penyambutan murid baru kelas 1 dengan permainan edukatif, tur kelas, dan perkenalan wali kelas.</p>
                            </div>
                        </article>
                    </div>
                </div>

                <aside id="ppdb" class="reveal relative flex flex-col justify-between gap-5 overflow-hidden rounded-3xl bg-gradient-to-br from-slate-900 via-blue-900 to-sky-600 p-8 text-white shadow-xl">
                    <div class="pointer-events-none absolute -top-12 -right-12 h-52 w-52 rounded-full bg-amber-400/25 blur-2xl" aria-hidden="true"></div>
                    <div class="relative">
                        <span class="mb-3 inline-flex rounded-full bg-white/20 px-3 py-1 text-xs font-bold tracking-wide">PPDB SDN KEMUNING</span>
                        <h3 class="font-[family-name:var(--font-display)] text-2xl leading-snug font-bold">
                            Ayo Bergabung Menjadi Keluarga Besar SDN Kemuning!
                        </h3>
                        <p class="mt-2.5 text-sm text-white/85">
                            Pendaftaran mudah dan transparan untuk calon murid baru usia 6&ndash;7 tahun.
                        </p>
                    </div>
                    <ul class="relative grid gap-2.5 text-sm">
                        <li class="flex items-center gap-2"><span>&#9989;</span> Bebas biaya pendaftaran (Sekolah Negeri)</li>
                        <li class="flex items-center gap-2"><span>&#9989;</span> Lingkungan kelas nyaman &amp; aman</li>
                        <li class="flex items-center gap-2"><span>&#9989;</span> Pendampingan guru berpengalaman</li>
                    </ul>
                    <button type="button" class="relative cursor-pointer self-start rounded-full bg-white px-6 py-3 text-sm font-bold text-slate-900 shadow-md transition hover:-translate-y-0.5 hover:text-sky-700 active:scale-95" data-open-ppdb>
                        Formulir Prapendaftaran
                    </button>
                </aside>
            </div>
        </section>
    </main>

    <!-- Footer & Kontak -->
    <footer id="kontak" class="bg-slate-900 pt-14 pb-7 text-slate-300">
        <div class="mx-auto w-[min(1180px,92%)]">
            <div class="grid gap-8 border-b border-slate-400/20 pb-9 md:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr]">
                <div>
                    <div class="mb-3.5 flex items-center gap-3">
                        <img src="/images/logo-sdn-kemuning-navbar.png" alt="Logo SDN Kemuning" class="h-12 w-12 shrink-0 object-contain">
                        <div class="flex flex-col leading-tight">
                            <span class="font-[family-name:var(--font-display)] text-xl font-bold text-white">SDN Kemuning</span>
                            <span class="text-xs font-semibold text-slate-400">Sekolah Dasar Negeri</span>
                        </div>
                    </div>
                    <p class="max-w-[40ch] text-sm leading-relaxed">
                        Mewujudkan generasi penerus bangsa yang gemar belajar, santun dalam bersikap, dan siap menyongsong masa depan.
                    </p>
                </div>

                <div>
                    <h4 class="mb-3.5 font-[family-name:var(--font-display)] text-lg font-bold text-white">Tautan Cepat</h4>
                    <ul class="grid gap-2 text-sm">
                        <li><a href="#beranda" class="transition hover:text-white">Beranda</a></li>
                        <li><a href="#galeri" class="transition hover:text-white">Aktivitas Murid</a></li>
                        <li><a href="#program" class="transition hover:text-white">Program Unggulan</a></li>
                        <li><a href="#profil" class="transition hover:text-white">Visi &amp; Misi</a></li>
                        <li><a href="#berita" class="transition hover:text-white">Berita Sekolah</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="mb-3.5 font-[family-name:var(--font-display)] text-lg font-bold text-white">Kontak Sekolah</h4>
                    <ul class="grid gap-2 text-sm">
                        <li>Jl. Kemuning Raya No. 12, Kemuning</li>
                        <li>Senin &ndash; Jumat: 07.00 &ndash; 14.00 WIB</li>
                        <li>Email: info@sdnkemuning.sch.id</li>
                        <li>Telp: (021) 555-0192</li>
                    </ul>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-4 pt-5 text-xs text-slate-400 sm:text-sm">
                <span>&copy; {{ date('Y') }} SDN Kemuning. Hak Cipta Dilindungi.</span>
                <span>Dibangun dengan semangat belajar anak Indonesia</span>
            </div>
        </div>
    </footer>

    <!-- Interactive PPDB Modal -->
    <div id="ppdbModal" class="fixed inset-0 z-100 hidden items-center justify-center bg-slate-900/60 p-4 backdrop-blur-xs" aria-hidden="true" role="dialog" aria-labelledby="ppdbModalTitle">
        <div class="w-full max-w-md rounded-3xl bg-white p-7 shadow-2xl">
            <div class="mb-4 flex items-center justify-between">
                <h3 id="ppdbModalTitle" class="font-[family-name:var(--font-display)] text-xl font-bold text-slate-900">Prapendaftaran PPDB SDN Kemuning</h3>
                <button type="button" id="closePpdbModal" class="grid h-8.5 w-8.5 cursor-pointer place-items-center rounded-full bg-slate-100 text-lg font-bold text-slate-700 hover:bg-slate-200" aria-label="Tutup jendela">&times;</button>
            </div>
            <form id="ppdbForm" class="grid gap-3.5">
                <div>
                    <label for="childName" class="mb-1 block text-xs font-bold text-slate-700">Nama Calon Murid</label>
                    <input type="text" id="childName" placeholder="Contoh: Siti Aisyah" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-sky-600 focus:outline-none">
                </div>
                <div>
                    <label for="parentName" class="mb-1 block text-xs font-bold text-slate-700">Nama Orang Tua / Wali</label>
                    <input type="text" id="parentName" placeholder="Contoh: Bapak Budi Santoso" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-sky-600 focus:outline-none">
                </div>
                <div>
                    <label for="parentPhone" class="mb-1 block text-xs font-bold text-slate-700">Nomor WhatsApp Aktif</label>
                    <input type="tel" id="parentPhone" placeholder="0812-xxxx-xxxx" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-sky-600 focus:outline-none">
                </div>
                <div>
                    <label for="ppdbPath" class="mb-1 block text-xs font-bold text-slate-700">Jalur Pendaftaran</label>
                    <select id="ppdbPath" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-sky-600 focus:outline-none">
                        <option value="zonasi">Jalur Zonasi</option>
                        <option value="afirmasi">Jalur Afirmasi</option>
                        <option value="pindah">Perpindahan Tugas Orang Tua</option>
                    </select>
                </div>
                <button type="submit" class="mt-1 w-full cursor-pointer rounded-full bg-gradient-to-br from-red-600 to-rose-600 py-3 text-sm font-bold text-white shadow-lg shadow-red-600/25 transition hover:-translate-y-0.5 active:scale-95">
                    Kirim Prapendaftaran
                </button>
            </form>
            <div id="ppdbFeedback" class="mt-3 hidden rounded-xl bg-emerald-100 px-4 py-3 text-sm font-semibold text-emerald-800" role="status"></div>
        </div>
    </div>
</body>
</html>
