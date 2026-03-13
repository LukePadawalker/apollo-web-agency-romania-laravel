@extends('layouts.app')

@section('meta_title', 'Apollowebagency | Creare Site-uri Web Profesionale & Marketing Digital')
@section('meta_description', 'Suntem o agenție de dezvoltare specializată în creare site-uri web profesionale, performante și strategii de marketing digital care aduc rezultate reale.')

@section('content')
<!-- Hero Section -->
<section class="mx-auto max-w-7xl px-6 py-16 md:px-10 md:py-24 lg:py-32">
    <div class="grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
        <div class="flex flex-col space-y-8">
            <div class="inline-flex w-fit items-center gap-2 rounded-full bg-primary/10 px-4 py-1.5 text-sm font-bold text-primary dark:bg-primary/20">
                <span class="relative flex h-2 w-2">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-primary opacity-75"></span>
                    <span class="relative inline-flex h-2 w-2 rounded-full bg-primary"></span>
                </span>
                Disponibili pentru noi proiecte
            </div>
            <h1 class="text-4xl font-black leading-[1.1] tracking-tight text-slate-900 dark:text-white sm:text-5xl md:text-6xl">
                Expertiză în <span class="text-primary">creare site-uri web</span> și experiențe digitale profesionale.
            </h1>
            <p class="max-w-[540px] text-lg leading-relaxed text-slate-600 dark:text-slate-400 sm:text-xl">
                Suntem o agenție de dezvoltare specializată în creare site-uri web profesionale, performante și strategii de marketing digital care aduc rezultate reale.
            </p>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                <a href="{{ route('contact') }}" class="flex items-center justify-center gap-2 rounded-xl bg-primary px-8 py-4 text-base font-bold text-background-dark transition-all hover:shadow-lg hover:shadow-primary/20">
                    Începe un Proiect
                    <span class="material-symbols-outlined">arrow_forward</span>
                </a>
                <a href="{{ route('portfolio') }}" class="flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-8 py-4 text-base font-bold text-slate-900 transition-all hover:bg-slate-50 dark:border-slate-800 dark:bg-slate-900 dark:text-white">
                    Vezi Portofoliu
                </a>
            </div>
        </div>
        <div class="relative">
            <div class="aspect-square w-full overflow-hidden rounded-3xl bg-slate-200 shadow-2xl dark:bg-slate-800" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDXPq15sUveOI6m-VSZbfRV7m8tsj2wY9triupBS3eRRjzxBlqdHKt4HOOeFRNcdEpCBg_ioutEI3RODGAt_Kl7DpiS3GA423rMYY1lHaufzm14XqdBWoYPfI-hrD2MEm8dUcCGDWLf3gh4TcXXyxRDxKIBoTDe-kn6VHAoLOCxHGJ8tBBEwNL4DKKQXmUazud6blXbPg_LaJTDTjfFZ6ELPoksWkZDYRmTybd4LrdgyYsxjaCtzCad4hZUdB3mX2tMDw3Ekwx1Jwy0'); background-size: cover; background-position: center;">
            </div>
            <div class="absolute -bottom-6 -left-6 hidden rounded-2xl bg-white p-6 shadow-xl dark:bg-slate-900 md:block">
                <div class="flex items-center gap-4">
                    <div class="flex -space-x-3">
                        <div class="h-10 w-10 rounded-full border-2 border-white bg-slate-300 dark:border-slate-900" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDz9jNxSh31DIiEXWNJMalHPQra6Xin25Cg3hJWZe_xPBxX-e6pHgOpHI9-LCfrWzpabSyhx7tmSGrBg858hTAtlvubKx9AV5FM1bO0_FFiOnltPDEUyNNCvUcQ5XYsuNYaVZZ6Ao8HWJT7YsByXcMZy_xW8W75xDutmJ-Rez2i997gYniSgbxBwinkmhpwF_A6DfrN8_7eTfJFIGCBdmGsM3OzOovsZz8nTjcJ_gPvbpwEkRlgJ7oBu7ggFSDOgk-4fvsh5MFFClrl'); background-size: cover;"></div>
                        <div class="h-10 w-10 rounded-full border-2 border-white bg-slate-300 dark:border-slate-900" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBE4J14ldCzpO0u-210CCFTD8pyg5319QQ4sYHAzcvIKHowHs11yoyhxfJjB0xzb-cgRQBQiB2NFl5eKmTJpp5mAnv9j59fcpJcWlfBzSPmfqfmUhVFO0ti2DC4bHdmglMXa85ZBDTAP1h5qgFGuI94wBf6HpSaV-9sn5A9jf0Wl5QMfmD-EphRmddVKHEYHNyq5hk6AO95aNi-MyRkzoDRNm8a6AvofLjUFmDNgYQkgb7nMTqKLZHxzL4Qk6kR7V2K_kGMGDIhK01r'); background-size: cover;"></div>
                        <div class="h-10 w-10 rounded-full border-2 border-white bg-slate-300 dark:border-slate-900" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuA86Z0-JnGvyWO7lci0_-o1L5DqKmfkd01LmxUlBXn8xSLzwCkxPRR-uGiTrrYK6dnbwgnb5KAnAObSdrkUZTEkyuyRmesltfZZAqGSrhRmjaInc-yWBPb6FJeHhed6xEUwEjgKSiDkVTT0lz4o-Lmb55yg_ilMt_SxzbPLBIqMEMyOQVgz7FmdS-p5VeRy0UcY0HVWW9VjMWFx0Ijj-8ivNrvjRzkw7hK0SyIl0JMtfbmiDD-XhpXfsNSBTNmlC_6RIK2_oAcwAy3E'); background-size: cover;"></div>
                    </div>
                    <div>
                        <p class="text-sm font-bold">150+ Clienți Mulțumiți</p>
                        <div class="flex text-yellow-400">
                            <span class="material-symbols-outlined text-sm">star</span>
                            <span class="material-symbols-outlined text-sm">star</span>
                            <span class="material-symbols-outlined text-sm">star</span>
                            <span class="material-symbols-outlined text-sm">star</span>
                            <span class="material-symbols-outlined text-sm">star</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="bg-slate-50 py-24 dark:bg-slate-900/50">
    <div class="mx-auto max-w-7xl px-6 md:px-10">
        <div class="mb-16 text-center md:text-left">
            <h2 class="mb-4 text-sm font-bold uppercase tracking-widest text-primary">Ceea ce facem</h2>
            <h3 class="text-3xl font-black text-slate-900 dark:text-white md:text-4xl">Servicii Profesionale de Creare Site-uri Web</h3>
            <p class="mt-4 max-w-2xl text-slate-600 dark:text-slate-400">Expertiza noastră acoperă întregul spectru al prezenței online, de la cod la strategie.</p>
        </div>
        <div class="grid gap-8 md:grid-cols-3">
            <!-- Service 1 -->
            <div class="group relative flex flex-col rounded-2xl border border-slate-200 bg-white p-8 transition-all hover:border-primary/50 hover:shadow-xl dark:border-slate-800 dark:bg-slate-900">
                <div class="mb-6 flex h-14 w-14 items-center justify-center rounded-xl bg-primary/10 text-primary transition-colors group-hover:bg-primary group-hover:text-background-dark">
                    <span class="material-symbols-outlined text-3xl">code</span>
                </div>
                <h4 class="mb-3 text-xl font-bold">Creare Site-uri Web & Dezvoltare</h4>
                <p class="mb-6 text-slate-600 dark:text-slate-400">Dezvoltăm site-uri web profesionale, rapide și scalabile, optimizate SEO pentru a domina motoarele de căutare.</p>
                <a class="mt-auto flex items-center gap-2 text-sm font-bold text-primary" href="#">
                    Detalii Serviciu <span class="material-symbols-outlined text-sm">arrow_right_alt</span>
                </a>
            </div>
            <!-- Service 2 -->
            <div class="group relative flex flex-col rounded-2xl border border-slate-200 bg-white p-8 transition-all hover:border-primary/50 hover:shadow-xl dark:border-slate-800 dark:bg-slate-900">
                <div class="mb-6 flex h-14 w-14 items-center justify-center rounded-xl bg-primary/10 text-primary transition-colors group-hover:bg-primary group-hover:text-background-dark">
                    <span class="material-symbols-outlined text-3xl">polyline</span>
                </div>
                <h4 class="mb-3 text-xl font-bold">Design UX/UI</h4>
                <p class="mb-6 text-slate-600 dark:text-slate-400">Interfețe intuitive care pun utilizatorul pe primul loc, combinând estetica modernă cu funcționalitatea.</p>
                <a class="mt-auto flex items-center gap-2 text-sm font-bold text-primary" href="#">
                    Detalii Serviciu <span class="material-symbols-outlined text-sm">arrow_right_alt</span>
                </a>
            </div>
            <!-- Service 3 -->
            <div class="group relative flex flex-col rounded-2xl border border-slate-200 bg-white p-8 transition-all hover:border-primary/50 hover:shadow-xl dark:border-slate-800 dark:bg-slate-900">
                <div class="mb-6 flex h-14 w-14 items-center justify-center rounded-xl bg-primary/10 text-primary transition-colors group-hover:bg-primary group-hover:text-background-dark">
                    <span class="material-symbols-outlined text-3xl">trending_up</span>
                </div>
                <h4 class="mb-3 text-xl font-bold">Marketing Digital</h4>
                <p class="mb-6 text-slate-600 dark:text-slate-400">Strategii bazate pe date pentru a-ți crește vizibilitatea online și a atrage clienții potriviți afacerii tale.</p>
                <a class="mt-auto flex items-center gap-2 text-sm font-bold text-primary" href="#">
                    Detalii Serviciu <span class="material-symbols-outlined text-sm">arrow_right_alt</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="mx-auto max-w-7xl px-6 py-20 md:px-10">
    <div class="relative overflow-hidden rounded-3xl bg-background-dark px-8 py-16 text-center dark:bg-slate-900 md:px-16 md:py-24">
        <!-- Background Decor -->
        <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-primary/10 blur-3xl"></div>
        <div class="absolute -bottom-20 -left-20 h-64 w-64 rounded-full bg-primary/5 blur-3xl"></div>
        <div class="relative z-10 flex flex-col items-center">
            <h2 class="max-w-3xl text-3xl font-black text-white md:text-5xl">Ești gata pentru un site web profesional care să îți crească afacerea?</h2>
            <p class="mt-6 max-w-2xl text-lg text-slate-400">
                Contactează-ne astăzi pentru o consultanță gratuită și hai să punem bazele succesului tău online.
            </p>
            <div class="mt-10 flex flex-col gap-4 sm:flex-row">
                <a href="{{ route('contact') }}" class="rounded-xl bg-primary px-10 py-4 text-lg font-bold text-background-dark transition-all hover:scale-105 active:scale-95">
                    Contactează-ne
                </a>
                <a href="#" class="rounded-xl border border-white/20 px-10 py-4 text-lg font-bold text-white transition-all hover:bg-white/10">
                    Programează un Call
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
