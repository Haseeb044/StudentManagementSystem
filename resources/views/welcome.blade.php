<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Student Management System') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700;inter:400,500,600,700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-slate-950 text-slate-100 antialiased">
        <div class="relative min-h-screen overflow-hidden bg-[radial-gradient(circle_at_top_left,_rgba(56,189,248,0.22),_transparent_32%),radial-gradient(circle_at_top_right,_rgba(251,191,36,0.16),_transparent_28%),linear-gradient(180deg,_#020617_0%,_#0f172a_45%,_#e2e8f0_100%)]">
            <div class="pointer-events-none absolute inset-0 z-0 opacity-30">
                <div class="absolute left-10 top-16 h-64 w-64 rounded-full bg-cyan-400 blur-3xl"></div>
                <div class="absolute right-10 top-24 h-72 w-72 rounded-full bg-amber-300 blur-3xl"></div>
            </div>

            <header class="relative z-10 mx-auto flex max-w-7xl items-center justify-between px-4 py-6 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/10 text-white ring-1 ring-white/10 backdrop-blur">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l7 4v6c0 5-3 8-7 10-4-2-7-5-7-10V6l7-4Z"/></svg>
                    </span>
                    <div>
                        <p class="text-sm font-semibold tracking-[0.3em] text-cyan-200 uppercase">{{ config('app.name', 'Student Management System') }}</p>
                        <p class="text-xs text-slate-300">{{ __('Course, student, and enrollment management') }}</p>
                    </div>
                </div>

                <nav class="flex items-center gap-3 text-sm">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="inline-flex min-h-11 items-center rounded-full bg-white px-4 py-2 font-semibold text-slate-950 shadow-lg shadow-white/10 transition touch-manipulation hover:opacity-90">{{ __('Dashboard') }}</a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center rounded-full border border-white/15 bg-white/5 px-4 py-2 font-semibold text-white transition touch-manipulation hover:bg-white/10">{{ __('Log in') }}</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="inline-flex min-h-11 items-center rounded-full bg-gradient-to-r from-amber-300 to-orange-300 px-4 py-2 font-semibold text-slate-950 transition touch-manipulation hover:opacity-90">{{ __('Register') }}</a>
                        @endif
                    @endauth
                </nav>
            </header>

            <main class="relative z-10 mx-auto max-w-7xl px-4 pb-20 pt-10 sm:px-6 lg:px-8 lg:pt-16">
                <div class="grid gap-10 lg:grid-cols-[1.15fr_0.85fr] lg:items-center">
                    <section class="space-y-8">
                        <div class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-4 py-2 text-sm text-slate-200 shadow-lg shadow-black/10 backdrop-blur">
                            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                            {{ __('A polished student management experience for your local MySQL database') }}
                        </div>

                        <div class="space-y-5">
                            <h1 class="max-w-3xl text-5xl font-semibold tracking-tight text-white sm:text-6xl">
                                {{ __('Manage students, courses, and enrollments with clarity.') }}
                            </h1>
                            <p class="max-w-2xl text-lg leading-8 text-slate-300">
                                {{ __('Track student records, assign courses, upload profile images, and control access with roles and permissions. The app is now connected to your MySQL database and ready to run.') }}
                            </p>
                        </div>

                        <div class="flex flex-wrap gap-4">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="inline-flex min-h-11 items-center rounded-2xl bg-white px-6 py-3 text-sm font-semibold text-slate-950 transition touch-manipulation hover:opacity-90">{{ __('Open Dashboard') }}</a>
                            @else
                                <a href="{{ route('register') }}" class="inline-flex min-h-11 items-center rounded-2xl bg-white px-6 py-3 text-sm font-semibold text-slate-950 transition touch-manipulation hover:opacity-90">{{ __('Get Started') }}</a>
                                <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center rounded-2xl border border-white/15 bg-white/5 px-6 py-3 text-sm font-semibold text-white transition touch-manipulation hover:bg-white/10">{{ __('Sign In') }}</a>
                            @endauth
                        </div>

                        <div class="grid gap-4 sm:grid-cols-3">
                            <div class="rounded-3xl border border-white/10 bg-white/8 p-5 text-white shadow-2xl shadow-black/10 backdrop-blur">
                                <p class="text-sm text-slate-300">{{ __('Students') }}</p>
                                <p class="mt-2 text-3xl font-semibold">{{ __('Profiles') }}</p>
                                <p class="mt-2 text-sm text-slate-300">{{ __('Store contact, status, and enrollment history.') }}</p>
                            </div>
                            <div class="rounded-3xl border border-white/10 bg-white/8 p-5 text-white shadow-2xl shadow-black/10 backdrop-blur">
                                <p class="text-sm text-slate-300">{{ __('Courses') }}</p>
                                <p class="mt-2 text-3xl font-semibold">{{ __('Catalog') }}</p>
                                <p class="mt-2 text-sm text-slate-300">{{ __('Keep codes, credits, and descriptions organized.') }}</p>
                            </div>
                            <div class="rounded-3xl border border-white/10 bg-white/8 p-5 text-white shadow-2xl shadow-black/10 backdrop-blur">
                                <p class="text-sm text-slate-300">{{ __('Access') }}</p>
                                <p class="mt-2 text-3xl font-semibold">{{ __('Roles') }}</p>
                                <p class="mt-2 text-sm text-slate-300">{{ __('Control what each user can manage.') }}</p>
                            </div>
                        </div>
                    </section>

                    <section class="relative">
                        <div class="rounded-[2rem] border border-white/10 bg-slate-950/70 p-5 shadow-[0_40px_120px_rgba(15,23,42,0.45)] backdrop-blur-xl">
                            <div class="rounded-[1.5rem] bg-[linear-gradient(160deg,rgba(14,165,233,0.2),rgba(251,191,36,0.2))] p-6 text-white">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm text-slate-200">{{ __('Quick glance') }}</p>
                                        <h2 class="mt-1 text-2xl font-semibold">{{ __('Operational overview') }}</h2>
                                    </div>
                                    <span class="rounded-full bg-white/15 px-3 py-1 text-xs font-semibold uppercase tracking-[0.25em] text-white">{{ __('Live') }}</span>
                                </div>

                                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                                    <div class="rounded-2xl bg-white/10 p-4">
                                        <p class="text-sm text-slate-200">{{ __('Student onboarding') }}</p>
                                        <p class="mt-2 text-2xl font-semibold">{{ __('Fast') }}</p>
                                        <p class="mt-1 text-sm text-slate-200">{{ __('Create records and enroll students in a few steps.') }}</p>
                                    </div>
                                    <div class="rounded-2xl bg-white/10 p-4">
                                        <p class="text-sm text-slate-200">{{ __('Course setup') }}</p>
                                        <p class="mt-2 text-2xl font-semibold">{{ __('Structured') }}</p>
                                        <p class="mt-1 text-sm text-slate-200">{{ __('Define codes, credits, and visibility with ease.') }}</p>
                                    </div>
                                </div>

                                <div class="mt-4 rounded-2xl border border-white/10 bg-slate-950/60 p-4">
                                    <p class="text-xs uppercase tracking-[0.3em] text-cyan-200">{{ __('Stack') }}</p>
                                    <p class="mt-2 text-sm leading-6 text-slate-200">
                                        {{ __('Laravel + MySQL + Blade + Tailwind CSS. Built for a clean local workflow in phpMyAdmin and XAMPP.') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </main>
        </div>
    </body>
</html>
