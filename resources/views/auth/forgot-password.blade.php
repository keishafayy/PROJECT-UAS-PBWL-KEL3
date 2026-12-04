<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-cream">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Lupa Kata Sandi - Katering Rasa Nusantara</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="h-full font-sans antialiased text-slate-900 bg-cream">

        <!-- =============================================================== -->
        <!-- MAIN CONTENT                                                      -->
        <!-- =============================================================== -->
        <main class="flex-1 py-12 px-4 sm:px-6 lg:px-8 max-w-7xl w-full mx-auto">
            <!-- Auth Card: max-w-5xl seperti Login.vue & Register.vue -->
            <div class="max-w-5xl mx-auto my-6 bg-white rounded-3xl shadow-sm border border-stone-200/80 overflow-hidden grid grid-cols-1 lg:grid-cols-12">
                <!-- Left branding panel -->
                <div class="hidden lg:flex lg:col-span-5 relative min-h-[520px]">
                    <img src="https://images.unsplash.com/photo-1596797038530-2c107229654b?auto=format&fit=crop&w=900&q=80" alt="Nasi tumpeng" class="absolute inset-0 w-full h-full object-cover" />
                    <div class="absolute inset-0 bg-gradient-to-t from-stone-900/85 via-stone-900/50 to-transparent"></div>
                    <div class="relative z-10 flex flex-col justify-end p-8 text-white">
                        <div class="w-10 h-10 rounded-xl bg-white/20 backdrop-blur flex items-center justify-center mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <h2 class="text-2xl font-extrabold tracking-tight">Rasa Nusantara</h2>
                        <p class="text-sm text-stone-200 mt-2 leading-relaxed">Hidangan segar dan tepat waktu untuk setiap momen istimewa Anda.</p>
                    </div>
                </div>

                <!-- Right form panel -->
                <div class="lg:col-span-7 p-8 sm:p-12">
                    @if (session('status'))
                        <div class="mb-4 text-xs font-semibold text-emerald-600 bg-emerald-50 p-3 rounded-xl border border-emerald-200">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div class="flex flex-col items-center text-center mb-6">
                        <div class="w-14 h-14 rounded-2xl bg-primary/10 flex items-center justify-center mb-3 text-primary">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V21a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 tracking-tight">Lupa Kata Sandi?</h3>
                        <p class="text-sm text-slate-500 mt-1 max-w-md mx-auto">Masukkan alamat email akun Anda dan kami akan mengirimkan tautan untuk mengatur ulang kata sandi Anda.</p>
                    </div>

                    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                        @csrf

                        <div>
                            <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Email</label>
                            <div class="relative">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                                    </svg>
                                </div>
                                <input id="email" type="email" name="email" required autofocus placeholder="nama@email.com" class="block w-full rounded-xl border-stone-300 pl-10 text-sm py-2.5 focus:border-primary focus:ring-primary/20 bg-cream focus:bg-white transition @error('email') border-rose-500 @enderror" value="{{ old('email') }}" />
                            </div>
                            @error('email')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="w-full py-3 px-4 bg-primary hover:bg-primary/90 text-white font-semibold text-sm rounded-xl shadow-sm transition">
                                Kirim Tautan Atur Ulang Kata Sandi
                            </button>
                        </div>
                    </form>

                    <div class="mt-8 pt-6 border-t border-stone-100 text-center">
                        <p class="text-xs text-slate-500">
                            Sudah ingat kata sandi Anda?
                            <a href="{{ route('login') }}" class="font-bold text-primary hover:text-primary/80">Kembali ke Login</a>
                        </p>
                    </div>
                </div>
            </div>
        </main>

    </body>
</html>
