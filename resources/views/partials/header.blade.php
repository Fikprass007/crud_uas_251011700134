
@vite('resources/css/app.css')

<div class="border-b-2 border-orange-400 bg-white shadow-sm">
    <nav class="flex justify-between items-center px-6 py-3">

        <a href="{{ url('/') }}">
            <img src="{{ asset('images/adtracker.png') }}"
                 alt="Logo"
                 class="w-30 h-20 object-contain">
        </a>

        <div class="flex gap-5 m-5">
            <a class="font-semibold text-gray-600 hover:text-amber-500 transition-colors duration-200"
               href="{{ url('/') }}">Home</a>

            <a class="font-semibold text-gray-700 hover:text-orange-500 transition-colors duration-200"
               href="{{ url('/about') }}">About Us</a>

            <a class="font-semibold text-gray-700 hover:text-orange-500 transition-colors duration-200"
               href="{{ url('/campaign') }}">Campaign</a>

            <a class="font-semibold text-gray-700 hover:text-orange-500 transition-colors duration-200"
               href="{{ url('/contact') }}">Contact Us</a>

            <a class="font-semibold text-white bg-orange-500 hover:bg-orange-600 px-4 py-2 rounded-lg transition-colors duration-200"
               href="{{ route('admin.login') }}">Admin</a>

        </div>

    </nav>
</div>
