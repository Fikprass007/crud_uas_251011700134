@extends('layouts.app')

@section('title', 'All Campaigns')

@section('content')

<section class="bg-gray-50 min-h-screen">

    {{-- HERO HEADER --}}
    <div class="bg-gradient-to-r from-gray-900 to-gray-800 py-20">
        <div class="max-w-7xl mx-auto px-6 text-center">

            <span class="text-orange-400 uppercase tracking-widest text-sm font-semibold">
                AdTracker Campaign
            </span>

            <h1 class="mt-4 text-4xl md:text-5xl font-bold text-white">
                Explore All Campaigns
            </h1>

            <p class="mt-4 text-gray-300 max-w-2xl mx-auto">
                Discover all available advertising campaigns and choose the best package
                to boost your business performance.
            </p>

            <div class="mt-6 text-sm text-gray-400">
                <a href="{{ route('home') }}" class="hover:text-orange-400">
                    Home
                </a>

                <span class="mx-2">/</span>

                <span class="text-orange-400">
                    Campaign
                </span>
            </div>

        </div>
    </div>

    {{-- CAMPAIGN GRID --}}
    <div class="max-w-7xl mx-auto px-6 py-16">

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            @forelse($campaigns as $campaign)

                <div class="bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-2xl transition duration-300 border border-gray-100">

                    {{-- IMAGE --}}
                    <div class="overflow-hidden">
                        <img
                            src="{{ asset('images/' . $campaign->gambar) }}"
                            alt="{{ $campaign->nama_produk }}"
                            class="w-full h-56 object-cover hover:scale-105 transition duration-500"
                        >
                    </div>

                    {{-- CONTENT --}}
                    <div class="p-6">

                        {{-- CODE --}}
                        <span class="inline-block bg-orange-100 text-orange-600 text-xs font-bold px-3 py-1 rounded-full">
                            {{ $campaign->campaign_code }}
                        </span>

                        {{-- NAME --}}
                        <h2 class="mt-4 text-xl font-bold text-gray-900">
                            {{ $campaign->nama_produk }}
                        </h2>

                        {{-- PLATFORM --}}
                        <p class="mt-2 text-gray-500">
                            {{ $campaign->platform }}
                        </p>

                        {{-- INFO --}}
                        <div class="grid grid-cols-2 gap-4 mt-6">

                            <div>
                                <p class="text-xs text-gray-400">
                                    Duration
                                </p>

                                <p class="font-semibold text-gray-800">
                                    {{ $campaign->durasi }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-400">
                                    Campaign Fee
                                </p>

                                <p class="font-bold text-orange-500">
                                    Rp {{ number_format($campaign->biaya,0,',','.') }}
                                </p>
                            </div>

                        </div>

                        {{-- BUTTON --}}
                        @php
                            $message =
                                "Halo Admin ADTRACKER, saya tertarik dengan campaign berikut:\n" .
                                "ID: {$campaign->campaign_code}\n" .
                                "Produk: {$campaign->nama_produk}\n" .
                                "Platform: {$campaign->platform}\n" .
                                "Durasi: {$campaign->durasi}\n" .
                                "Biaya: Rp" . number_format($campaign->biaya,0,',','.');
                        @endphp

                        <a
                            href="https://wa.me/62XXXXXXXXXX?text={{ urlencode($message) }}"
                            target="_blank"
                            class="mt-6 block text-center bg-orange-500 hover:bg-orange-600 text-white py-3 rounded-lg font-semibold transition"
                        >
                            Hubungi Admin
                        </a>

                    </div>

                </div>

            @empty

                <div class="col-span-3 text-center py-10">
                    <p class="text-gray-500">
                        Belum ada campaign tersedia.
                    </p>
                </div>

            @endforelse

        </div>

        {{-- PAGINATION --}}
        <div class="mt-14 flex justify-center">
            {{ $campaigns->links() }}
        </div>

    </div>

</section>

@endsection