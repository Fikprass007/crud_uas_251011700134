@extends('layouts.app')

@section('title', 'contact us')

@section('content')

{{-- Ganti dengan nomor admin asli: tanpa "+" dan tanpa "0" di depan, contoh 6281234567890 --}}
@php
    $waNumber = '62XXXXXXXXXX';
@endphp

<main class="bg-white text-gray-800">

    {{-- HERO --}}
    <section class="bg-gradient-to-br from-orange-50 via-white to-amber-50">
        <div class="max-w-7xl mx-auto px-6 py-20 lg:py-28 text-center">

            <span class="inline-block bg-orange-100 text-orange-600 px-4 py-2 rounded-full text-sm font-semibold mb-6">
                CONTACT US
            </span>

            <h1 class="text-4xl md:text-5xl font-bold leading-tight text-gray-900 max-w-3xl mx-auto">
                Ada Pertanyaan Soal Campaign?
                <span class="text-orange-500">Hubungi Admin Kami.</span>
            </h1>

            <p class="mt-6 text-gray-600 text-lg leading-relaxed max-w-2xl mx-auto">
                Ceritakan kebutuhan promosi produk Anda. Admin ADTRACKER akan
                membantu memilih campaign yang sesuai.
            </p>

        </div>
    </section>


    {{-- CONTACT CONTENT --}}
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-6">

            <div class="grid grid-cols-1 lg:grid-cols-5 gap-10">

                {{-- CONTACT INFO --}}
                <div class="lg:col-span-2 space-y-6">

                    <div>
                        <span class="text-orange-500 font-semibold text-sm uppercase tracking-widest">
                            Get In Touch
                        </span>

                        <h2 class="text-3xl font-bold text-gray-900 mt-3">
                            Cara Menghubungi Kami
                        </h2>
                    </div>

                    {{-- WHATSAPP --}}
                    <a href="https://wa.me/{{ $waNumber }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="flex items-start gap-4 bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl transition duration-300">

                        <div class="w-12 h-12 shrink-0 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.86 9.86 0 01-4-.8L3 20l1.3-3.9A7.6 7.6 0 013 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="font-bold text-gray-900">WhatsApp Admin</h3>
                            <p class="text-gray-500 text-sm mt-1">
                                Cara tercepat untuk bertanya soal campaign.
                            </p>
                            <p class="text-orange-600 font-semibold text-sm mt-2">
                                +{{ $waNumber }}
                            </p>
                        </div>
                    </a>

                    {{-- EMAIL --}}
                    <a href="mailto:admin@example.com"
                       class="flex items-start gap-4 bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl transition duration-300">

                        <div class="w-12 h-12 shrink-0 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="font-bold text-gray-900">Email</h3>
                            <p class="text-gray-500 text-sm mt-1">
                                Untuk pertanyaan yang butuh penjelasan lebih panjang.
                            </p>
                            <p class="text-orange-600 font-semibold text-sm mt-2">
                                admin@example.com
                            </p>
                        </div>
                    </a>

                    {{-- OPERATING HOURS --}}
                    <div class="flex items-start gap-4 bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">

                        <div class="w-12 h-12 shrink-0 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="font-bold text-gray-900">Jam Operasional</h3>
                            <p class="text-gray-500 text-sm mt-1">
                                Senin – Jumat, 09.00 – 17.00 WIB
                            </p>
                        </div>
                    </div>

                </div>


                {{-- MESSAGE FORM (dikirim lewat WhatsApp) --}}
                <div class="lg:col-span-3">

                    <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm">

                        <h2 class="text-2xl font-bold text-gray-900">
                            Kirim Pesan ke Admin
                        </h2>

                        <p class="text-gray-500 mt-2">
                            Isi formulir di bawah. Pesan akan terbuka di WhatsApp
                            dan siap Anda kirim ke admin.
                        </p>

                        <form id="contact-form" class="mt-8 space-y-5" novalidate>

                            <div>
                                <label for="nama" class="block text-sm font-semibold text-gray-700">
                                    Nama
                                </label>
                                <input id="nama" type="text" required
                                       placeholder="Nama lengkap Anda"
                                       class="mt-2 w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-800 placeholder-gray-400 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-200">
                            </div>

                            <div>
                                <label for="produk" class="block text-sm font-semibold text-gray-700">
                                    Produk yang ingin dipromosikan
                                </label>
                                <input id="produk" type="text"
                                       placeholder="Contoh: Kopi kemasan, aplikasi, jasa desain"
                                       class="mt-2 w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-800 placeholder-gray-400 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-200">
                            </div>

                            <div>
                                <label for="pesan" class="block text-sm font-semibold text-gray-700">
                                    Pesan
                                </label>
                                <textarea id="pesan" rows="5" required
                                          placeholder="Tulis kebutuhan atau pertanyaan Anda"
                                          class="mt-2 w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-800 placeholder-gray-400 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-200"></textarea>
                            </div>

                            <p id="form-error" class="hidden text-sm font-medium text-red-600" role="alert">
                                Nama dan pesan wajib diisi.
                            </p>

                            <button type="submit"
                                    class="flex justify-center items-center gap-2 w-full bg-orange-500 hover:bg-orange-600 text-white py-3 rounded-lg font-semibold shadow-md transition duration-300">
                                Kirim via WhatsApp
                                <span>→</span>
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>
    </section>


    {{-- FAQ --}}
    <section class="bg-gray-50 py-20">
        <div class="max-w-3xl mx-auto px-6">

            <div class="text-center mb-12">

                <span class="text-orange-500 font-semibold text-sm uppercase tracking-widest">
                    FAQ
                </span>

                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-3">
                    Pertanyaan yang Sering Diajukan
                </h2>

            </div>

            <div class="space-y-4">

                <details class="group bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <summary class="flex justify-between items-center cursor-pointer font-semibold text-gray-900 list-none">
                        Bagaimana cara memesan campaign?
                        <span class="text-orange-500 transition group-open:rotate-45 text-xl leading-none">+</span>
                    </summary>
                    <p class="text-gray-500 mt-4 leading-relaxed">
                        Pilih campaign di halaman utama, klik tombol Hubungi Admin,
                        lalu lanjutkan pemesanan lewat WhatsApp bersama admin.
                    </p>
                </details>

                <details class="group bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <summary class="flex justify-between items-center cursor-pointer font-semibold text-gray-900 list-none">
                        Di mana saya bisa melihat biaya dan durasi campaign?
                        <span class="text-orange-500 transition group-open:rotate-45 text-xl leading-none">+</span>
                    </summary>
                    <p class="text-gray-500 mt-4 leading-relaxed">
                        Biaya dan durasi tertera di setiap kartu campaign
                        pada bagian Available Campaigns di halaman utama.
                    </p>
                </details>

                <details class="group bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <summary class="flex justify-between items-center cursor-pointer font-semibold text-gray-900 list-none">
                        Bisakah saya bertanya dulu sebelum memesan?
                        <span class="text-orange-500 transition group-open:rotate-45 text-xl leading-none">+</span>
                    </summary>
                    <p class="text-gray-500 mt-4 leading-relaxed">
                        Bisa. Hubungi admin lewat WhatsApp atau formulir di atas
                        untuk menanyakan campaign mana yang cocok dengan produk Anda.
                    </p>
                </details>

            </div>

        </div>
    </section>

</main>


<script>
    (function () {
        var waNumber = @json($waNumber);
        var form = document.getElementById('contact-form');
        var error = document.getElementById('form-error');

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            var nama = document.getElementById('nama').value.trim();
            var produk = document.getElementById('produk').value.trim();
            var pesan = document.getElementById('pesan').value.trim();

            if (!nama || !pesan) {
                error.classList.remove('hidden');
                return;
            }
            error.classList.add('hidden');

            var text = 'Halo Admin ADTRACKER,\n'
                + 'Nama: ' + nama + '\n'
                + (produk ? 'Produk: ' + produk + '\n' : '')
                + 'Pesan: ' + pesan;

            window.open('https://wa.me/' + waNumber + '?text=' + encodeURIComponent(text), '_blank', 'noopener');
        });
    })();
</script>

@endsection