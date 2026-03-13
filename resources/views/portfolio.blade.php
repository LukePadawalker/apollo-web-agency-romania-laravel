@extends('layouts.app')

@section('meta_title', 'Portofoliu | Apollowebagency')
@section('meta_description', 'O selecție de proiecte care ne definesc expertiza în creare site-uri web.')

@section('content')
<section class="mx-auto max-w-7xl px-6 py-16 text-center md:px-10 md:py-24">
    <h1 class="text-4xl font-black text-slate-900 dark:text-white sm:text-5xl md:text-6xl">Portofoliu</h1>
    <p class="mx-auto mt-6 max-w-2xl text-lg text-slate-600 dark:text-slate-400">
        O selecție de proiecte care ne definesc expertiza.
    </p>

    <div class="mt-16 grid gap-8 md:grid-cols-2 lg:grid-cols-3">
        @foreach($projects as $project)
            <div class="group relative flex flex-col rounded-2xl border border-slate-200 bg-white p-6 transition-all hover:border-primary/50 hover:shadow-xl dark:border-slate-800 dark:bg-slate-900">
                <div class="aspect-video w-full overflow-hidden rounded-xl bg-slate-100 dark:bg-slate-800">
                    <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="h-full w-full object-cover transition-transform group-hover:scale-110">
                </div>
                <h3 class="mt-6 text-xl font-bold">{{ $project->title }}</h3>
                <p class="mt-2 line-clamp-2 text-sm text-slate-600 dark:text-slate-400">
                    {{ Str::limit($project->description, 100) }}
                </p>
                <div class="mt-6 flex items-center justify-between">
                    <a href="{{ route('portfolio.show', $project->slug) }}" class="inline-flex items-center gap-2 text-sm font-bold text-primary">
                        Detalii Proiect <span class="material-symbols-outlined text-sm">arrow_right_alt</span>
                    </a>
                    @if($project->link)
                        <a href="{{ $project->link }}" target="_blank" class="text-slate-400 hover:text-primary transition-colors">
                            <span class="material-symbols-outlined text-xl">open_in_new</span>
                        </a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection
