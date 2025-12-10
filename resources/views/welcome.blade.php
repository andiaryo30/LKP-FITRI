<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>LKP Fitri</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-br from-pink-50 via-amber-50 to-sky-100 font-sans antialiased">
    
    <!-- Navbar -->
    <nav class="bg-white/80 backdrop-blur shadow-md border-b border-white/60">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <a class="flex items-center gap-3 text-xl font-semibold text-gray-800" href="/">
                <img src="{{ asset('logo-lkp-fitri.jpeg') }}" alt="Logo LKP Fitri" class="w-10 h-10 rounded-full shadow-sm">
                <span>LKP FITRI</span>
            </a>

            <div class="flex items-center gap-4">
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="text-red-600 hover:text-red-800 font-semibold">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-black">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Pendaftaran
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main class="max-w-7xl mx-auto mt-10 px-4 space-y-20">
        <!-- Hero -->
        <section class="relative overflow-hidden bg-gradient-to-br from-white/90 via-white/80 to-pink-50 rounded-3xl shadow-xl p-10 grid gap-12 lg:grid-cols-2 items-center ring-1 ring-white/60">
            <div class="absolute -left-16 -top-16 h-56 w-56 bg-pink-200/50 blur-3xl"></div>
            <div class="absolute -right-12 -bottom-10 h-64 w-64 bg-amber-200/60 blur-3xl"></div>
            <div class="absolute inset-0 bg-gradient-to-br from-transparent via-white/30 to-sky-100/20"></div>
            
            <div class="relative space-y-6">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('logo-lkp-fitri.jpeg') }}" alt="Logo LKP Fitri" class="w-12 h-12 rounded-full shadow">
                    <p class="text-sm uppercase tracking-[0.2em] text-blue-600 font-semibold">LKP Fitri</p>
                </div>
                <h1 class="text-4xl md:text-5xl font-bold text-gray-900 leading-tight">
                    Lembaga Kursus & Pelatihan Make Up Artist di Cianjur.
                </h1>
                <p class="text-lg text-gray-700 leading-relaxed">
                    LKP Fitri membantu calon makeup artist membangun karier profesional melalui pelatihan intensif,
                    praktik langsung, dan bimbingan pengajar berpengalaman. Berlokasi di Kecamatan Warungkondang,
                    Desa Cikaroya, Kp Sorompod 06/01, Cianjur 43261.
                </p>

                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div class="p-4 rounded-xl bg-blue-50/80 text-blue-900 border border-blue-100/70">
                        <p class="font-semibold">Fokus Praktik</p>
                        <p class="text-blue-800">Rias pengantin, editorial, dan beauty sehari-hari.</p>
                    </div>
                    <div class="p-4 rounded-xl bg-amber-50/80 text-gray-900 border border-amber-100/70">
                        <p class="font-semibold">Karier Nyata</p>
                        <p class="text-gray-700">Dibantu penyaluran job & kolaborasi komunitas.</p>
                    </div>
                </div>
            </div>

            <div class="relative">
                <div class="absolute inset-0 rounded-3xl bg-gradient-to-br from-blue-100 via-white to-blue-50"></div>
                <div class="relative rounded-3xl overflow-hidden shadow-lg border border-blue-100">
                    <img src="https://images.unsplash.com/photo-1504198453319-5ce911bafcde?auto=format&fit=crop&w=900&q=80" alt="Pelatihan makeup artist" class="w-full h-full object-cover">
                </div>
                <div class="absolute -bottom-6 -left-6 bg-white shadow-lg rounded-2xl px-5 py-4 border border-gray-100">
                    <p class="text-xs font-semibold text-gray-500">Alamat</p>
                    <p class="text-sm font-semibold text-gray-900">Kp Sorompod 06/01</p>
                    <p class="text-sm text-gray-700">Desa Cikaroya, Kec. Warungkondang, Cianjur 43261</p>
                </div>
            </div>
        </section>

        <!-- Program Unggulan -->
        <section class="space-y-6">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold text-blue-600 uppercase tracking-wide">Program</p>
                    <h2 class="text-3xl font-bold text-gray-900">Kurikulum Make Up Artist</h2>
                    <p class="text-gray-700 mt-2">Disusun untuk pemula hingga calon MUA profesional.</p>
                </div>
                <a href="{{ route('register') }}" class="hidden sm:inline-flex px-4 py-2 rounded-lg bg-gray-900 text-white font-semibold hover:bg-black transition">
                    Mulai Daftar
                </a>
            </div>

            <div class="grid gap-6 md:grid-cols-3">
                <div class="p-6 rounded-2xl border border-gray-200/80 bg-white/85 shadow-sm backdrop-blur">
                    <p class="text-xs font-semibold text-blue-600 uppercase tracking-wide">Dasar</p>
                    <h3 class="text-xl font-semibold text-gray-900 mt-2">Basic Beauty</h3>
                    <p class="text-gray-700 mt-3">Teknik dasar wajah, skin prep, foundation flawless, dan koreksi warna.</p>
                    <ul class="mt-4 space-y-2 text-sm text-gray-700">
                        <li>- Penguasaan tools & hygiene</li>
                        <li>- Eyebrow & eye look natural</li>
                        <li>- Latihan personal makeup</li>
                    </ul>
                </div>

                <div class="p-6 rounded-2xl border border-blue-200/80 bg-blue-50/85 shadow-sm backdrop-blur">
                    <p class="text-xs font-semibold text-blue-700 uppercase tracking-wide">Profesional</p>
                    <h3 class="text-xl font-semibold text-gray-900 mt-2">Bridal & Editorial</h3>
                    <p class="text-gray-700 mt-3">Rias pengantin adat & internasional, glam look, dan penguasaan lighting.</p>
                    <ul class="mt-4 space-y-2 text-sm text-gray-700">
                        <li>- Layering complexion & long wear</li>
                        <li>- Hair do dasar pengantin</li>
                        <li>- Simulasi job & portfolio</li>
                    </ul>
                </div>

                <div class="p-6 rounded-2xl border border-gray-200/80 bg-white/85 shadow-sm backdrop-blur">
                    <p class="text-xs font-semibold text-blue-600 uppercase tracking-wide">Bisnis</p>
                    <h3 class="text-xl font-semibold text-gray-900 mt-2">Karier & Branding</h3>
                    <p class="text-gray-700 mt-3">Strategi personal branding, pricing, dan manajemen klien.</p>
                    <ul class="mt-4 space-y-2 text-sm text-gray-700">
                        <li>- Building portfolio & social media</li>
                        <li>- Simulasi konsultasi klien</li>
                        <li>- Manajemen tim saat event</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Keunggulan -->
        <section class="grid gap-8 lg:grid-cols-3">
            <div class="lg:col-span-1 space-y-3">
                <p class="text-sm font-semibold text-blue-600 uppercase tracking-wide">Keunggulan</p>
                <h2 class="text-3xl font-bold text-gray-900">Belajar intensif, hasil siap kerja.</h2>
                <p class="text-gray-700">Didukung studio latihan, alat lengkap, dan bimbingan langsung instruktur tersertifikasi.</p>
            </div>
            <div class="lg:col-span-2 grid gap-6 md:grid-cols-2">
                <div class="p-5 rounded-2xl border border-gray-200/80 bg-white/85 shadow-sm backdrop-blur">
                    <h3 class="font-semibold text-gray-900">Mentor Praktisi</h3>
                    <p class="text-gray-700 mt-2">Instruktur aktif di industri MUA dengan portfolio pengantin & editorial.</p>
                </div>
                <div class="p-5 rounded-2xl border border-gray-200/80 bg-white/85 shadow-sm backdrop-blur">
                    <h3 class="font-semibold text-gray-900">Jadwal Fleksibel</h3>
                    <p class="text-gray-700 mt-2">Sesi pagi/sore, kelas private, serta opsi latihan tambahan.</p>
                </div>
                <div class="p-5 rounded-2xl border border-gray-200/80 bg-white/85 shadow-sm backdrop-blur">
                    <h3 class="font-semibold text-gray-900">Peralatan Lengkap</h3>
                    <p class="text-gray-700 mt-2">Studio practice, ring light, brushes set, dan produk terkurasi.</p>
                </div>
                <div class="p-5 rounded-2xl border border-gray-200/80 bg-white/85 shadow-sm backdrop-blur">
                    <h3 class="font-semibold text-gray-900">Dukungan Karier</h3>
                    <p class="text-gray-700 mt-2">Review portfolio, simulasi job, dan jaringan komunitas MUA.</p>
                </div>
            </div>
        </section>

        <!-- Alur & Kontak -->
        <section class="grid gap-8 lg:grid-cols-2">
            <div class="p-6 rounded-2xl border border-gray-200/80 bg-white/85 shadow-sm space-y-6 backdrop-blur">
                <div>
                    <p class="text-sm font-semibold text-blue-600 uppercase tracking-wide">Alur Pendaftaran</p>
                    <h2 class="text-3xl font-bold text-gray-900">Langkah cepat jadi peserta.</h2>
                </div>
                <ol class="space-y-4 text-gray-800">
                    <li class="flex gap-3">
                        <span class="h-10 w-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-semibold">1</span>
                        <div>
                            <p class="font-semibold text-gray-900">Register akun</p>
                            <p class="text-gray-700">Klik tombol Daftar, lengkapi data diri, pilih role Student.</p>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <span class="h-10 w-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-semibold">2</span>
                        <div>
                            <p class="font-semibold text-gray-900">Pilih jadwal</p>
                            <p class="text-gray-700">Tentukan kelas dasar atau bridal sesuai kebutuhan.</p>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <span class="h-10 w-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-semibold">3</span>
                        <div>
                            <p class="font-semibold text-gray-900">Mulai latihan</p>
                            <p class="text-gray-700">Ikuti sesi praktik, kumpulkan portfolio, siap ambil job.</p>
                        </div>
                    </li>
                </ol>
            </div>

            <div class="p-6 rounded-2xl border border-blue-200/80 bg-blue-50/85 shadow-sm space-y-6 backdrop-blur">
                <div>
                    <p class="text-sm font-semibold text-blue-700 uppercase tracking-wide">Hubungi & Lokasi</p>
                    <h2 class="text-3xl font-bold text-gray-900">Siap mengunjungi studio?</h2>
                </div>
                <div class="space-y-3 text-gray-800">
                    <p class="font-semibold text-gray-900">LKP Fitri</p>
                    <p>Jln. Kp Sorompod 06/01, Desa Cikaroya,<br>Kec. Warungkondang, Cianjur 43261</p>
                    <p>Jam operasional: Senin - Sabtu, 09.00 - 17.00</p>
                    <p>Kontak: 0813-1371-1290</p>
                </div>
                <div class="rounded-xl overflow-hidden border border-blue-100 bg-white">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d284.6641237058229!2d107.0989385564131!3d-6.871373977105546!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6851e47944f883%3A0xe4e945838b0af257!2sLKP%20Fitri!5e0!3m2!1sid!2sid!4v1765178375089!5m2!1sid!2sid"
                        width="100%" height="220" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="mt-20 py-6 text-center text-gray-500">
        &copy; {{ date('Y') }} LKP Fitri. All rights reserved.
    </footer>

</body>
</html>
