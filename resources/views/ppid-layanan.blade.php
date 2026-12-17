@extends('layouts.app')

@section('title', 'Jam dan Biaya Layanan PPID - MTSN 7 Jember')

@section('content')
{{-- Banner --}}
<section class="relative bg-gradient-to-br from-[#1a5c2a] to-[#237a38] text-white">
    <div class="max-w-5xl mx-auto px-4 py-14 md:py-20 text-center" data-aos="fade-up">
        <p class="text-sm uppercase tracking-widest text-orange-200 mb-2">PPID MTsN 7 Jember</p>
        <h1 class="text-3xl md:text-4xl font-bold">Jam dan Biaya Layanan</h1>
        <div class="w-20 h-1 bg-[#e8521a] mx-auto mt-5 rounded-full"></div>
    </div>
</section>

{{-- Daftar Layanan --}}
<section class="bg-gray-50 py-10 md:py-14">
    <div class="max-w-5xl mx-auto px-4">
        @forelse($layanans as $layanan)
            @if($loop->first)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @endif

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition"
                 data-aos="fade-up" data-aos-delay="{{ min($loop->index * 50, 300) }}">
                <h2 class="text-lg font-bold text-[#1a5c2a] mb-4">{{ $layanan->name }}</h2>

                <dl class="space-y-3 text-sm">
                    <div class="flex items-start gap-3">
                        <dt class="w-20 flex-shrink-0 text-gray-400">Hari</dt>
                        <dd class="font-medium text-gray-700">{{ $layanan->hari }}</dd>
                    </div>
                    <div class="flex items-start gap-3">
                        <dt class="w-20 flex-shrink-0 text-gray-400">Jam</dt>
                        <dd class="font-medium text-gray-700">
                            {{ $layanan->jam_layanan }}
                            @if($layanan->jam_layanan !== '-') WIB @endif
                        </dd>
                    </div>
                    <div class="flex items-start gap-3">
                        <dt class="w-20 flex-shrink-0 text-gray-400">Biaya</dt>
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

            @if($loop->last)
            </div>
            @endif
        @empty
            <div class="bg-white rounded-2xl border border-gray-100 p-10 text-center text-gray-500" data-aos="fade-up">
                Informasi layanan belum tersedia.
            </div>
        @endforelse
    </div>
</section>
@endsection