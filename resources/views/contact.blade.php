@extends('layouts.app')

@section('meta_title', 'Contact - Apollowebagency')
@section('meta_description', 'Contactează-ne pentru proiectul tău web.')

@section('content')
<section class="mx-auto max-w-7xl px-6 py-16 md:px-10">
    <div class="grid gap-12 lg:grid-cols-2">
        <div>
            <h1 class="text-4xl font-black text-slate-900 dark:text-white md:text-5xl">Hai să vorbim despre proiectul tău</h1>
            <p class="mt-6 text-lg text-slate-600 dark:text-slate-400">
                Suntem pregătiți să transformăm viziunea ta într-o realitate digitală de succes. Completează formularul și te vom contacta în cel mai scurt timp.
            </p>

            <div class="mt-12 space-y-6">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary/10 text-primary">
                        <span class="material-symbols-outlined">mail</span>
                    </div>
                    <div>
                        <p class="text-sm font-bold uppercase tracking-widest text-slate-500">Email</p>
                        <p class="text-lg font-bold">contact@apolloweb.ro</p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary/10 text-primary">
                        <span class="material-symbols-outlined">call</span>
                    </div>
                    <div>
                        <p class="text-sm font-bold uppercase tracking-widest text-slate-500">Telefon</p>
                        <p class="text-lg font-bold">+40 700 000 000</p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary/10 text-primary">
                        <span class="material-symbols-outlined">location_on</span>
                    </div>
                    <div>
                        <p class="text-sm font-bold uppercase tracking-widest text-slate-500">Locație</p>
                        <p class="text-lg font-bold">București, România</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-xl dark:border-slate-800 dark:bg-slate-900 md:p-10">
            @if(session('success'))
                <div class="mb-6 rounded-xl bg-green-500/10 p-4 text-green-500 font-bold">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('contact.submit') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label for="name" class="mb-2 block text-sm font-bold">Nume Complet</label>
                    <input type="text" id="name" name="name" required class="w-full rounded-xl border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-800" placeholder="Ex: Popescu Ion">
                    @error('name') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="email" class="mb-2 block text-sm font-bold">Adresă Email</label>
                    <input type="email" id="email" name="email" required class="w-full rounded-xl border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-800" placeholder="Ex: ion@gmail.com">
                    @error('email') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="message" class="mb-2 block text-sm font-bold">Mesaj</label>
                    <textarea id="message" name="message" rows="5" required class="w-full rounded-xl border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-800" placeholder="Cum te putem ajuta?"></textarea>
                    @error('message') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="w-full rounded-xl bg-primary py-4 text-lg font-bold text-background-dark transition-all hover:scale-[1.02] active:scale-[0.98]">
                    Trimite Mesajul
                </button>
            </form>
        </div>
    </div>
</section>
@endsection
