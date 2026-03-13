@extends('layouts.app')

@section('meta_title', ($post->meta_title ?: $post->title) . ' | Blog | Apollowebagency')
@section('meta_description', $post->meta_description ?: Str::limit(strip_tags($post->content), 160))
@section('og_image', asset('storage/' . $post->featured_image))

@section('content')
<article class="mx-auto max-w-4xl px-6 py-16 md:px-10 md:py-24">
    <div class="mb-12 text-center">
        <div class="mb-6 flex items-center justify-center gap-4">
            <span class="rounded-full bg-primary/10 px-4 py-1.5 text-xs font-bold text-primary dark:bg-primary/20">
                {{ $post->category->name ?? 'General' }}
            </span>
            <span class="text-sm text-slate-500">{{ $post->created_at->format('d M Y') }}</span>
            <span class="text-sm text-slate-500">•</span>
            <span class="text-sm text-slate-500">{{ $post->reading_time }}</span>
        </div>
        <h1 class="text-4xl font-black leading-tight text-slate-900 dark:text-white sm:text-5xl md:text-6xl">
            {{ $post->title }}
        </h1>
    </div>

    @if($post->featured_image)
        <div class="mb-16 overflow-hidden rounded-3xl bg-slate-200 dark:bg-slate-800 shadow-2xl">
            <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="h-auto w-full object-cover">
        </div>
    @endif

    <div class="prose prose-lg dark:prose-invert max-w-none prose-primary prose-img:rounded-2xl">
        {!! $post->content !!}
    </div>

    <div class="mt-20 border-t border-slate-200 pt-12 dark:border-slate-800">
        <h2 class="mb-8 text-2xl font-black">Articole Similare</h2>
        <div class="grid gap-8 md:grid-cols-2">
            @foreach($relatedPosts as $related)
                <a href="{{ route('blog.show', $related->slug) }}" class="group flex flex-col gap-4">
                    <div class="aspect-video w-full overflow-hidden rounded-2xl bg-slate-100 dark:bg-slate-800">
                        <img src="{{ asset('storage/' . $related->featured_image) }}" alt="{{ $related->title }}" class="h-full w-full object-cover transition-transform group-hover:scale-105">
                    </div>
                    <h3 class="text-lg font-bold group-hover:text-primary transition-colors">{{ $related->title }}</h3>
                </a>
            @endforeach
        </div>
    </div>
</article>
@endsection
