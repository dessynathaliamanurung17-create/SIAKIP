<x-guest-layout>
    <div class="min-h-screen py-10 px-4 flex flex-col justify-center items-center bg-gradient-to-br from-[#e7f0fb] via-[#f4f8fe] to-[#dce9fa]">
        
        <!-- KARTU UTAMA REGISTRASI -->
        <div class="w-full max-w-2xl rounded-[2.5rem] p-7 md:p-10 shadow-2xl border border-white/15 relative overflow-hidden backdrop-blur-md"
             style="background: linear-gradient(180deg, rgba(7, 18, 47, 0.94) 0%, rgba(4, 12, 33, 0.98) 100%), url('{{ asset('images/plmd.jpeg') }}') center/cover no-repeat;">
            
            <!-- HEADER KARTU (LOGO & JUDUL) -->
            <div class="text-center mb-7">
                <!-- Badge Logo SIBEKA -->
                <div class="w-20 h-20 mx-auto rounded-2xl bg-white p-2 shadow-lg flex items-center justify-center">
                    <img src="{{ asset('images/logo%20sibeka.png') }}" 
                         alt="Logo SIBEKA" 
                         class="w-full h-full object-contain">
                </div>

                <!-- Judul SIBEKA -->
                <h1 class="text-2xl font-black tracking-wide text-white mt-3 uppercase leading-none">
                    SIBEKA
                </h1>
                <p class="text-[11px] font-bold tracking-[0.2em] text-slate-300 uppercase mt-2">
                    SISTEM INFORMASI BEASISWA
                </p>
                <div class="mt-2 inline-block px-3 py-0.5 rounded-full bg-blue-500/20 border border-blue-400/30 text-[11px] font-medium text-sky-200">
                    Pendaftaran Akun Mahasiswa
                </div>
            </div>

            <!-- ALERT ERROR GLOBAL (JIKA ADA) -->
            @if ($errors->any())
            <div class="mb-5 p-3.5 rounded-xl bg-red-500/15 border border-red-500/40 text-xs text-red-200">
                <ul class="list-disc ps-5 space-y-1">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- FORM PENDAFTARAN -->
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- GRID 2 KOLOM AGAR RAPI DAN COMPACT -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-left">
                    
                    <!-- 1. Name -->
                    <div>
                        <label for="name" class="block text-xs font-semibold text-slate-200 mb-1">
                            Nama Lengkap
                        </label>
                        <input id="name" 
                               type="text" 
                               name="name" 
                               value="{{ old('name') }}" 
                               required autofocus autocomplete="name"
                               placeholder="Nama lengkap sesuai KTM"
                               class="w-full px-4 py-2.5 bg-[#eaf3fc] text-slate-800 placeholder-slate-400 rounded-xl border border-sky-200/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#1ea7fd] text-sm transition shadow-inner">
                        <x-input-error :messages="$errors->get('name')" class="mt-1 text-xs text-red-400" />
                    </div>

                    <!-- 2. NIM -->
                    <div>
                        <label for="nim" class="block text-xs font-semibold text-slate-200 mb-1">
                            NIM
                        </label>
                        <input id="nim" 
                               type="text" 
                               name="nim" 
                               value="{{ old('nim') }}" 
                               required
                               placeholder="Nomor Induk Mahasiswa"
                               class="w-full px-4 py-2.5 bg-[#eaf3fc] text-slate-800 placeholder-slate-400 rounded-xl border border-sky-200/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#1ea7fd] text-sm transition shadow-inner">
                        <x-input-error :messages="$errors->get('nim')" class="mt-1 text-xs text-red-400" />
                    </div>

                    <!-- 3. Email Address -->
                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-200 mb-1">
                            Email
                        </label>
                        <input id="email" 
                               type="email" 
                               name="email" 
                               value="{{ old('email') }}" 
                               required autocomplete="username"
                               placeholder="nama@email.com"
                               class="w-full px-4 py-2.5 bg-[#eaf3fc] text-slate-800 placeholder-slate-400 rounded-xl border border-sky-200/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#1ea7fd] text-sm transition shadow-inner">
                        <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-red-400" />
                    </div>

                    <!-- 4. No. HP -->
                    <div>
                        <label for="no_hp" class="block text-xs font-semibold text-slate-200 mb-1">
                            No. HP / WhatsApp
                        </label>
                        <input id="no_hp" 
                               type="text" 
                               name="no_hp" 
                               value="{{ old('no_hp') }}"
                               placeholder="08xxxxxxxxxx"
                               class="w-full px-4 py-2.5 bg-[#eaf3fc] text-slate-800 placeholder-slate-400 rounded-xl border border-sky-200/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#1ea7fd] text-sm transition shadow-inner">
                        <x-input-error :messages="$errors->get('no_hp')" class="mt-1 text-xs text-red-400" />
                    </div>

                    <!-- 4b. Asal Kampus / Perguruan Tinggi -->
                    <div class="md:col-span-2">
                        <label for="asal_kampus" class="block text-xs font-semibold text-slate-200 mb-1">
                            Asal Kampus / Perguruan Tinggi
                        </label>
                        <input id="asal_kampus" 
                               type="text" 
                               name="asal_kampus" 
                               value="{{ old('asal_kampus') }}" 
                               required
                               placeholder="Contoh: Universitas Sumatera Utara / Politeknik Negeri Medan"
                               class="w-full px-4 py-2.5 bg-[#eaf3fc] text-slate-800 placeholder-slate-400 rounded-xl border border-sky-200/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#1ea7fd] text-sm transition shadow-inner">
                        <x-input-error :messages="$errors->get('asal_kampus')" class="mt-1 text-xs text-red-400" />
                    </div>

                    <!-- 5. Jurusan -->
                    <div>
                        <label for="jurusan" class="block text-xs font-semibold text-slate-200 mb-1">
                            Jurusan
                        </label>
                        <input id="jurusan" 
                               type="text" 
                               name="jurusan" 
                               value="{{ old('jurusan') }}" 
                               required
                               placeholder="Contoh: Teknik Komputer & Informatika"
                               class="w-full px-4 py-2.5 bg-[#eaf3fc] text-slate-800 placeholder-slate-400 rounded-xl border border-sky-200/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#1ea7fd] text-sm transition shadow-inner">
                        <x-input-error :messages="$errors->get('jurusan')" class="mt-1 text-xs text-red-400" />
                    </div>

                    <!-- 6. Program Studi -->
                    <div>
                        <label for="program_studi" class="block text-xs font-semibold text-slate-200 mb-1">
                            Program Studi
                        </label>
                        <input id="program_studi" 
                               type="text" 
                               name="program_studi" 
                               value="{{ old('program_studi') }}" 
                               required
                               placeholder="Contoh: D4 Rekayasa Perangkat Lunak"
                               class="w-full px-4 py-2.5 bg-[#eaf3fc] text-slate-800 placeholder-slate-400 rounded-xl border border-sky-200/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#1ea7fd] text-sm transition shadow-inner">
                        <x-input-error :messages="$errors->get('program_studi')" class="mt-1 text-xs text-red-400" />
                    </div>

                    <!-- 7 & 8. Password Kuat + Live Checklist -->
                    <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4"
                         x-data="{
                            pw: '',
                            pwConfirm: '',
                            showPw: false,
                            showConfirm: false,
                            get hasLen() { return this.pw.length >= 8 && this.pw.length <= 64; },
                            get hasUpper() { return /[A-Z]/.test(this.pw); },
                            get hasLower() { return /[a-z]/.test(this.pw); },
                            get hasNum() { return /[0-9]/.test(this.pw); },
                            get hasSym() { return /[^A-Za-z0-9]/.test(this.pw); },
                            get score() { return [this.hasLen, this.hasUpper, this.hasLower, this.hasNum, this.hasSym].filter(Boolean).length; },
                            get label() {
                                if (!this.pw.length) return 'Belum diisi';
                                if (this.score <= 2) return 'Lemah';
                                if (this.score <= 4) return 'Sedang';
                                return 'Sangat Kuat';
                            }
                         }">
                        <!-- 7. Password -->
                        <div>
                            <label for="password" class="block text-xs font-semibold text-slate-200 mb-1">
                                Kata Sandi (8–64 karakter)
                            </label>
                            <div class="relative">
                                <input id="password"
                                       :type="showPw ? 'text' : 'password'"
                                       name="password"
                                       x-model="pw"
                                       minlength="8"
                                       maxlength="64"
                                       required autocomplete="new-password"
                                       placeholder="Contoh: Sibeka@2026"
                                       class="w-full pl-4 pr-10 py-2.5 bg-[#eaf3fc] text-slate-800 placeholder-slate-400 rounded-xl border border-sky-200/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#1ea7fd] text-sm transition shadow-inner">
                                <button type="button" @click="showPw = !showPw" tabindex="-1"
                                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-500 hover:text-slate-800">
                                    <svg x-show="!showPw" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg x-show="showPw" style="display:none;" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 012.223-3.592M6.223 6.223A9.956 9.956 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.978 9.978 0 01-4.132 5.411M15 12a3 3 0 00-3-3m0 0a3 3 0 00-2.121.879M3 3l18 18"/></svg>
                                </button>
                            </div>
                            <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-red-400" />
                        </div>

                        <!-- 8. Confirm Password -->
                        <div>
                            <label for="password_confirmation" class="block text-xs font-semibold text-slate-200 mb-1">
                                Konfirmasi Kata Sandi
                            </label>
                            <div class="relative">
                                <input id="password_confirmation"
                                       :type="showConfirm ? 'text' : 'password'"
                                       name="password_confirmation"
                                       x-model="pwConfirm"
                                       minlength="8"
                                       maxlength="64"
                                       required autocomplete="new-password"
                                       placeholder="Ulangi kata sandi"
                                       class="w-full pl-4 pr-10 py-2.5 bg-[#eaf3fc] text-slate-800 placeholder-slate-400 rounded-xl border border-sky-200/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#1ea7fd] text-sm transition shadow-inner">
                                <button type="button" @click="showConfirm = !showConfirm" tabindex="-1"
                                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-500 hover:text-slate-800">
                                    <svg x-show="!showConfirm" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg x-show="showConfirm" style="display:none;" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 012.223-3.592M6.223 6.223A9.956 9.956 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.978 9.978 0 01-4.132 5.411M15 12a3 3 0 00-3-3m0 0a3 3 0 00-2.121.879M3 3l18 18"/></svg>
                                </button>
                            </div>
                            <p x-show="pwConfirm.length > 0" style="display:none;"
                               class="mt-1 text-[11px] font-medium"
                               :class="pw === pwConfirm ? 'text-emerald-300' : 'text-rose-300'"
                               x-text="pw === pwConfirm ? '✓ Konfirmasi kata sandi cocok' : '✕ Kata sandi belum cocok'"></p>
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-xs text-red-400" />
                        </div>

                        <!-- Indikator Kekuatan & Syarat Sandi -->
                        <div class="md:col-span-2 rounded-xl bg-white/5 border border-white/10 p-3.5 space-y-2.5">
                            <div class="flex items-center justify-between text-[11px]">
                                <span class="text-slate-300 font-semibold">Kekuatan Kata Sandi</span>
                                <span class="font-bold"
                                      :class="score === 5 ? 'text-emerald-300' : (score >= 3 ? 'text-amber-300' : 'text-rose-300')"
                                      x-text="label"></span>
                            </div>
                            <div class="grid grid-cols-5 gap-1.5">
                                <div class="h-1.5 rounded-full transition" :class="score >= 1 ? (score === 5 ? 'bg-emerald-400' : (score >= 3 ? 'bg-amber-400' : 'bg-rose-400')) : 'bg-white/15'"></div>
                                <div class="h-1.5 rounded-full transition" :class="score >= 2 ? (score === 5 ? 'bg-emerald-400' : (score >= 3 ? 'bg-amber-400' : 'bg-rose-400')) : 'bg-white/15'"></div>
                                <div class="h-1.5 rounded-full transition" :class="score >= 3 ? (score === 5 ? 'bg-emerald-400' : 'bg-amber-400') : 'bg-white/15'"></div>
                                <div class="h-1.5 rounded-full transition" :class="score >= 4 ? (score === 5 ? 'bg-emerald-400' : 'bg-amber-400') : 'bg-white/15'"></div>
                                <div class="h-1.5 rounded-full transition" :class="score === 5 ? 'bg-emerald-400' : 'bg-white/15'"></div>
                            </div>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-x-3 gap-y-1 text-[11px] pt-0.5">
                                <span :class="hasLen ? 'text-emerald-300' : 'text-slate-400'" x-text="(hasLen ? '✓ ' : '○ ') + '8–64 karakter'"></span>
                                <span :class="hasUpper ? 'text-emerald-300' : 'text-slate-400'" x-text="(hasUpper ? '✓ ' : '○ ') + 'Huruf besar (A–Z)'"></span>
                                <span :class="hasLower ? 'text-emerald-300' : 'text-slate-400'" x-text="(hasLower ? '✓ ' : '○ ') + 'Huruf kecil (a–z)'"></span>
                                <span :class="hasNum ? 'text-emerald-300' : 'text-slate-400'" x-text="(hasNum ? '✓ ' : '○ ') + 'Angka (0–9)'"></span>
                                <span :class="hasSym ? 'text-emerald-300' : 'text-slate-400'" x-text="(hasSym ? '✓ ' : '○ ') + 'Simbol (!@#$%&*)'"></span>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- TOMBOL DAFTAR (PILL PUTIH SEPERTI LOGIN) -->
                <div class="mt-7 text-center">
                    <button type="submit" 
                            class="w-full sm:w-auto min-w-[200px] px-10 py-3 bg-white hover:bg-slate-100 text-[#07122f] font-bold text-sm rounded-full shadow-lg hover:shadow-xl transition transform active:scale-95 inline-flex items-center justify-center">
                        Daftar Sekarang
                    </button>
                </div>

                <!-- LINK KE LOGIN -->
                <div class="text-center mt-4">
                    <a href="{{ route('login') }}" 
                       class="text-xs text-slate-300 hover:text-white transition underline underline-offset-4">
                        Sudah punya akun? Masuk di sini
                    </a>
                </div>

                <!-- FOOTER KARTU -->
                <div class="text-center mt-6 pt-4 border-t border-white/10 text-[11px] text-slate-400">
                    © {{ date('Y') }} SIBEKA
                </div>

            </form>
        </div>

    </div>
</x-guest-layout>