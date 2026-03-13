@extends('layouts.app')

@section('meta_title', 'Blog | Apollowebagency')
@section('meta_description', 'Articole despre creare site-uri web, marketing digital și tendințe în tehnologie.')

@section('content')
<section class="mx-auto max-w-7xl px-6 py-16 md:px-10 md:py-24">
    <div class="mb-16 text-center">
        <h1 class="text-4xl font-black text-slate-900 dark:text-white sm:text-5xl md:text-6xl">Blog & Insights</h1>
        <p class="mx-auto mt-6 max-w-2xl text-lg text-slate-600 dark:text-slate-400">
            Descoperă noutăți, tutoriale și strategii pentru succesul tău digital.
        </p>
    </div>

    @if($featuredPosts->count() > 0 && !request('category'))
        <div class="mb-20">
            <h2 class="mb-8 text-sm font-bold uppercase tracking-widest text-primary">Articole Recomandate</h2>
            <div class="grid gap-8 lg:grid-cols-2">
                @foreach($featuredPosts as $featured)
                    <div class="group relative flex flex-col overflow-hidden rounded-3xl bg-background-dark text-white">
                        <div class="aspect-video w-full overflow-hidden">
                            <img src="{{ asset('storage/' . $featured->featured_image) }}" alt="{{ $featured->title }}" class="h-full w-full object-cover transition-transform group-hover:scale-110 opacity-70">
                        </div>
                        <div class="absolute bottom-0 p-8 pt-20 bg-gradient-to-t from-background-dark to-transparent w-full">
                            <span class="inline-block rounded-full bg-primary/20 px-3 py-1 text-xs font-bold text-primary backdrop-blur-md">
                                {{ $featured->category->name ?? 'General' }}
                            </span>
                            <h3 class="mt-4 text-2xl font-bold">{{ $featured->title }}</h3>
                            <a href="{{ route('blog.show', $featured->slug) }}" class="mt-4 inline-flex items-center gap-2 text-sm font-bold text-primary">
                                Citește Articolul <span class="material-symbols-outlined text-sm">arrow_right_alt</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Category Filter -->
    <div class="mb-12 flex flex-wrap gap-4 justify-center">
        <a href="{{ route('blog.index') }}" class="rounded-full px-6 py-2 text-sm font-bold transition-all {{ !request('category') ? 'bg-primary text-background-dark' : 'bg-white border border-slate-200 dark:bg-slate-900 dark:border-slate-800' }}">
            Toate
        </a>
        @foreach($categories as $category)
            <a href="{{ route('blog.index', ['category' => $category->slug]) }}" class="rounded-full px-6 py-2 text-sm font-bold transition-all {{ request('category') == $category->slug ? 'bg-primary text-background-dark' : 'bg-white border border-slate-200 dark:bg-slate-900 dark:border-slate-800' }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
        @foreach($posts as $post)
            <article class="group flex flex-col rounded-2xl border border-slate-200 bg-white p-6 transition-all hover:border-primary/50 hover:shadow-xl dark:border-slate-800 dark:bg-slate-900">
                <div class="aspect-video w-full overflow-hidden rounded-xl bg-slate-100 dark:bg-slate-800">
                    <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="h-full w-full object-cover transition-transform group-hover:scale-110">
                </div>
                <div class="mt-6 flex items-center gap-3">
                    <span class="text-xs font-bold uppercase tracking-widest text-primary">{{ $post->category->name ?? 'General' }}</span>
                    <span class="h-1 w-1 rounded-full bg-slate-300"></span>
                    <span class="text-xs text-slate-500">{{ $post->created_at->format('d M Y') }}</span>
                </div>
                <h3 class="mt-4 text-xl font-bold leading-tight group-hover:text-primary transition-colors">{{ $post->title }}</h3>
                <p class="mt-4 line-clamp-3 text-sm text-slate-600 dark:text-slate-400">
                    {{ Str::limit(strip_tags($post->content), 120) }}
                </p>
                <div class="mt-auto pt-6 flex items-center justify-between">
                    <a href="{{ route('blog.show', $post->slug) }}" class="inline-flex items-center gap-2 text-sm font-bold text-primary">
                        Citește mai mult <span class="material-symbols-outlined text-sm">arrow_right_alt</span>
                    </a>
                    <span class="text-xs text-slate-400">{{ $post->reading_time }}</span>
                </div>
            </article>
        @endforeach
    </div>

    <div class="mt-16">
        {{ $posts->links() }}
    </div>
</section>
@endsection
