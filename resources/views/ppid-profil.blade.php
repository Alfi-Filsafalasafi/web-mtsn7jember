@extends('layouts.app')

@section('title', $page->title . ' - MTSN 7 Jember')

@push('styles')
<style>
    .ppid-content { color: #374151; line-height: 1.8; font-size: 1rem; word-wrap: break-word; }
    .ppid-content h1, .ppid-content h2, .ppid-content h3 { color: #1a5c2a; font-weight: 700; margin: 1.5rem 0 .75rem; line-height: 1.3; }
    .ppid-content h1 { font-size: 1.75rem; }
    .ppid-content h2 { font-size: 1.5rem; }
    .ppid-content h3 { font-size: 1.25rem; }
    .ppid-content p { margin-bottom: 1rem; }
    .ppid-content ul { list-style: disc; padding-left: 1.5rem; margin-bottom: 1rem; }
    .ppid-content ol { list-style: decimal; padding-left: 1.5rem; margin-bottom: 1rem; }
    .ppid-content li { margin-bottom: .35rem; }
    .ppid-content a { color: #e8521a; text-decoration: underline; }
    .ppid-content blockquote { border-left: 4px solid #e8521a; background: #fff8f0; padding: .75rem 1rem; margin: 1rem 0; border-radius: 0 .5rem .5rem 0; }
    .ppid-content img { max-width: 100%; height: auto; border-radius: .75rem; margin: 1rem auto; display: block; }
    .ppid-content figure { margin: 1rem 0; text-align: center; }
    .ppid-content figcaption { font-size: .85rem; color: #6b7280; }
    .ppid-content table { width: 100%; border-collapse: collapse; margin-bottom: 1rem; }
    .ppid-content th, .ppid-content td { border: 1px solid #e5e7eb; padding: .5rem .75rem; }
</style>
@endpush

@section('content')
{{-- Banner --}}
<section class="relative bg-gradient-to-br from-[#1a5c2a] to-[#237a38] text-white">
    <div class="max-w-5xl mx-auto px-4 py-14 md:py-20 text-center" data-aos="fade-up">
        <p class="text-sm uppercase tracking-widest text-orange-200 mb-2">PPID MTsN 7 Jember</p>
        <h1 class="text-3xl md:text-4xl font-bold">{{ $page->title }}</h1>
        <div class="w-20 h-1 bg-[#e8521a] mx-auto mt-5 rounded-full"></div>
    </div>
</section>

{{-- Konten --}}
<section class="bg-gray-50 py-10 md:py-14">
    <div class="max-w-4xl mx-auto px-4">
        <article class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-10" data-aos="fade-up">
            <div class="ppid-content">
                {!! $page->content !!}
            </div>
        </article>
    </div>
</section>
@endsection