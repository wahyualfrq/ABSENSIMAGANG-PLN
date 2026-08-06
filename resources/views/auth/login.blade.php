<x-guest-layout title="Login Administrator - SIMAGANG PLN" :hideHeader="true">
    <!-- Full Screen Background Image with Dark Overlay (Matches Wireframe 100%) -->
    <div class="relative w-full min-h-screen bg-cover bg-center bg-no-repeat flex items-center justify-center p-4 sm:p-6 select-none"
         style="background-image: url('{{ asset('images/image.png') }}');">

        <!-- Dark Overlay & Subtle Blur -->
        <div class="absolute inset-0 bg-slate-950/60 backdrop-blur-[2px]"></div>

        <!-- Centered Glassmorphism Login Card -->
        <div class="relative z-10 w-full max-w-md bg-slate-900/40 backdrop-blur-md rounded-3xl p-8 sm:p-10 shadow-2xl border border-white/20 space-y-6 animate-in fade-in zoom-in-95 duration-300"
             x-data="loginFormComponent()">

            <!-- Official PLN Logo Header (Center) -->
            <div class="flex items-center justify-center space-x-3 pt-2 pb-2">
                <img src="{{ asset('images/logopln.png') }}" alt="Logo PLN" class="h-10 sm:h-12 w-auto object-contain">
                <span class="text-2xl sm:text-3xl font-extrabold tracking-wider text-[#00A2E9]">PLN</span>
            </div>

            <!-- Session Alert & Validation Messages -->
            @if (session('success'))
                <div class="p-3.5 rounded-2xl bg-emerald-500/20 border border-emerald-500/40 text-emerald-200 text-xs font-semibold flex items-center space-x-2 backdrop-blur-xs">
                    <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="p-3.5 rounded-2xl bg-rose-500/20 border border-rose-500/40 text-rose-200 text-xs font-semibold space-y-1.5 backdrop-blur-xs">
                    @foreach ($errors->all() as $error)
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4 text-rose-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>{{ $error }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Admin Login Form -->
            <form method="POST" action="{{ route('login') }}" @submit="handleSubmit($event)" class="space-y-4" novalidate>
                @csrf

                <!-- Email Input Field with Left Icon -->
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                        </svg>
                    </div>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                        x-ref="emailInput"
                        @keydown.enter.prevent="$refs.passwordInput.focus()"
                        placeholder="Email ..."
                        class="w-full py-3.5 sm:py-4 pl-12 pr-5 bg-white rounded-2xl text-slate-900 placeholder-slate-400 text-sm sm:text-base border transition-all duration-200 shadow-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#00A2E9]/50 focus:border-[#00A2E9] {{ $errors->has('email') ? 'border-rose-400 bg-rose-50/50 text-rose-900' : 'border-transparent' }}">
                </div>

                <!-- Password Input Field with Left Icon & Eye Show/Hide Toggle -->
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <input :type="showPassword ? 'text' : 'password'" id="password" name="password" required
                        x-ref="passwordInput"
                        placeholder="Password ..."
                        class="w-full py-3.5 sm:py-4 pl-12 pr-12 bg-white rounded-2xl text-slate-900 placeholder-slate-400 text-sm sm:text-base border transition-all duration-200 shadow-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#00A2E9]/50 focus:border-[#00A2E9] {{ $errors->has('password') ? 'border-rose-400 bg-rose-50/50 text-rose-900' : 'border-transparent' }}">
                    
                    <!-- Show/Hide Password Eye Toggle Button -->
                    <button type="button" @click="showPassword = !showPassword"
                        class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-slate-600 transition cursor-pointer focus:outline-none"
                        aria-label="Toggle password visibility">
                        <template x-if="!showPassword">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </template>
                        <template x-if="showPassword">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858-5.908a10.025 10.025 0 013.972-1.063c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21M3 3l18 18"/>
                            </svg>
                        </template>
                    </button>
                </div>

                <!-- Full Width Primary Login Button -->
                <div class="pt-2">
                    <button type="submit"
                        :disabled="isSubmitting"
                        class="w-full py-3.5 sm:py-4 px-6 bg-[#00A2E9] hover:bg-[#0089C7] active:scale-[0.99] text-white font-extrabold rounded-2xl text-sm sm:text-base tracking-wider shadow-lg hover:shadow-xl transition-all duration-200 cursor-pointer flex items-center justify-center space-x-2 disabled:opacity-75 disabled:cursor-not-allowed focus:ring-2 focus:ring-[#00A2E9] focus:outline-none">
                        <template x-if="!isSubmitting">
                            <span>LOGIN</span>
                        </template>
                        <template x-if="isSubmitting">
                            <span class="flex items-center space-x-2">
                                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span>MEMPROSES...</span>
                            </span>
                        </template>
                    </button>
                </div>
            </form>

        </div>

    </div>

    <!-- Frontend Logic for Login Component (Focus, Password Toggle & Loading) -->
    <script>
        function loginFormComponent() {
            return {
                showPassword: false,
                isSubmitting: false,

                init() {
                    this.$nextTick(() => {
                        if (this.$refs.emailInput) {
                            this.$refs.emailInput.focus();
                        }
                    });
                },

                handleSubmit(event) {
                    this.isSubmitting = true;
                }
            }
        }
    </script>
</x-guest-layout>
