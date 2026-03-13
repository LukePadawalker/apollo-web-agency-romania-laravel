@extends('layouts.app')

@section('meta_title', $project->title . ' | Portfolio | Apollowebagency')

@section('content')
<section class="mx-auto max-w-7xl px-6 py-16 md:px-10">
    <div class="mb-12">
        <a href="{{ route('portfolio') }}" class="inline-flex items-center gap-2 text-sm font-bold text-primary transition-colors hover:text-slate-900 dark:hover:text-white">
            <span class="material-symbols-outlined">arrow_back</span>
            Înapoi la Portofoliu
        </a>
    </div>

    <div class="grid gap-12 lg:grid-cols-2">
        <!-- Media Section -->
        <div>
            <div class="overflow-hidden rounded-3xl bg-slate-200 dark:bg-slate-800">
                <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="h-auto w-full object-cover">
            </div>

            @if($project->images && count($project->images) > 0)
                <div class="mt-6 grid grid-cols-3 gap-4">
                    @foreach($project->images as $galleryImage)
                        <div class="overflow-hidden rounded-xl bg-slate-200 dark:bg-slate-800 aspect-video">
                            <img src="{{ asset('storage/' . $galleryImage) }}" alt="Gallery image" class="h-full w-full object-cover cursor-pointer hover:opacity-80 transition-opacity">
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Info Section -->
        <div class="flex flex-col space-y-8">
            <h1 class="text-4xl font-black tracking-tight text-slate-900 dark:text-white sm:text-5xl">
                {{ $project->title }}
            </h1>

            <div class="prose prose-lg dark:prose-invert max-w-none text-slate-600 dark:text-slate-400">
                {!! nl2br(e($project->description)) !!}
            </div>

            @if($project->link)
                <div class="pt-4">
                    <a href="{{ $project->link }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary px-8 py-4 text-base font-bold text-background-dark transition-all hover:shadow-lg hover:shadow-primary/20">
                        Vezi Proiectul Live
                        <span class="material-symbols-outlined">open_in_new</span>
                    </a>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- Related Projects -->
@if($relatedProjects->count() > 0)
<section class="bg-slate-50 py-24 dark:bg-slate-900/50">
    <div class="mx-auto max-w-7xl px-6 md:px-10">
        <h2 class="mb-12 text-3xl font-black text-slate-900 dark:text-white">Alte Proiecte</h2>
        <div class="grid gap-8 md:grid-cols-3">
            @foreach($relatedProjects as $related)
                <div class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 transition-all hover:border-primary/50 hover:shadow-xl dark:border-slate-800 dark:bg-slate-900">
                    <div class="aspect-video w-full overflow-hidden rounded-xl bg-slate-100 dark:bg-slate-800">
                        <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->title }}" class="h-full w-full object-cover transition-transform group-hover:scale-110">
                    </div>
                    <h3 class="mt-6 text-xl font-bold">{{ $related->title }}</h3>
                    <a href="{{ route('portfolio.show', $related->slug) }}" class="mt-4 inline-flex items-center gap-2 text-sm font-bold text-primary">
                        Vezi Detalii <span class="material-symbols-outlined text-sm">arrow_right_alt</span>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
