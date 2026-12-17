@extends('layouts.app')

@section('title', 'Jam dan Biaya Layanan PPID - MTSN 7 Jember')

@php
    // Kategori yang benar-benar dipakai, urut sesuai daftar di model
    $kategoriAda = collect(\App\Models\PpidLayanan::KATEGORI)
        ->filter(fn ($label, $key) => $layanans->contains('kategori', $key));

    $kategoriBadge = [
        'Siswa'            => 'bg-green-50 text-[#1a5c2a] border-green-200',
        'Pegawai'          => 'bg-blue-50 text-blue-700 border-blue-200',
        'Informasi Publik' => 'bg-orange-50 text-[#e8521a] border-orange-200',
        'Umum'             => 'bg-gray-100 text-gray-600 border-gray-200',
    ];
@endphp

@section('content')
{{-- Banner --}}
<section class="relative bg-gradient-to-br from-[#1a5c2a] to-[#237a38] text-white">
    <div class="max-w-5xl mx-auto px-4 py-14 md:py-20 text-center" data-aos="fade-up">
        <p class="text-sm uppercase tracking-widest text-orange-200 mb-2">PPID MTsN 7 Jember</p>
        <h1 class="text-3xl md:text-4xl font-bold">Jam dan Biaya Layanan</h1>
        <div class="w-20 h-1 bg-[#e8521a] mx-auto mt-5 rounded-full"></div>
    </div>
</section>

<section class="bg-gray-50 py-10 md:py-14">
    <div class="max-w-6xl mx-auto px-4">

        @if($layanans->isEmpty())
            <div class="bg-white rounded-2xl border border-gray-100 p-10 text-center text-gray-500">
                Informasi layanan belum tersedia.
            </div>
        @else

        {{-- Search --}}
        <div class="relative mb-4" data-aos="fade-up">
            <svg class="w-5 h-5 text-gray-400 absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
            </svg>
            <input id="layanan-search" type="search" autocomplete="off"
                   placeholder="Cari layanan, misalnya: legalisir, izin, rapor..."
                   class="w-full pl-12 pr-4 py-3.5 rounded-xl border border-gray-200 bg-white text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-[#1a5c2a]/30 focus:border-[#1a5c2a]">
        </div>

        {{-- Filter kategori --}}
        <div class="flex flex-wrap gap-2 mb-4" id="layanan-filter" data-aos="fade-up">
            <button type="button" data-kategori="semua"
                    class="filter-btn px-4 py-2 rounded-full text-sm font-semibold border transition">
                Semua <span class="opacity-70">({{ $layanans->count() }})</span>
            </button>
            @foreach($kategoriAda as $key => $label)
                <button type="button" data-kategori="{{ $key }}"
                        class="filter-btn px-4 py-2 rounded-full text-sm font-semibold border transition">
                    {{ $label }} <span class="opacity-70">({{ $layanans->where('kategori', $key)->count() }})</span>
                </button>
            @endforeach
        </div>

        {{-- Jumlah hasil --}}
        <p id="layanan-count" class="text-sm text-gray-500 mb-4"></p>

        {{-- Daftar --}}
        <div id="layanan-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($layanans as $layanan)
                <div class="layanan-card bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col hover:shadow-md transition"
                     data-kategori="{{ $layanan->kategori }}"
                     data-search="{{ \Illuminate\Support\Str::lower($layanan->name . ' ' . $layanan->kategori . ' ' . $layanan->keterangan) }}">

                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $kategoriBadge[$layanan->kategori] ?? $kategoriBadge['Umum'] }}">
                            {{ $layanan->kategori }}
                        </span>
                    </div>

                    <h2 class="text-lg font-bold text-[#1a5c2a] leading-snug mb-4">{{ $layanan->name }}</h2>

                    <dl class="space-y-2.5 text-sm">
                        <div class="flex items-start gap-3">
                            <dt class="w-14 flex-shrink-0 text-gray-400">Hari</dt>
                            <dd class="font-medium text-gray-700">{{ $layanan->hari }}</dd>
                        </div>
                        <div class="flex items-start gap-3">
                            <dt class="w-14 flex-shrink-0 text-gray-400">Jam</dt>
                            <dd class="font-medium text-gray-700">
                                {{ $layanan->jam_layanan }}@if($layanan->jam_layanan !== '-') WIB @endif
                            </dd>
                        </div>
                        <div class="flex items-start gap-3">
                            <dt class="w-14 flex-shrink-0 text-gray-400">Biaya</dt>
                            <dd>
                                <span class="inline-block px-3 py-0.5 rounded-full bg-[#fff8f0] border border-[#e8521a] text-[#e8521a] font-semibold">
                                    {{ $layanan->biaya }}
                                </span>
                            </dd>
                        </div>
                    </dl>

                    @if($layanan->keterangan)
                        <p class="mt-4 pt-4 border-t border-gray-100 text-sm text-gray-600 whitespace-pre-line">{{ $layanan->keterangan }}</p>
                    @endif
                </div>
            @endforeach
        </div>

        {{-- Tidak ada hasil --}}
        <div id="layanan-empty" class="hidden bg-white rounded-2xl border border-gray-100 p-10 text-center text-gray-500">
            Layanan tidak ditemukan. Coba kata kunci lain atau pilih kategori <strong>Semua</strong>.
        </div>

        @endif

        {{-- Tolak Pungli dan Gratifikasi --}}
        <div class="mt-10 bg-red-50 border border-red-100 border-l-4 border-l-red-700 rounded-xl p-6 md:p-7" data-aos="fade-up">
            <h2 class="text-xl font-bold text-red-800 flex items-center gap-2 mb-3">
                <span aria-hidden="true">🚫</span> Tolak Pungli dan Gratifikasi
            </h2>
            <p class="text-sm md:text-base text-gray-600 leading-relaxed">
                Seluruh pendidik, tenaga kependidikan, dan petugas layanan <strong class="text-gray-800">MTs Negeri 7 Jember</strong>
                dilarang meminta atau menerima imbalan/pemberian dalam bentuk apa pun (uang, barang, maupun fasilitas)
                terkait layanan madrasah. Apabila menemukan indikasi pungutan liar atau pelayanan yang tidak sesuai standar,
                silakan sampaikan pengaduan melalui kanal resmi berikut:
            </p>
            <ul class="mt-4 pl-4 md:pl-5 space-y-3 text-sm md:text-base text-gray-700">
                <li>
                    <strong class="text-gray-900">Layanan Pengaduan MTs Negeri 7 Jember:</strong>
                    Kirim langsung melalui menu
                    <a href="https://mtsn7jember.sch.id/wadul-gusdar" target="_blank" rel="noopener"
                       class="font-semibold text-red-700 underline hover:text-red-800">Wadul Ning Tun</a>
                </li>
                <li>
                    <strong class="text-gray-900">Kanal Nasional SP4N-LAPOR!:</strong>
                    <a href="https://www.lapor.go.id" target="_blank" rel="noopener"
                       class="font-semibold text-red-700 underline hover:text-red-800">www.lapor.go.id</a>
                </li>
            </ul>
        </div>

    </div>
</section>
@endsection

@push('scripts')
<script>
(function () {
    const search = document.getElementById('layanan-search');
    if (!search) return;

    const cards = Array.from(document.querySelectorAll('.layanan-card'));
    const buttons = Array.from(document.querySelectorAll('.filter-btn'));
    const countEl = document.getElementById('layanan-count');
    const emptyEl = document.getElementById('layanan-empty');
    const gridEl = document.getElementById('layanan-grid');
    let activeKategori = 'semua';

    /* ---------- Search + filter ---------- */
    function styleButtons() {
        buttons.forEach(btn => {
            const on = btn.dataset.kategori === activeKategori;
            btn.classList.toggle('bg-[#1a5c2a]', on);
            btn.classList.toggle('text-white', on);
            btn.classList.toggle('border-[#1a5c2a]', on);
            btn.classList.toggle('bg-white', !on);
            btn.classList.toggle('text-gray-600', !on);
            btn.classList.toggle('border-gray-200', !on);
        });
    }

    function applyFilter() {
        const q = search.value.trim().toLowerCase();
        let shown = 0;

        cards.forEach(card => {
            const okKategori = activeKategori === 'semua' || card.dataset.kategori === activeKategori;
            const okSearch = q === '' || card.dataset.search.includes(q);
            const visible = okKategori && okSearch;
            card.classList.toggle('hidden', !visible);
            if (visible) shown++;
        });

        countEl.textContent = (q || activeKategori !== 'semua')
            ? 'Menampilkan ' + shown + ' dari ' + cards.length + ' layanan'
            : '';
        emptyEl.classList.toggle('hidden', shown !== 0);
        gridEl.classList.toggle('hidden', shown === 0);
    }

    search.addEventListener('input', applyFilter);
    buttons.forEach(btn => btn.addEventListener('click', () => {
        activeKategori = btn.dataset.kategori;
        styleButtons();
        applyFilter();
    }));

    styleButtons();
    applyFilter();
})();
</script>
@endpush