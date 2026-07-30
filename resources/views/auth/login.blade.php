<x-guest-layout title="Login Administrator - SIMAGANG PLN" :hideHeader="true">
    <!-- Full Screen Background Image with Dark Overlay -->
    <div class="relative w-full min-h-screen bg-cover bg-center bg-no-repeat flex items-center justify-center p-4 sm:p-6"
         style="background-image: url('{{ asset('images/image.png') }}');">

        <!-- Dark Translucent Overlay -->
        <div class="absolute inset-0 bg-slate-950/65 backdrop-blur-[1.5px]"></div>

        <!-- Centered Login Card (Matches UI Mockup) -->
        <div class="relative z-10 w-full max-w-md bg-[#E5E7EB]/95 backdrop-blur-md rounded-[28px] p-8 sm:p-10 shadow-2xl border border-white/30 space-y-6">

            <!-- Official PLN Logo Header (Center) -->
            <div class="flex items-center justify-center space-x-3 pt-2 pb-2">
                <img src="{{ asset('images/logopln.png') }}" alt="Logo PLN" class="h-10 sm:h-12 w-auto object-contain">
                <span class="text-2xl sm:text-3xl font-extrabold tracking-wider text-[#00A2E9]">PLN</span>
            </div>

            <!-- Session Alert & Validation Messages -->
            @if (session('success'))
                <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center space-x-2">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold space-y-1">
                    @foreach ($errors->all() as $error)
                        <div class="flex items-center space-x-1.5">
                            <span>⚠️</span>
                            <span>{{ $error }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Admin Login Form -->
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <!-- Email Input Field -->
                <div>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                        placeholder="Email ..."
                        class="w-full py-4 px-6 bg-white rounded-2xl text-slate-800 placeholder-slate-400 text-sm sm:text-base border border-transparent focus:border-[#00A2E9] focus:ring-2 focus:ring-[#00A2E9]/40 focus:outline-none transition-all duration-200 shadow-xs">
                </div>

                <!-- Password Input Field -->
                <div>
                    <input type="password" id="password" name="password" required
                        placeholder="Password ..."
                        class="w-full py-4 px-6 bg-white rounded-2xl text-slate-800 placeholder-slate-400 text-sm sm:text-base border border-transparent focus:border-[#00A2E9] focus:ring-2 focus:ring-[#00A2E9]/40 focus:outline-none transition-all duration-200 shadow-xs">
                </div>

                <!-- Full Width Primary Login Button -->
                <div class="pt-2">
                    <button type="submit"
                        class="w-full py-4 px-6 bg-[#00A2E9] hover:bg-[#0089C7] active:scale-[0.99] text-white font-extrabold rounded-2xl text-sm sm:text-base tracking-wider shadow-md hover:shadow-lg transition-all duration-200 cursor-pointer flex items-center justify-center">
                        <span>LOGIN</span>
                    </button>
                </div>
            </form>

        </div>

    </div>
</x-guest-layout>
