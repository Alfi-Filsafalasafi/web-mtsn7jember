@extends('layouts.app')

@section('title', 'Regulasi PPID - MTSN 7 Jember')

@section('content')
{{-- Banner --}}
<section class="relative bg-gradient-to-br from-[#1a5c2a] to-[#237a38] text-white">
    <div class="max-w-5xl mx-auto px-4 py-14 md:py-20 text-center" data-aos="fade-up">
        <p class="text-sm uppercase tracking-widest text-orange-200 mb-2">PPID MTsN 7 Jember</p>
        <h1 class="text-3xl md:text-4xl font-bold">Regulasi PPID</h1>
        <div class="w-20 h-1 bg-[#e8521a] mx-auto mt-5 rounded-full"></div>
    </div>
</section>

{{-- Daftar Regulasi --}}
<section class="bg-gray-50 py-10 md:py-14">
    <div class="max-w-6xl mx-auto px-4">
        @forelse($regulasis as $regulasi)
            @if($loop->first)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @endif

            @php $url = asset('storage/' . $regulasi->file); @endphp
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col hover:shadow-md transition"
                 data-aos="fade-up" data-aos-delay="{{ min(($loop->index % 3) * 80, 240) }}">
                <div class="w-12 h-12 rounded-xl bg-[#fff8f0] border-l-4 border-[#e8521a] flex items-center justify-center text-[#e8521a] mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                    </svg>
                </div>

                <div class="flex-1 min-w-0">
                    <h2 class="text-lg font-bold text-[#1a5c2a] leading-snug">{{ $regulasi->title }}</h2>
                    @if($regulasi->published_at)
                        <p class="text-xs text-gray-400 mt-1">Terbit: {{ $regulasi->published_at->translatedFormat('d F Y') }}</p>
                    @endif
                    @if($regulasi->description)
                        <p class="text-sm text-gray-600 mt-3">{{ $regulasi->description }}</p>
                    @endif
                </div>

                <div class="flex gap-2 mt-5 pt-4 border-t border-gray-100">
                    <a href="{{ $url }}" target="_blank" rel="noopener"
                       class="flex-1 text-center px-4 py-2 rounded-lg bg-[#1a5c2a] text-white text-sm font-semibold hover:bg-[#237a38] transition">
                        Lihat
                    </a>
                    <a href="{{ $url }}" download
                       class="flex-1 text-center px-4 py-2 rounded-lg border border-[#e8521a] text-[#e8521a] text-sm font-semibold hover:bg-[#fff8f0] transition">
                        Unduh
                    </a>
                </div>
            </div>

            @if($loop->last)
            </div>
            @endif
        @empty
            <div class="bg-white rounded-2xl border border-gray-100 p-10 text-center text-gray-500" data-aos="fade-up">
                Belum ada regulasi yang dipublikasikan.
            </div>
        @endforelse
    </div>
</section>
@endsection