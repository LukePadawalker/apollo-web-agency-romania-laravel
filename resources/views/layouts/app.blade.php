<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>@yield('meta_title', 'Apollowebagency | Creare Site-uri Web Profesionale & Marketing Digital')</title>
    <meta name="description" content="@yield('meta_description', 'Specialiști în creare site-uri web profesionale și strategii digitale de impact.')">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('meta_title', 'Apollowebagency')">
    <meta property="og:description" content="@yield('meta_description', 'Specialiști în creare site-uri web profesionale.')">
    <meta property="og:image" content="@yield('og_image', asset('images/og-default.jpg'))">

    <link rel="canonical" href="{{ url()->current() }}">

    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-100">
<div class="relative flex min-h-screen flex-col overflow-x-hidden">
    <!-- Header / Navigation -->
    <header class="sticky top-0 z-50 w-full border-b border-slate-200/50 bg-background-light/80 backdrop-blur-md dark:border-slate-800/50 dark:bg-background-dark/80">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4 md:px-10">
            <div class="flex items-center gap-2">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary text-background-dark">
                        <span class="material-symbols-outlined text-xl font-bold">rocket_launch</span>
                    </div>
                    <h2 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">Apollowebagency</h2>
                </a>
            </div>
            <nav class="hidden items-center gap-8 md:flex">
                <a class="text-sm font-semibold transition-colors hover:text-primary" href="{{ route('home') }}">Home</a>
                <a class="text-sm font-semibold transition-colors hover:text-primary" href="{{ route('portfolio') }}">Portofoliu</a>
                <a class="text-sm font-semibold transition-colors hover:text-primary" href="{{ route('blog.index') }}">Blog</a>
                <a class="text-sm font-semibold transition-colors hover:text-primary" href="{{ route('contact') }}">Contact</a>
            </nav>
            <div class="flex items-center gap-4">
                <a href="{{ route('contact') }}" class="hidden rounded-lg bg-primary px-5 py-2.5 text-sm font-bold tracking-wide text-background-dark transition-transform hover:scale-105 active:scale-95 sm:block">
                    Începe un Proiect
                </a>
                <button class="block md:hidden">
                    <span class="material-symbols-outlined text-2xl">menu</span>
                </button>
            </div>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-200 bg-white py-12 dark:border-slate-800 dark:bg-background-dark">
        <div class="mx-auto max-w-7xl px-6 md:px-10">
            <div class="grid gap-12 lg:grid-cols-4">
                <div class="lg:col-span-1">
                    <div class="flex items-center gap-2">
                        <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary text-background-dark">
                            <span class="material-symbols-outlined text-xl font-bold">rocket_launch</span>
                        </div>
                        <h2 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">Apollowebagency</h2>
                    </div>
                    <p class="mt-4 text-sm text-slate-600 dark:text-slate-400">Specialiști în creare site-uri web profesionale și strategii digitale de impact. Construim viitorul digital din 2018.</p>
                </div>
                <div>
                    <h4 class="mb-4 text-sm font-bold uppercase tracking-widest">Link-uri Rapide</h4>
                    <ul class="space-y-2 text-sm text-slate-600 dark:text-slate-400">
                        <li><a class="hover:text-primary" href="{{ route('portfolio') }}">Portofoliu</a></li>
                        <li><a class="hover:text-primary" href="{{ route('blog.index') }}">Articole Blog</a></li>
                        <li><a class="hover:text-primary" href="{{ route('contact') }}">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="mb-4 text-sm font-bold uppercase tracking-widest">Contact</h4>
                    <ul class="space-y-2 text-sm text-slate-600 dark:text-slate-400">
                        <li class="flex items-center gap-2"><span class="material-symbols-outlined text-sm">mail</span> contact@apolloweb.ro</li>
                        <li class="flex items-center gap-2"><span class="material-symbols-outlined text-sm">call</span> +40 700 000 000</li>
                        <li class="flex items-center gap-2"><span class="material-symbols-outlined text-sm">location_on</span> București, România</li>
                    </ul>
                </div>
                <div>
                    <h4 class="mb-4 text-sm font-bold uppercase tracking-widest">Social</h4>
                    <div class="flex gap-4">
                        <a class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-slate-600 transition-colors hover:bg-primary hover:text-white dark:bg-slate-800 dark:text-slate-400" href="#"><span class="material-symbols-outlined">share</span></a>
                        <a class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-slate-600 transition-colors hover:bg-primary hover:text-white dark:bg-slate-800 dark:text-slate-400" href="#"><span class="material-symbols-outlined">group</span></a>
                        <a class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-slate-600 transition-colors hover:bg-primary hover:text-white dark:bg-slate-800 dark:text-slate-400" href="#"><span class="material-symbols-outlined">podcasts</span></a>
                    </div>
                </div>
            </div>
            <div class="mt-12 border-t border-slate-100 pt-8 text-center text-xs text-slate-500 dark:border-slate-800">
                <p>© {{ date('Y') }} Apollowebagency. Toate drepturile rezervate.</p>
            </div>
        </div>
    </footer>
</div>
</body>
</html>
