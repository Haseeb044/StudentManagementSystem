<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div class="space-y-2">
                <span class="inline-flex items-center rounded-full bg-slate-900 px-3 py-1 text-xs font-semibold uppercase tracking-[0.28em] text-white">{{ __('Overview') }}</span>
                <h2 class="text-3xl font-semibold tracking-tight text-slate-950 sm:text-4xl">{{ __('Student Management Dashboard') }}</h2>
                <p class="max-w-3xl text-sm leading-6 text-slate-600">{{ __('Monitor students, courses, and access in one polished interface. Use the shortcuts below to jump into the main workflows.') }}</p>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('courses.index') }}" class="inline-flex items-center rounded-2xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">{{ __('Browse Courses') }}</a>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-3xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 shadow-sm">
                    {{ session('status') }}
                </div>
            @endif

            <div class="grid gap-4 md:grid-cols-3">
                <div class="rounded-[2rem] border border-slate-200 bg-white/90 p-6 shadow-[0_24px_60px_rgba(15,23,42,0.08)] backdrop-blur">
                    <p class="text-sm font-medium text-slate-500">{{ __('Students') }}</p>
                    <p class="mt-2 text-4xl font-semibold tracking-tight text-slate-950">{{ $studentCount }}</p>
                    <p class="mt-2 text-sm text-slate-500">{{ __('Registered student profiles in the system.') }}</p>
                </div>
                <div class="rounded-[2rem] border border-slate-200 bg-white/90 p-6 shadow-[0_24px_60px_rgba(15,23,42,0.08)] backdrop-blur">
                    <p class="text-sm font-medium text-slate-500">{{ __('Courses') }}</p>
                    <p class="mt-2 text-4xl font-semibold tracking-tight text-slate-950">{{ $courseCount }}</p>
                    <p class="mt-2 text-sm text-slate-500">{{ __('Courses ready for enrollment and tracking.') }}</p>
                </div>
                <div class="rounded-[2rem] border border-slate-200 bg-white/90 p-6 shadow-[0_24px_60px_rgba(15,23,42,0.08)] backdrop-blur">
                    <p class="text-sm font-medium text-slate-500">{{ __('Admins') }}</p>
                    <p class="mt-2 text-4xl font-semibold tracking-tight text-slate-950">{{ $adminCount }}</p>
                    <p class="mt-2 text-sm text-slate-500">{{ __('Users with administrative access.') }}</p>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="lg:col-span-2 rounded-[2rem] border border-slate-900/5 bg-slate-950 p-8 text-white shadow-[0_24px_80px_rgba(15,23,42,0.28)]">
                    <p class="text-sm uppercase tracking-[0.35em] text-cyan-200">{{ __('Student Portal') }}</p>
                    <h3 class="mt-4 max-w-2xl text-3xl font-semibold tracking-tight">{{ __('Welcome to your Student Dashboard.') }}</h3>
                    <p class="mt-4 max-w-2xl text-sm leading-7 text-slate-300">
                        {{ __('Here you can browse available courses and enroll yourself. Use the catalog to find the courses you are interested in.') }}
                    </p>
                    <div class="mt-6 flex flex-wrap gap-3 text-sm">
                        <a href="{{ route('courses.index') }}" class="rounded-2xl bg-white px-4 py-2.5 font-semibold text-slate-950 transition hover:opacity-90">{{ __('View Catalog') }}</a>
                    </div>
                </div>

                <div class="rounded-[2rem] border border-slate-200 bg-white/90 p-6 shadow-[0_24px_60px_rgba(15,23,42,0.08)] backdrop-blur">
                    <p class="text-sm font-medium text-slate-500">{{ __('Your role') }}</p>
                    <p class="mt-2 text-2xl font-semibold text-slate-950">{{ $isAdmin ? __('Admin') : __('Staff') }}</p>
                    <p class="mt-3 text-sm leading-6 text-slate-600">{{ __('Access to student and course management depends on assigned permissions.') }}</p>
                    <div class="mt-6 rounded-2xl bg-slate-50 p-4 text-sm text-slate-600">
                        {{ __('Tip: use the Students and Courses tabs in the top navigation for the main CRUD workflows.') }}
                    </div>
                </div>
            </div>
        </div>
</x-app-layout>
