@extends('layouts.app')

@section('title', 'about us')

@section('content')

<main class="bg-white text-gray-800">

    {{-- HERO --}}
    <section class="bg-gradient-to-br from-orange-50 via-white to-amber-50">
        <div class="max-w-7xl mx-auto px-6 py-20 lg:py-28 text-center">

            <span class="inline-block bg-orange-100 text-orange-600 px-4 py-2 rounded-full text-sm font-semibold mb-6">
                ABOUT US
            </span>

            <h1 class="text-4xl md:text-5xl font-bold leading-tight text-gray-900 max-w-3xl mx-auto">
                Mitra Anda untuk Menemukan
                <span class="text-orange-500">Campaign yang Tepat.</span>
            </h1>

            <p class="mt-6 text-gray-600 text-lg leading-relaxed max-w-2xl mx-auto">
                ADTRACKER membantu pemilik produk menemukan penawaran iklan
                dari berbagai platform dengan biaya dan durasi yang jelas sejak awal.
            </p>

        </div>
    </section>


    {{-- WHO WE ARE --}}
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-6">

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

                <div class="relative">
                    <div class="bg-orange-200/40 absolute -inset-4 rounded-3xl blur-2xl"></div>

                    <img src="{{ asset('images/poster_adtracker.png') }}"
                         alt="Tentang ADTRACKER"
                         class="relative w-full h-80 lg:h-full object-cover rounded-2xl shadow-xl">
                </div>

                <div>
                    <span class="text-orange-500 font-semibold text-sm uppercase tracking-widest">
                        Who We Are
                    </span>

                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-3">
                        Track Every Campaign
                    </h2>

                    <p class="mt-6 text-gray-600 leading-relaxed">
                        Memilih iklan sering terasa membingungkan: platform banyak,
                        harga berbeda-beda, dan durasi tayang tidak selalu jelas.
                        ADTRACKER mengumpulkan semua penawaran itu dalam satu tempat.
                    </p>

                    <p class="mt-4 text-gray-600 leading-relaxed">
                        Setiap campaign ditampilkan lengkap dengan kode, platform,
                        durasi, dan biaya. Jika ada yang ingin ditanyakan,
                        Anda bisa langsung menghubungi admin lewat WhatsApp.
                    </p>

                    <a href="{{ url('/') }}#campaign"
                       class="inline-block mt-8 bg-orange-500 hover:bg-orange-600 text-white px-7 py-3 rounded-lg font-semibold shadow-md transition">
                        Lihat Campaign
                    </a>
                </div>

            </div>

        </div>
    </section>


    {{-- VISION & MISSION --}}
    <section class="bg-gray-50 py-20">
        <div class="max-w-7xl mx-auto px-6">

            <div class="text-center mb-14">

                <span class="text-orange-500 font-semibold text-sm uppercase tracking-widest">
                    Vision & Mission
                </span>

                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-3">
                    Arah yang Kami Tuju
                </h2>

            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                {{-- VISION --}}
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="font-bold text-xl text-gray-900">
                        Visi
                    </h3>

                    <p class="text-gray-600 mt-4 leading-relaxed">
                        Menjadi tempat pertama yang dituju pemilik produk
                        untuk menemukan penawaran iklan yang transparan dan mudah dipahami.
                    </p>
                </div>

                {{-- MISSION --}}
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="font-bold text-xl text-gray-900">
                        Misi
                    </h3>

                    <ul class="mt-4 space-y-3 text-gray-600 leading-relaxed">
                        <li class="flex gap-3">
                            <span class="text-orange-500 font-bold">•</span>
                            Menampilkan biaya dan durasi campaign secara jelas.
                        </li>
                        <li class="flex gap-3">
                            <span class="text-orange-500 font-bold">•</span>
                            Menyediakan pilihan campaign dari berbagai platform.
                        </li>
                        <li class="flex gap-3">
                            <span class="text-orange-500 font-bold">•</span>
                            Mendampingi pemesanan lewat komunikasi langsung dengan admin.
                        </li>
                    </ul>
                </div>

            </div>

        </div>
    </section>


    {{-- WHY CHOOSE US --}}
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-6">

            <div class="text-center mb-14">

                <span class="text-orange-500 font-semibold text-sm uppercase tracking-widest">
                    Why ADTRACKER
                </span>

                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-3">
                    Kenapa Memilih Kami
                </h2>

            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl transition duration-300 text-center">
                    <div class="w-16 h-16 mx-auto bg-orange-100 text-orange-600 rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>

                    <h3 class="font-bold text-xl mt-5">
                        Biaya Transparan
                    </h3>

                    <p class="text-gray-500 mt-3 leading-relaxed">
                        Biaya setiap campaign ditampilkan jelas, tanpa perlu menebak-nebak.
                    </p>
                </div>


                <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl transition duration-300 text-center">
                    <div class="w-16 h-16 mx-auto bg-orange-100 text-orange-600 rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                        </svg>
                    </div>

                    <h3 class="font-bold text-xl mt-5">
                        Banyak Platform
                    </h3>

                    <p class="text-gray-500 mt-3 leading-relaxed">
                        Bandingkan penawaran dari berbagai platform dalam satu halaman.
                    </p>
                </div>


                <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl transition duration-300 text-center">
                    <div class="w-16 h-16 mx-auto bg-orange-100 text-orange-600 rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.86 9.86 0 01-4-.8L3 20l1.3-3.9A7.6 7.6 0 013 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                    </div>

                    <h3 class="font-bold text-xl mt-5">
                        Mudah Dihubungi
                    </h3>

                    <p class="text-gray-500 mt-3 leading-relaxed">
                        Tanyakan campaign langsung ke admin lewat WhatsApp.
                    </p>
                </div>

            </div>

        </div>
    </section>


    {{-- CALL TO ACTION --}}
    <section class="px-6 pb-20">

        <div class="max-w-7xl mx-auto bg-gradient-to-r from-orange-500 to-amber-400 rounded-3xl px-8 py-16 text-center shadow-lg">

            <h2 class="text-3xl md:text-4xl font-bold text-white">
                Siap Promosikan Produk Anda?
            </h2>

            <p class="text-orange-50 mt-5 max-w-2xl mx-auto">
                Pilih campaign yang sesuai, lalu konsultasikan kebutuhan promosi Anda bersama admin.
            </p>

            <div class="flex flex-wrap justify-center gap-4 mt-8">

                <a href="{{ url('/') }}#campaign"
                   class="inline-block bg-white text-orange-600 hover:bg-orange-50 px-8 py-3 rounded-lg font-bold transition shadow-md">
                    Lihat Campaign
                </a>

                <a href="{{ url('/contact') }}"
                   class="inline-block border border-white text-white hover:bg-white/10 px-8 py-3 rounded-lg font-bold transition">
                    Hubungi Kami
                </a>

            </div>

        </div>

    </section>

</main>

@endsection