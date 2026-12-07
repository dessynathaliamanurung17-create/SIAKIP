<x-app-layout>

    <div class="py-8 bg-slate-50/70 min-h-screen">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- 1. HERO PROFILE CARD -->
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-slate-900 via-indigo-950 to-blue-950 text-white shadow-xl p-6 sm:p-8">
                <!-- Background Accent Blur -->
                <div class="absolute -right-10 -bottom-10 w-72 h-72 bg-blue-500/20 rounded-full blur-3xl pointer-events-none"></div>

                <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 sm:w-18 sm:h-18 rounded-2xl overflow-hidden bg-white/10 border-2 border-white/25 text-white flex items-center justify-center font-black text-2xl shadow-inner shrink-0">
                            @if ($mhs?->foto_url)
                                <img src="{{ $mhs->foto_url }}" alt="Foto {{ auth()->user()->name }}" class="w-full h-full object-cover">
                            @else
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            @endif
                        </div>
                        <div class="space-y-1">
                            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-blue-500/30 text-blue-300 border border-blue-400/30">
                                Mahasiswa Aktif
                            </div>
                            <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight">{{ auth()->user()->name }}</h1>
                            <p class="text-xs text-slate-300 font-mono">
                                NIM: {{ $mhs?->nim ?? '-' }}
                            </p>
                        </div>
                    </div>

                    <!-- Shortcut Status Cepat -->
                    <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/15 flex items-center gap-4 shrink-0">
                        <div class="w-10 h-10 rounded-xl bg-blue-500/30 text-blue-300 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div class="text-xs">
                            <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">Berkas Terunggah</span>
                            <span class="text-lg font-black text-white">
                                {{ $jumlahDokumen ?? 0 }} <span class="text-xs font-normal text-slate-300">Dokumen</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. DATA IDENTITAS & AKADEMIK (DARI PROFIL) -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-sm sm:text-base text-slate-800">Identitas Akademik Mahasiswa</h3>
                            <p class="text-xs text-slate-500">Data sinkronisasi dari pangkalan data akademik kampus</p>
                        </div>
                    </div>
                    <span class="text-[11px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded-lg">
                        Terdaftar di PDDikti
                    </span>
                </div>

                <div class="p-5 sm:p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="p-3.5 bg-slate-50/80 rounded-xl border border-slate-100">
                        <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider block mb-1">Nama Lengkap</span>
                        <span class="text-sm font-bold text-slate-800 block truncate">{{ auth()->user()->name }}</span>
                    </div>

                    <div class="p-3.5 bg-slate-50/80 rounded-xl border border-slate-100">
                        <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider block mb-1">Nomor Induk Mahasiswa (NIM)</span>
                        <span class="text-sm font-bold text-slate-800 font-mono block">{{ $mhs?->nim ?? '-' }}</span>
                    </div>

                    <div class="p-3.5 bg-slate-50/80 rounded-xl border border-slate-100">
                        <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider block mb-1">Asal Kampus</span>
                        <span class="text-sm font-bold text-slate-800 block truncate" title="{{ $mhs?->asal_kampus }}">
                            {{ $mhs?->asal_kampus ?: '-' }}
                        </span>
                    </div>

                    <div class="p-3.5 bg-slate-50/80 rounded-xl border border-slate-100">
                        <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider block mb-1">Jurusan / Program Studi</span>
                        <span class="text-sm font-bold text-slate-800 block truncate">
                            {{ $mhs?->jurusan ?? '-' }} / {{ $mhs?->program_studi ?? '-' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- 3. STATUS PENDAFTARAN BEASISWA CARD -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-sm sm:text-base text-slate-800">Status Pengajuan Beasiswa</h3>
                            <p class="text-xs text-slate-500">Tahapan seleksi dan kelengkapan administrasi Anda</p>
                        </div>
                    </div>

                    <!-- Badge Status Dinamis -->
                    @if ($application)
                    @php
                    $status = strtolower($application->status ?? '');
                    $hasilAkhir = strtolower($application->hasil_akhir ?? '');
                    @endphp
                    @if ($hasilAkhir === 'diterima')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        Lolos Seleksi
                    </span>
                    @elseif ($hasilAkhir === 'ditolak' || $status === 'ditolak')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-800 border border-red-200">
                        <span class="w-2 h-2 rounded-full bg-red-500"></span>
                        Belum Memenuhi Syarat
                    </span>
                    @elseif ($status === 'draft')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                        <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                        Draft (Belum Diajukan)
                    </span>
                    @elseif ($status === 'diverifikasi')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        Berkas Diverifikasi
                    </span>
                    @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-800 border border-blue-200">
                        <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>
                        Sedang Diproses
                    </span>
                    @endif
                    @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                        <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                        Belum Mendaftar
                    </span>
                    @endif
                </div>

                <div class="p-6 space-y-6">
                    @if ($application)
                    <!-- Tampilan Jika Sudah Ada Pengajuan -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider block">Status Pengajuan</span>
                                <span class="text-base font-bold text-slate-800 capitalize">{{ $application->status }}</span>
                            </div>
                            <div class="w-9 h-9 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-xs">
                                OK
                            </div>
                        </div>

                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider block">Dokumen Terunggah</span>
                                <span class="text-base font-bold text-slate-800">{{ $jumlahDokumen }} Dokumen</span>
                            </div>
                            <div class="w-9 h-9 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs">
                                {{ $jumlahDokumen }}
                            </div>
                        </div>
                    </div>

                    @if (strtolower($application->status ?? '') === 'draft')
                        @php
                            $dokUploaded = $application->documents->pluck('jenis')->all();
                            $dokWajibMap = ['kk' => 'KK', 'ktm' => 'KTM', 'penghasilan' => 'Slip Penghasilan'];
                        @endphp
                        <div class="rounded-2xl bg-amber-50/70 border border-amber-200/90 p-4 sm:p-5 space-y-3.5">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-2.5 border-b border-amber-200/70">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                                    <h4 class="font-bold text-sm text-amber-950">Ringkasan Draft Tersimpan</h4>
                                </div>
                                <span class="text-[11px] font-mono text-amber-800">
                                    Terakhir disimpan: {{ optional($application->updated_at)->format('d M Y, H:i') }} WIB
                                </span>
                            </div>

                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                                <div class="bg-white/80 rounded-xl p-2.5 border border-amber-100">
                                    <span class="text-[10px] font-semibold text-slate-400 uppercase block">IPK / Semester</span>
                                    <span class="font-bold text-slate-800 font-mono">{{ $application->ipk ?? '-' }} / Smt {{ $application->semester ?? '-' }}</span>
                                </div>
                                <div class="bg-white/80 rounded-xl p-2.5 border border-amber-100">
                                    <span class="text-[10px] font-semibold text-slate-400 uppercase block">Pekerjaan Ortu</span>
                                    <span class="font-bold text-slate-800 truncate block">{{ $application->pekerjaan_ortu ?: '-' }}</span>
                                </div>
                                <div class="bg-white/80 rounded-xl p-2.5 border border-amber-100">
                                    <span class="text-[10px] font-semibold text-slate-400 uppercase block">Penghasilan Ortu</span>
                                    <span class="font-bold text-slate-800 font-mono">
                                        {{ is_numeric($application->penghasilan_ortu) ? 'Rp ' . number_format((float) $application->penghasilan_ortu, 0, ',', '.') : '-' }}
                                    </span>
                                </div>
                                <div class="bg-white/80 rounded-xl p-2.5 border border-amber-100">
                                    <span class="text-[10px] font-semibold text-slate-400 uppercase block">Tanggungan</span>
                                    <span class="font-bold text-slate-800 font-mono">{{ $application->jumlah_tanggungan ?? '-' }} Orang</span>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 pt-0.5">
                                <span class="text-[11px] font-semibold text-amber-900">Berkas Wajib:</span>
                                @foreach ($dokWajibMap as $kode => $label)
                                    @php $ada = in_array($kode, $dokUploaded, true); @endphp
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $ada ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-white text-amber-700 border-amber-200' }}">
                                        {{ $ada ? '✓' : '○' }} {{ $label }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="pt-2 flex flex-col sm:flex-row items-center justify-between gap-4 border-t border-slate-100">
                        <p class="text-xs text-slate-500">
                            {{ strtolower($application->status ?? '') === 'draft' ? 'Draft masih bisa diubah kapan saja sebelum Anda klik Ajukan Pendaftaran.' : 'Pastikan berkas pendukung pada menu dokumen telah terunggah dengan jelas.' }}
                        </p>
                        <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                            @if (strtolower($application->status ?? '') === 'draft')
                                <a href="{{ route('mahasiswa.dokumen') }}"
                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition">
                                    <span>Unggah Dokumen</span>
                                </a>
                            @endif
                            <a href="{{ route('mahasiswa.pendaftaran') }}"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-semibold text-xs tracking-wider uppercase transition shadow-md shadow-blue-500/20">
                                <span>{{ strtolower($application->status ?? '') === 'draft' ? 'Lanjutkan Isi Draft' : 'Lihat Pendaftaran' }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                    @else
                    <!-- Tampilan Jika Belum Mendaftar -->
                    <div class="py-6 text-center space-y-4 max-w-md mx-auto">
                        <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-600 mx-auto flex items-center justify-center shadow-inner">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <div class="space-y-1">
                            <h4 class="font-bold text-base text-slate-800">Anda Belum Mengajukan Pendaftaran</h4>
                            <p class="text-xs text-slate-500 leading-relaxed">
                                Segera isi data formulir akademik dan kondisi ekonomi keluarga untuk mengikuti seleksi beasiswa periode aktif.
                            </p>
                        </div>
                        <div>
                            <a href="{{ route('mahasiswa.pendaftaran') }}"
                                class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-semibold text-xs tracking-wider uppercase transition shadow-md shadow-blue-500/20">
                                <span>{{ $application ? 'Lihat / ubah pendaftaran' : 'Isi pendaftaran beasiswa' }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>



        </div>
    </div>
</x-app-layout>