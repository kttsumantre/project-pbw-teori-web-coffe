<x-guest-layout>
    <div class="min-h-screen bg-stone-100 text-stone-900 flex items-center justify-center p-4 sm:p-6 lg:p-8">
        <div class="w-full max-w-6xl bg-white rounded-3xl shadow-xl border border-stone-200/80 overflow-hidden grid grid-cols-1 lg:grid-cols-12">

            <!-- Panel Kiri: Nuansa Coffee Shop -->
            <div class="lg:col-span-5 relative bg-stone-900 text-white p-8 sm:p-10 lg:p-12 flex flex-col justify-between overflow-hidden">
                <img
                    src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=1000&q=80"
                    alt="Suasana kedai kopi hangat"
                    class="absolute inset-0 h-full w-full object-cover opacity-35"
                />
                <div class="relative z-10">
                    <a
                        href="{{ route('home') }}"
                        class="inline-flex items-center gap-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/15 px-3.5 py-1.5 text-xs font-medium text-amber-200 hover:bg-white/20 transition"
                    >
                        <span>← Kembali ke Beranda</span>
                    </a>

                    <p class="mt-7 text-xs font-semibold uppercase tracking-[0.2em] text-amber-300">
                        Web Coffee • Jakarta
                    </p>
                    <h2 class="mt-2 text-3xl font-extrabold leading-tight tracking-tight">
                        Ngopi lebih praktis tanpa antre lama.
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-stone-200">
                        Buat akun pelanggan untuk pesan kopi dan camilan favorit dari rumah, lalu ambil saat sudah siap.
                    </p>
                </div>

                <div class="relative z-10 mt-8 space-y-2.5 border-t border-white/15 pt-5 text-xs text-stone-200">
                    <div class="flex items-center gap-2.5">
                        <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                        <span>Pesan menu &amp; pantau status pesanan lebih mudah</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                        <span>Simpan data akun untuk transaksi berikutnya</span>
                    </div>
                </div>
            </div>

            <!-- Panel Kanan: Form Registrasi -->
            <div class="lg:col-span-7 p-7 sm:p-10 lg:p-14 flex flex-col justify-center">
                <div class="mb-7">
                    <span class="inline-block rounded-full bg-amber-100 text-amber-900 text-xs font-semibold px-3 py-1">
                        Registrasi Pelanggan
                    </span>
                    <h1 class="mt-3 text-2xl sm:text-3xl font-bold tracking-tight text-stone-900">
                        Buat Akun Baru
                    </h1>
                    <p class="mt-1.5 text-sm text-stone-600">
                        Lengkapi data di bawah ini untuk mulai memesan di Web Coffee.
                    </p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <!-- Nama -->
                    <div>
                        <x-input-label for="name" :value="__('Nama Lengkap')" class="text-sm font-medium text-stone-800" />
                        <x-text-input
                            id="name"
                            class="mt-1.5 block w-full rounded-xl border-stone-300 bg-stone-50/60 px-3.5 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 focus:bg-white focus:border-amber-700 focus:ring-amber-700"
                            type="text"
                            name="name"
                            :value="old('name')"
                            placeholder="Contoh: Raka Pratama"
                            required
                            autofocus
                            autocomplete="name"
                        />
                        <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
                    </div>

                    <!-- Email -->
                    <div>
                        <x-input-label for="email" :value="__('Alamat Email')" class="text-sm font-medium text-stone-800" />
                        <x-text-input
                            id="email"
                            class="mt-1.5 block w-full rounded-xl border-stone-300 bg-stone-50/60 px-3.5 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 focus:bg-white focus:border-amber-700 focus:ring-amber-700"
                            type="email"
                            name="email"
                            :value="old('email')"
                            placeholder="raka@email.com"
                            required
                            autocomplete="username"
                        />
                        <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                    </div>

                    <!-- Password & Konfirmasi -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Kata Sandi -->
                        <div x-data="{ show: false }">
                            <x-input-label for="password" :value="__('Kata Sandi')" class="text-sm font-medium text-stone-800" />
                            <div class="relative mt-1.5">
                                <input
                                    id="password"
                                    class="block w-full rounded-xl border-stone-300 bg-stone-50/60 pl-3.5 pr-10 py-2.5 text-sm text-stone-900 shadow-sm placeholder:text-stone-400 focus:bg-white focus:border-amber-700 focus:ring-amber-700"
                                    x-bind:type="show ? 'text' : 'password'"
                                    name="password"
                                    placeholder="Minimal 8 karakter"
                                    required
                                    autocomplete="new-password"
                                />
                                <button
                                    type="button"
                                    @click="show = !show"
                                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-stone-500 hover:text-stone-800 focus:outline-none"
                                    aria-label="Tampilkan atau sembunyikan kata sandi"
                                >
                                    <!-- Ikon Mata (Tampilkan) -->
                                    <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                    <!-- Ikon Mata Dicoret (Sembunyikan) -->
                                    <svg x-show="show" style="display: none;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                    </svg>
                                </button>
                            </div>
                            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                        </div>

                        <!-- Konfirmasi Sandi -->
                        <div x-data="{ show: false }">
                            <x-input-label for="password_confirmation" :value="__('Konfirmasi Sandi')" class="text-sm font-medium text-stone-800" />
                            <div class="relative mt-1.5">
                                <input
                                    id="password_confirmation"
                                    class="block w-full rounded-xl border-stone-300 bg-stone-50/60 pl-3.5 pr-10 py-2.5 text-sm text-stone-900 shadow-sm placeholder:text-stone-400 focus:bg-white focus:border-amber-700 focus:ring-amber-700"
                                    x-bind:type="show ? 'text' : 'password'"
                                    name="password_confirmation"
                                    placeholder="Ulangi kata sandi"
                                    required
                                    autocomplete="new-password"
                                />
                                <button
                                    type="button"
                                    @click="show = !show"
                                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-stone-500 hover:text-stone-800 focus:outline-none"
                                    aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi"
                                >
                                    <!-- Ikon Mata (Tampilkan) -->
                                    <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                    <!-- Ikon Mata Dicoret (Sembunyikan) -->
                                    <svg x-show="show" style="display: none;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                    </svg>
                                </button>
                            </div>
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
                        </div>
                    </div>

                    <!-- Aksi -->
                    <div class="pt-3 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-4">
                        <p class="text-sm text-stone-600 text-center sm:text-left">
                            Sudah punya akun?
                            <a
                                href="{{ route('login') }}"
                                class="font-semibold text-amber-800 hover:text-amber-950 underline underline-offset-4"
                            >
                                Masuk di sini
                            </a>
                        </p>

                        <x-primary-button class="w-full sm:w-auto justify-center rounded-xl bg-stone-900 hover:bg-amber-800 focus:bg-amber-800 active:bg-stone-950 focus:ring-amber-700 px-6 py-3 text-xs font-semibold uppercase tracking-wider">
                            {{ __('Daftar Akun') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-guest-layout>