@extends('layouts.app')

@section('title', $article->title)

@section('content')
<div class="max-w-195 mx-auto">
    <a href="{{ route('articles.index') }}"
       class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#3B82F6] hover:text-[#2563EB] transition-colors mb-6">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4"><path d="m15 18-6-6 6-6"/></svg>
        Kembali ke semua artikel
    </a>

    <article class="bg-white border border-[#E2E8F0] rounded-2xl overflow-hidden shadow-[0_1px_3px_rgba(30,41,59,0.05)]">
        <img src="{{ $article->image_url }}"
             alt="Gambar untuk {{ $article->title }}"
             class="w-full max-h-105 object-cover">

        <div class="px-6 sm:px-10 py-8 sm:py-10">
            <div class="flex flex-wrap items-center gap-2 mb-5">
                <span class="px-3 py-1 rounded-full bg-[#FCE7F3] text-[#1D4ED8] text-xs font-bold">
                    {{ $article->created_at->format('d M Y') }}
                </span>
                <span class="text-sm text-[#94A3B8] font-medium">
                    oleh {{ $article->user->name }}
                </span>
            </div>

            <h1 class="text-2xl sm:text-4xl font-extrabold text-[#1E293B] leading-tight tracking-tight mb-8">
                {{ $article->title }}
            </h1>

            <div class="article-body">
                {!! nl2br(e($article->body)) !!}
            </div>

            <div class="mt-10 pt-6 border-t border-[#F1F5F9] flex flex-wrap items-center gap-3">
                <a href="{{ route('home') }}"
                   class="px-4 py-2 rounded-xl bg-[#FCE7F3] text-[#1D4ED8] text-sm font-bold hover:bg-[#FBCFE8] transition-colors">
                    &larr; Ke Home
                </a>
                <a href="{{ route('articles.index') }}"
                   class="px-4 py-2 rounded-xl border border-[#E2E8F0] text-[#475569] text-sm font-bold hover:border-[#3B82F6] hover:text-[#1D4ED8] transition-colors">
                    Semua Artikel
                </a>
                @auth
                    @if ($article->user_id === auth()->id())
                        <a href="{{ route('articles.edit', $article) }}"
                           class="px-4 py-2 rounded-xl bg-[#EC4899] text-white text-sm font-bold hover:bg-[#DB2777] transition-colors">
                            Edit Artikel
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </article>
</div>
@endsection
