
@extends('layouts.app')

@section('title','home')

@section('content')

<main class="bg-white text-gray-800">

    <section class="bg-gradient-to-br from-orange-50 via-white to-amber-50">
        <div class="max-w-7xl mx-auto px-6 py-20 lg:py-28">

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

                <div>
                    <span class="inline-block bg-orange-100 text-orange-600 px-4 py-2 rounded-full text-sm font-semibold mb-6">
                        YOUR ADVERTISING PARTNER
                    </span>

                    <h1 class="text-4xl md:text-5xl font-bold leading-tight text-gray-900">
                        Find The Best Campaign
                        <span class="text-orange-500">
                            For Your Product.
                        </span>
                    </h1>

                    <p class="mt-6 text-gray-600 text-lg leading-relaxed">
                        Temukan berbagai pilihan penawaran iklan
                        dari berbagai platform dengan biaya dan
                        durasi yang transparan.
                    </p>

                    <div class="flex flex-wrap gap-4 mt-8">

                        <a href="{{ url('/campaign') }}"
                           class="bg-orange-500 hover:bg-orange-600 text-white px-7 py-3 rounded-lg font-semibold shadow-md transition">
                            Explore Campaign
                        </a>

                        <a href="#how-it-works"
                           class="border border-orange-400 text-orange-600 px-7 py-3 rounded-lg font-semibold hover:bg-orange-50 transition">
                            How It Works
                        </a>

                    </div>
                </div>

                <div class="relative">
                    <div class="bg-orange-200/40 absolute -inset-4 rounded-3xl blur-2xl"></div>

                    <img src="{{ asset('images/adtracker_poster.png') }}"
                         alt="ADTRACKER Campaign"
                         class="relative w-full h-90 lg:h-full object-cover rounded-2xl shadow-xl">
                </div>

            </div>
        </div>
    </section>


    {{-- CAMPAIGN COLLECTION --}}
    <section id="campaign" class="py-20">

        <div class="max-w-7xl mx-auto px-6">

            <div class="text-center mb-12">

                <span class="text-orange-500 font-semibold text-sm uppercase tracking-widest">
                    Our Collection
                </span>

                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-3">
                    Available Campaigns
                </h2>

                <p class="text-gray-500 mt-4">
                    Explore our latest advertising offers.
                </p>

            </div>


            {{-- CAMPAIGN CARDS --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-18">

                @forelse ($campaigns as $campaign)

                    <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-xl transition duration-300">

                        {{-- IMAGE --}}
                        <div class="overflow-hidden">
                            <img src="{{ asset('images/'.$campaign->gambar) }}"
                                 alt="{{ $campaign->nama_produk }}"
                                 class="w-full h-56 object-cover hover:scale-105 transition duration-500">
                        </div>


                        <div class="p-6">

                            {{-- CAMPAIGN ID --}}
                            <span class="text-orange-500 text-xs font-bold tracking-wider">
                                {{ $campaign->campaign_code }}
                            </span>


                            {{-- PRODUCT NAME --}}
                            <h3 class="text-xl font-bold text-gray-900 mt-2">
                                {{ $campaign->nama_produk }}
                            </h3>


                            {{-- PLATFORM --}}
                            <div class="flex items-center gap-2 mt-4 text-gray-500 text-sm">
                                <span>Platform:</span>
                                <span class="font-semibold text-gray-700">
                                    {{ $campaign->platform }}
                                </span>
                            </div>


                            {{-- DURATION & PRICE --}}
                            <div class="grid grid-cols-2 gap-4 mt-5 py-4 border-y border-gray-100">

                                <div>
                                    <p class="text-gray-400 text-xs">
                                        Duration
                                    </p>

                                    <p class="font-semibold text-gray-800 mt-1">
                                        {{ $campaign->durasi }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-gray-400 text-xs">
                                        Campaign Fee
                                    </p>

                                    <p class="text-orange-600 font-bold text-lg mt-1">
                                        Rp{{ number_format($campaign->biaya, 0, ',', '.') }}
                                    </p>
                                </div>

                            </div>


                            {{-- CONTACT ADMIN --}}
                            @php
                                $message = "Halo Admin ADTRACKER, saya tertarik dengan campaign berikut:\n"
                                    . "ID: {$campaign->campaign_code}\n"
                                    . "Produk: {$campaign->nama_produk}\n"
                                    . "Platform: {$campaign->platform}\n"
                                    . "Durasi: {$campaign->durasi}\n"
                                    . "Biaya: Rp" . number_format($campaign->biaya, 0, ',', '.');
                            @endphp

                            <a href="https://wa.me/62XXXXXXXXXX?text={{ urlencode($message) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="flex justify-center items-center gap-2 w-full mt-5 bg-orange-500 hover:bg-orange-600 text-white py-3 rounded-lg font-semibold transition duration-300">

                                Hubungi Admin
                                <span>→</span>

                            </a>

                        </div>

                    </div>

        @empty

            <div class="col-span-full text-center py-10">
                <p class="text-gray-500">
                    Belum ada campaign tersedia.
                </p>
            </div>

            @endforelse

        </div>

            {{-- SEE MORE BUTTON --}}
            <div class="flex justify-center items-center w-full mt-14">
                <a href="{{ route('campaign.index') }}"
                class="flex justify-center items-center gap-2 w-64 py-3 rounded-lg
                        bg-orange-500 hover:bg-orange-600
                        text-white font-semibold
                        shadow-md hover:shadow-lg
                        transition-all duration-300">

                    See More

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-4 h-4"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M9 5l7 7-7 7" />
                    </svg>

                </a>
            </div>

        </div>

    </section>


    {{-- HOW IT WORKS --}}
    <section id="how-it-works" class="bg-gray-50 py-20">

        <div class="max-w-7xl mx-auto px-6">

            <div class="text-center mb-14">

                <span class="text-orange-500 font-semibold text-sm uppercase tracking-widest">
                    Simple Process
                </span>

                <h2 class="text-3xl md:text-4xl font-bold mt-3">
                    How It Works
                </h2>

                <p class="text-gray-500 mt-4">
                    Temukan campaign dan lakukan pemesanan
                    dengan proses yang sederhana.
                </p>

            </div>


            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <div class="bg-white p-8 rounded-2xl shadow-sm text-center">
                    <div class="w-16 h-16 mx-auto bg-orange-100 text-orange-600 rounded-full flex items-center justify-center text-2xl font-bold">
                        01
                    </div>

                    <h3 class="font-bold text-xl mt-5">
                        Choose Campaign
                    </h3>

                    <p class="text-gray-500 mt-3 leading-relaxed">
                        Pilih penawaran campaign yang sesuai
                        dengan kebutuhan produk kamu.
                    </p>
                </div>


                <div class="bg-white p-8 rounded-2xl shadow-sm text-center">
                    <div class="w-16 h-16 mx-auto bg-orange-100 text-orange-600 rounded-full flex items-center justify-center text-2xl font-bold">
                        02
                    </div>

                    <h3 class="font-bold text-xl mt-5">
                        Contact Admin
                    </h3>

                    <p class="text-gray-500 mt-3 leading-relaxed">
                        Hubungi admin melalui WhatsApp
                        untuk menanyakan penawaran campaign.
                    </p>
                </div>


                <div class="bg-white p-8 rounded-2xl shadow-sm text-center">
                    <div class="w-16 h-16 mx-auto bg-orange-100 text-orange-600 rounded-full flex items-center justify-center text-2xl font-bold">
                        03
                    </div>

                    <h3 class="font-bold text-xl mt-5">
                        Confirm Your Order
                    </h3>

                    <p class="text-gray-500 mt-3 leading-relaxed">
                        Diskusikan kebutuhan dan lanjutkan
                        proses pemesanan bersama admin.
                    </p>
                </div>

            </div>

        </div>

    </section>


    {{-- CALL TO ACTION --}}
    <section class="px-6 py-20">

        <div class="max-w-7xl mx-auto bg-gradient-to-r from-orange-500 to-amber-400 rounded-3xl px-8 py-16 text-center shadow-lg">

            <h2 class="text-3xl md:text-4xl font-bold text-white">
                Ready to Promote Your Product?
            </h2>

            <p class="text-orange-50 mt-5 max-w-2xl mx-auto">
                Temukan penawaran iklan yang tepat dan
                konsultasikan kebutuhan promosi kamu bersama admin.
            </p>

            <a href="#campaign"
               class="inline-block mt-8 bg-white text-orange-600 hover:bg-orange-50 px-8 py-3 rounded-lg font-bold transition shadow-md">
                Find Your Campaign
            </a>

        </div>

    </section>

</main>

@endsection
